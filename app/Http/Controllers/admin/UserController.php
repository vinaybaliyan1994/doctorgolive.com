<?php

namespace App\Http\Controllers\admin;


use App\Models\User;
use App\Models\Industry;
use App\Models\UserDetail;
use App\Rules\PhoneNumber;
use Illuminate\Http\Request;
use App\Models\PasswordHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Academic;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Load admin users page
     * @method index
     * @param  null
     *
     */
    public function index(Request $request)
    {
        try {

            if ($request->ajax()) {
                $status = $request->get('status');
                $searchValue = $request->input('search.value');

                if ($status === '0') {
                    $status = '2';
                }

                $query = User::select('id', 'role_id', 'name', 'email', 'mobile', 'uuid', 'status')
                    ->with(['role:id,role']);

                if (!empty($status) && $status !== '-1') {
                    $status = conditionalStatus($status);
                    $query->where('status', $status);
                }

                if (!empty($searchValue)) {
                    $query->where(function ($w) use ($searchValue) {
                        $w->orWhere('name', 'LIKE', "%$searchValue%")
                            ->orWhere('email', 'LIKE', "%$searchValue%")
                            ->orWhere('mobile', 'LIKE', "%$searchValue%")
                            ->orWhereHas('role', function ($q) use ($searchValue) {
                                $q->where('role', 'LIKE', "%$searchValue%");
                            });
                    });
                }

                $data = $query->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('name', function ($row) {
                        return $row->name ?? '';
                    })
                    ->editColumn('email', function ($row) {
                        return $row->email ?? '';
                    })
                    ->editColumn('mobile', function ($row) {
                        return $row->mobile ?? '';
                    })
                    ->editColumn('role', function ($row) {
                        return $row->role->role ?? '';
                    })
                    ->editColumn('status', function ($row) {
                        $checked = $row->status == 1 ? "checked" : "";
                        return '<input type="checkbox" class="changStatus nativeCheckbox" data-url="' . route('users.updateStatus') . '" data-id="' . $row->uuid . '" netliva-switch data-active-text="Active" data-passive-text="Inactive" data-active-color="#0A0" data-passive-color="#C00" ' . $checked . '>';
                    })
                    ->addColumn('action', function ($row) {
                        return '<a href="' . route('users.editUser', $row->uuid) . '" class="btn btn-sm btn-clean btn-icon btn-primary" title="Edit User" data-toggle="tooltip"><i class="fa fa-edit"></i> EDIT</a>';
                    })
                    ->rawColumns(['status', 'action']) // Ensure this is included
                    ->make(true);
            }

            return view('admin.pages.users.list');
        } catch (\Exception $e) {
            // Log the error and return a user-friendly message
            Log::error('Error in UserController index method: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while fetching user data.');
        }
    }

    /**
     * Load admin add user
     * @method add user
     * @param null
     */
    public function addUser(Request $request)
    {
        // dd($request->all());

        try {
            if ($request->isMethod('post')) {
                $validator = Validator::make($request->all(), [
                    'name' => 'required',
                    'user_name' => 'required|unique:admin_users,user_name',
                    'email' => 'required|unique:admin_users,email',
                    'mobile' => ['required', new PhoneNumber],
                    'role_id' => 'required',
                    'password' => 'required',
                ], [
                    'name.required' => 'Name field is required.',
                    'user_name.required' => 'User name is required.',
                    'email.required' => 'Email is required.',
                    'mobile.required' => 'Mobile no is required.',
                    'role_id.required' => 'Select user role.',
                    'password.required' => 'Password is required.',
                ]);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput($request->all());
                    // Return validation errors with 422 status code
                    // return responseJson(false, $validator->errors()->first(), 422);
                }

                DB::beginTransaction();


                $array = [
                    'name' => $request->name,
                    'user_name' => $request->user_name,
                    'email' => $request->email,
                    'mobile' => $request->mobile,
                    'role_id' => $request->role_id,
                    'created_by' => auth()->user()->id,
                    'status' => '1',
                    'password' => bcrypt($request->password),


                ];
                $UserEmail = User::where('email', $array['email'])->exists();
                if ($UserEmail) {
                    // return responseJson(false, 'User Email already exist.', 200, []);
                    return redirect()->back()->with('error', 'User Email already exist.');
                }
                // dd(  $array );
                $response = User::UpdateOrCreate(['uuid' => null], $array);
                DB::commit();

                return redirect('admin/users/list')->with('success', 'User details added successfully.');
            }
            return view('admin.pages.users.add');
        } catch (\Exception $e) {
            dd($e);
            DB::rollback();
            return redirect()->back()->withErrors($e->getMessage());
        }
    }
    public function editUser(Request $request, $uuid)
    {
        try {
            // Check if the request is a POST request (for form submission)
            if ($request->isMethod('post')) {
                // Validate the request data
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:255',
                    'user_name' => 'required|string|max:255|unique:admin_users,user_name,' . $uuid . ',uuid',
                    'email' => 'required|email|unique:admin_users,email,' . $uuid . ',uuid',
                    'mobile' => ['required', new PhoneNumber],
                    'role_id' => 'required|integer',
                ], [
                    'name.required' => 'Name field is required.',
                    'user_name.required' => 'User name is required.',
                    'email.required' => 'Email is required.',
                    'email.email' => 'Please provide a valid email address.',
                    'mobile.required' => 'Mobile no is required.',
                    'role_id.required' => 'Select user role.',
                ]);

                // Check if validation failed
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                // Start a database transaction
                DB::beginTransaction();

                // Prepare the data for updating or creating the user
                $array = [
                    'name' => $request->input('name'),
                    'user_name' => $request->input('user_name'),
                    'email' => $request->input('email'),
                    'mobile' => $request->input('mobile'),
                    'role_id' => $request->input('role_id'),
                    'updated_by' => auth()->user()->id,
                ];

                // Check if the email already exists for another user
                $userEmailExists = User::where('email', $array['email'])
                    ->where('uuid', '!=', $uuid)
                    ->exists();

                if ($userEmailExists) {
                    DB::rollback();
                    return redirect()->back()->withErrors(['User Email already exists.'])->withInput();
                }

                // Update or create the user record
                User::updateOrCreate(['uuid' => $uuid], $array);

                // Commit the transaction
                DB::commit();

                // Redirect to the users list with success message
                return redirect('admin/users/list')->with('success', 'User details updated successfully.');
            }

            // If GET request, retrieve user details and show edit form
            $details = User::where('uuid', $uuid)->firstOrFail();
            return view('admin.pages.users.edit', compact('details'));
        } catch (\Exception $e) {
            // Rollback transaction on error
            DB::rollback();
            // Log the error message
            Log::error('User edit error: ' . $e->getMessage());
            // Redirect back with error message
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function editProfile(Request $request, $uuid)
    {

        if ($request->isMethod('post')) {
            // Validate the request data
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'website' => 'nullable|url',
                'brochure_link' => 'nullable|url',
                'profile_image' => 'nullable|string',  // Optional field
            ], [
                'name.required' => 'Name field is required.',
            ]);

            // Check if validation failed
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // Check base64 image size manually if provided
            $profileImage = $request->input('profile_image');

            if ($profileImage) {
                // Remove the data URL part (e.g., "data:image/png;base64,")
                $imageData = explode(',', $profileImage)[1];
                // Decode the base64 string
                $imageData = base64_decode($imageData);
                // Check the size of the decoded image
                if (strlen($imageData) > 2 * 1024 * 1024) { // 2MB
                    return redirect()->back()->withErrors(['profile' => 'The profile image size must not exceed 2MB.'])->withInput();
                }
            }



            try {


                // Prepare the data for updating or creating the user
                $array = [
                    'name' => $request->input('name'),
                    'updated_by' => auth()->user()->id,
                ];

                // Process the base64 image if provided
                if ($profileImage) {
                    // Remove the data URL part
                    $imageData = explode(',', $profileImage)[1];
                    // Decode the base64 string
                    $imageData = base64_decode($imageData);
                    // Generate a unique file name
                    $fileName = 'profile_' . time() . '.png'; // Adjust the extension based on the image type
                    // Define the path where the image will be stored
                    $path = public_path('profile/' . $fileName);
                    // Save the image to the specified path
                    file_put_contents($path, $imageData);
                    // Add the image path to the array
                    $array['profile'] = $fileName;
                }
                // Start a database transaction
                DB::beginTransaction();
                // Update or create the user record
                User::updateOrCreate(['uuid' => $uuid], $array);


                if (auth()->user()->role_id == 3) {
                    // industry
                    $industryarray = [

                        'name' => $request->name,
                        // 'research' => $request->research,
                        // 'nodal_address' => $request->nodal_address,
                        // 'nodal_email' => $request->nodal_email,
                        'nodal_contact' => $request->nodal_contact,
                        'nodal_officer_name' => $request->nodal_officer_name,
                        // 'alt_nodal_address' => $request->alt_nodal_address,
                        'nodal_address' => $request->nodal_address,
                        'officer_name_designation' => $request->officer_name_designation,
                        'alt_officer_name' => $request->alt_officer_name,
                        'alt_nodal_designation' => $request->alt_nodal_designation,
                        'alt_email' => $request->alt_email,
                        'alternate_contact_details' => $request->alternate_contact_details,
                        'product_portfolio' => $request->product_portfolio,
                        'availability_of_rd' => $request->availability_of_rd,
                        'rd_details' => $request->rd_details,
                        'rd_requirement' => $request->rd_requirement,
                        'infrastructure_available' => $request->infrastructure_available,
                        'website' => $request->website,
                        'brochure_link' => $request->brochure_link,
                        'created_by' => auth()->user()->id,

                        // 'brochure'=>  $imagePath
                        // 'password' => bcrypt("123456"),
                    ];

                    if ($request->hasFile('filename')) {
                        $image = $request->file('filename');
                        $imageName = time() . '.' . $image->getClientOriginalExtension();
                        $imagePath = $image->storeAs('brochure', $imageName, 'public');
                        $industryarray['brochure'] =  $imagePath;
                    }

                    //$response = Industry::where('id', auth()->user()->industry_id)->update($industryarray);


                }



                // Commit the transaction
                DB::commit();

                // Redirect to the users list with success message
                return back()->with('success', 'User details updated successfully.');
            } catch (\Exception $e) {
                // Rollback the transaction in case of an error
                DB::rollBack();
                return redirect()->back()->withErrors(['error' => $e->getMessage()]);
            }
        }
        // If GET request, retrieve user details and show edit form



        $details = User::where('uuid', $uuid)->firstOrFail();
        // return $industry;
        return view('admin.pages.users.profile', compact('details'));
    }


    public function changePassword(Request $request, $uuid)
    {

        if ($request->isMethod('post')) {

            $validator = Validator::make($request->all(), [
                'old_password' => 'required',
                'password' => [
                    'required',
                    'confirmed', // Ensures password and confirm_password match
                    'min:8',
                    'max:12',
                    'regex:/[a-z]/', // At least one lowercase letter
                    'regex:/[A-Z]/', // At least one uppercase letter
                    'regex:/[0-9]/', // At least one number
                    'regex:/[@$!%*?&]/', // At least one special character
                ],
                'password_confirmation' => 'required', // Ensures confirm_password is also required
            ], [
                'password.regex' => 'Password must include at least one uppercase letter, one lowercase letter, one number, and one special character.',
                'password.confirmed' => 'The password confirmation does not match.',
            ]);

            // Check if validation failed
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // Start a database transaction
            DB::beginTransaction();

            try {
                // Check old password
                $user = Auth::user();
                if (!Hash::check($request->input('old_password'), $user->password)) {
                    return redirect()->back()->withErrors(['old_password' => 'The old password is incorrect.']);
                }

                // Check if the new password has been used before
                $passwordHistories = PasswordHistory::where('user_id', $user->id)->get();
                foreach ($passwordHistories as $history) {
                    if (Hash::check($request->password, $history->password)) {
                        return back()->withErrors(['password' => 'You cannot reuse a previous password']);
                    }
                }

                // Save the current password to the history before changing it
                PasswordHistory::create([
                    'user_id' => $user->id,
                    'password' => $user->password, // Save the current hashed password
                ]);

                // Update the user's password
                $array = [
                    'password' => Hash::make($request->input('password_confirmation')),
                    'password_changed_at' => now(),
                ];
                // Update or create the user record
                User::updateOrCreate(['uuid' => $uuid], $array);

                // Commit the transaction
                DB::commit();

                // Redirect to the users list with success message
                return back()->with('success', 'User details updated successfully.');
            } catch (\Exception $e) {
                // Rollback the transaction in case of an error
                DB::rollBack();
                return redirect()->back()->withErrors(['error' => $e->getMessage()]);
            }
        }
        // If GET request, retrieve user details and show edit form
        $details = User::where('uuid', $uuid)->firstOrFail();
        return view('admin.pages.users.change-password', compact('details'));
    }


    public function delete($uuid)
    {
        try {
            if ($uuid) {
                DB::beginTransaction();
                $cat = User::find($uuid);
                if ($cat->delete()) {
                    DB::commit();
                    return messageFlash('success', 'User deleted successfully.');
                } else {
                    return messageFlash('error', 'Failed to delete try again.');
                }
            } else {
                return messageFlash('error', 'User details not found.');
            }
        } catch (\Exception $e) {
            DB::rollback();
            return messageFlash('error', $e->getMessage());
        }
    }

    public function updateStatus(Request $request)
    {
        try {
            if ($request->id) {
                DB::beginTransaction();
                $status = ($request->mode == "true") ? $status = '1' : $status = '0';
                $updateArr = [
                    'status' => $status,
                ];
                $data = User::UpdateOrCreate(['uuid' => $request->id], $updateArr);
                DB::commit();
                if ($data) {
                    if ($status == "0") {
                        return responseJson(false, 'User status now inactive.', '200', []);
                    } else {
                        return responseJson(true, 'User status now active.', '200', []);
                    }
                } else {
                    return responseJson(false, 'status failed to update.', '400', []);
                }
            } else {
                return messageFlash('error', 'User details not found.');
            }
        } catch (\Exception $e) {
            DB::rollback();
            return messageFlash('error', $e->getMessage());
        }
    }
}
