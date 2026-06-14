<?php

namespace App\Http\Controllers\admin;

use DataTables;
use App\Models\Post;
use App\Models\Doctor;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        try {
            $page_title = 'Doctor Master';
            $page_description = '';
            $breadcrumbs = [
                [
                    'title' => 'Doctor Master',
                    'url' => '',
                ]
            ];

            if ($request->ajax()) {
                $status = request('status');
                if ($status == '0') {
                    $status = '2';
                }
                $data = Doctor::select('*')->latest('created_at');
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->escapeColumns([])->addColumn('status', function ($row) {
                        $checked = $row->status == 1 ? "checked" : "";
                        $status = '<input type="checkbox" class="changStatus nativeCheckbox" data-url="' . url("admin/doctors/update-status") . '" data-id="' . $row->id . '" netliva-switch data-active-text="Active" data-passive-text="InActive" data-passive-text="Script" data-active-color="#0A0" data-passive-color="#C00" ' . $checked . '>';
                        return $status;
                    })
                    ->addColumn('home', function ($row) {
                        $homeChecked = $row->home == 1 ? "checked" : "";
                        $home = '<input type="checkbox" class="changStatus nativeCheckbox" data-url="' . route("doctors.updateStatus") . '" data-id="' . $row->id . '"  data-column="home" netliva-switch data-active-text="Active" data-passive-text="InActive" data-passive-text="Script" data-active-color="#0A0" data-passive-color="#C00" ' . $homeChecked . '>';
                        return $home;
                    })->addColumn('footer', function ($row) {
                        $homeChecked = $row->footer == 1 ? "checked" : "";
                        $home = '<input type="checkbox" class="changStatus nativeCheckbox" data-url="' . route("doctors.updateStatus") . '" data-id="' . $row->id . '"  data-column="footer" netliva-switch data-active-text="Active" data-passive-text="InActive" data-passive-text="Script" data-active-color="#0A0" data-passive-color="#C00" ' . $homeChecked . '>';
                        return $home;
                    })->addColumn('header', function ($row) {
                        $homeChecked = $row->header == 1 ? "checked" : "";
                        $home = '<input type="checkbox" class="changStatus nativeCheckbox" data-url="' . route("doctors.updateStatus") . '" data-id="' . $row->id . '"  data-column="header" netliva-switch data-active-text="Active" data-passive-text="InActive" data-passive-text="Script" data-active-color="#0A0" data-passive-color="#C00" ' . $homeChecked . '>';
                        return $home;
                    })
                    ->escapeColumns([])->addColumn('action', function ($row) {
                        $status = '<div class="btn-group"><a href="' . route("doctors.edit", $row->uuid) . '"class="btn btn-sm btn-primary btn-icon" title="Edit details" ><i class="fa fa-edit"></i> edit</a><a href="javascript:void(0)" data-url="' . route("doctors.delete", $row->uuid) . '"class="btn btn-sm btn-danger btn-icon dataDelete"  title="Delete" ><i class="fa fa-trash"></i> Delete</a> </div> ';

                        return $status;
                    })
                    ->rawColumns(['action', 'status'])
                    ->make(true);
            }
            return view('admin.pages.doctors.list');
        } catch (\Exception $e) {
            dd($e);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    public function add(Request $request)
    {

        // return $request->all();
       if ($request->isMethod('post')) {
            // Validate the request data
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'slug' => 'required',
                'category_id' => 'nullable|string',
                'location_id' => 'nullable|string',
                'map' => 'nullable|string',
                'hospital_name' => 'nullable|string',
                'experience' => 'nullable|string',
                'amount' => 'required|numeric',
                'website' => 'nullable|url',
                'qualification' => 'nullable|string',
                'language' => 'required|string',
                'address' => 'nullable|string',
                'city' => 'required|string',
                'state' => 'required|string',
                'pincode' => 'required|string',
                'phone' => 'nullable|numeric',
                'email' => 'nullable|email',
                // 'included' => 'required|array|min:1',
                // 'included.*' => 'required',

                // 'excluded' => 'required|array|min:1',
                // 'excluded.*' => 'required',

                'details' => 'required',

                'images' => 'required|array|min:1',
                'images.*' => 'required',

                //  'from_date' => 'required|array|min:1',
                // 'from_date.*' => 'required',

                // 'end_date' => 'required|array|min:1',
                // 'end_date.*' => 'required',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::beginTransaction();

            try {

                // Process images
                // Process images
                $imagesData = [];
                $images = $request->input('images', []);

                foreach ($images as $key => $image) {
                    $imagesData[] = [
                        ($key + 1) => $image,
                    ];
                }

                // Process TripSchedule
                // $TripSchedule = [];
                // $from_date = $request->input('from_date', []);
                // $end_date = $request->input('end_date', []);

                // foreach ($from_date as $key => $dateFrom) {
                //     $TripSchedule[] = [
                //         'from_date' => $dateFrom,
                //         'end_date' => $end_date[$key] ?? '',
                //     ];
                // }

                // Prepare the data to insert or update the doctor
                $doctorData = [
                    'title' => $request->title,
                    'slug' => $request->slug,
                    'category_id' => $request->category_id,
                    'location_id' => $request->location_id,
                    'map' => $request->map,
                    'hospital_name' => $request->hospital_name,
                    'experience' => $request->experience,
                    'amount' => $request->amount,
                    'website' => $request->website,
                    'qualification' => $request->qualification,
                    'language' => $request->language,
                    'phone' => $request->phone,
                    'email' => $request->email,
                    'address' => $request->address,
                    'city' => $request->city,
                    'state' => $request->state,
                    'pincode' => $request->pincode,
                    'is_top' => $request->is_top,
                    'meta_title' => $request->meta_title,
                    'meta_description' => $request->meta_description,
                    'meta_keyword' => json_encode($request->input('meta_keyword', [])),
                    'meta_tag' => json_encode($request->input('meta_tag', [])),
                    //'trip_schedules' => json_encode($TripSchedule), // Ensure it's JSON encoded
                    //'included' => json_encode($request->input('included', [])), // Ensure it's JSON encoded
                    // 'excluded' => json_encode($request->input('excluded', [])), // Ensure it's JSON encoded
                    'details' => $request->details,
                    'images' => json_encode($imagesData), // Ensure it's JSON encoded
                ];
                // Insert or update the doctor record
                $response = Doctor::updateOrCreate(['uuid' => $request->input('uuid')], $doctorData);
                //   return $doctorData;
                DB::commit();

                return redirect('admin/doctors/list')->with('success', 'Doctor details added/updated successfully.');
            } catch (\Exception $e) {
                DB::rollback();
                // return $e->getMessage();
                return redirect()->back()->withErrors($e->getMessage());
            }
        }

        $locations = Post::where(['post_type' => 'location', 'status' => '1'])->get();
        $categories = Post::where(['post_type' => 'doctor-category', 'status' => '1'])->get();

        return view('admin.pages.doctors.add', compact('categories', 'locations'));
    }

    public function edit(Request $request, $uuid)
    {
      // return $request->all();
        if ($request->isMethod('post')) {
            // Validate the request data
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'slug' => 'required',
                'category_id' => 'nullable|string',
                'location_id' => 'nullable|string',
                'map' => 'nullable|string',
                'hospital_name' => 'nullable|string',
                'experience' => 'nullable|string',
                'amount' => 'required|numeric',
                'website' => 'nullable|url',
                'qualification' => 'nullable|string',
                'language' => 'required|string',
                'address' => 'nullable|string',
                'city' => 'required|string',
                'state' => 'required|string',
                'pincode' => 'required|string',
                'phone' => 'nullable|numeric',
                'email' => 'nullable|email',
                // 'included' => 'required|array|min:1',
                // 'included.*' => 'required',

                // 'excluded' => 'required|array|min:1',
                // 'excluded.*' => 'required',

                'details' => 'required',

                'images' => 'required|array|min:1',
                'images.*' => 'required',

                //  'from_date' => 'required|array|min:1',
                // 'from_date.*' => 'required',

                // 'end_date' => 'required|array|min:1',
                // 'end_date.*' => 'required',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            DB::beginTransaction();

            try {

                // Process images
                // Process images
                $imagesData = [];
                $images = $request->input('images', []);

                foreach ($images as $key => $image) {
                    $imagesData[] = [
                        ($key + 1) => $image,
                    ];
                }

                // Process TripSchedule
                // $TripSchedule = [];
                // $from_date = $request->input('from_date', []);
                // $end_date = $request->input('end_date', []);

                // foreach ($from_date as $key => $dateFrom) {
                //     $TripSchedule[] = [
                //         'from_date' => $dateFrom,
                //         'end_date' => $end_date[$key] ?? '',
                //     ];
                // }

                // Prepare the data to insert or update the doctor
                $doctorData = [
                    'title' => $request->title,
                    'slug' => $request->slug,
                    'category_id' => $request->category_id,
                    'location_id' => $request->location_id,
                    'map' => $request->map,
                    'hospital_name' => $request->hospital_name,
                    'experience' => $request->experience,
                    'amount' => $request->amount,
                    'website' => $request->website,
                    'qualification' => $request->qualification,
                    'language' => $request->language,
                    'phone' => $request->phone,
                    'email' => $request->email,
                    'address' => $request->address,
                    'city' => $request->city,
                    'state' => $request->state,
                    'pincode' => $request->pincode,
                    'is_top' => $request->is_top,
                    'meta_title' => $request->meta_title,
                    'meta_description' => $request->meta_description,
                    'meta_keyword' => json_encode($request->input('meta_keyword', [])),
                    'meta_tag' => json_encode($request->input('meta_tag', [])),
                    //'trip_schedules' => json_encode($TripSchedule), // Ensure it's JSON encoded
                    //'included' => json_encode($request->input('included', [])), // Ensure it's JSON encoded
                    // 'excluded' => json_encode($request->input('excluded', [])), // Ensure it's JSON encoded
                    'details' => $request->details,
                    'images' => json_encode($imagesData), // Ensure it's JSON encoded
                ];
                // Insert or update the doctor record
                $response = Doctor::updateOrCreate(['uuid' => $uuid], $doctorData);
                //   return $doctorData;
                DB::commit();

                return redirect('admin/doctors/list')->with('success', 'Doctor details updated successfully.');
            } catch (\Exception $e) {
                DB::rollback();
                // return $e->getMessage();
                return redirect()->back()->withErrors($e->getMessage());
            }
        }

        $result = Doctor::where('uuid', $uuid)->first();
        $categories = Post::where(['post_type' => 'doctor-category', 'status' => '1'])->get();
        $locations = Post::where(['post_type' => 'location', 'status' => '1'])->get();

        if ($result) {
            return view('admin.pages.doctors.edit', compact('result', 'categories', 'locations'));
        } else {
            return redirect()->back()->withErrors(['doctors details not found.']);
        }
    }

    public function delete($id)
    {
        try {
            if ($id) {
                DB::beginTransaction();
                $cat = Doctor::find($id);
                if ($cat->delete()) {
                    DB::commit();
                    return responseJson('success', 'Doctor  deleted successfully.', '200');
                } else {
                    return responseJson('error', 'Failed to delete try again.', '400');
                }
            } else {
                return responseJson('error', 'Doctor details not found.', '400');
            }
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function updateStatus(Request $request)
    {
        try {
            if ($request->id) {
                DB::beginTransaction();
                $status = ($request->mode == "true") ? $status = '1' : $status = '0';
                $updateArr = ['status' => $status];

                $data = Doctor::UpdateOrCreate(['id' => $request->id], $updateArr);
                DB::commit();
                if ($data) {
                    return responseJson(true, ' status updated successfully.', 200);
                } else {
                    return responseJson(false, ' status failed to update.', 200);
                }
            } else {
                return messageFlash(false, ' details not found.', 200);
            }
        } catch (\Exception $e) {
            DB::rollback();
            // return messageFlash('error', $e->getMessage());
            return responseJson('false', 'something went wrong.', '403 ');
        }
    }

    public function import(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'file' => 'required|mimes:csv,txt',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            try {
                DB::beginTransaction();

                $file = $request->file('file');
                $csvData = array_map('str_getcsv', file($file->getRealPath()));
                $header = array_shift($csvData); // Remove header row

                // Expected headers
                $expectedHeaders = [
                    'title',
                    'slug',
                    'category_id',
                    'location_id',
                    'map',
                    'hospital_name',
                    'experience',
                    'amount',
                    'website',
                    'qualification',
                    'language',
                    'phone',
                    'email',
                    'address',
                    'city',
                    'state',
                    'pincode',
                    'is_top',
                    'meta_title',
                    'meta_description',
                    'meta_keyword',
                    'meta_tag',
                    'details',
                    'images'
                ];

                if ($header !== $expectedHeaders) {
                    return redirect()->back()->with('error', 'Invalid CSV format. Expected headers: ' . implode(',', $expectedHeaders));
                }

                // Fetch valid category and location slugs
                $categories = Post::where('post_type', 'doctor-category')
                    ->pluck('id', 'slug')
                    ->toArray();
                $locations = Post::where('post_type', 'location')
                    ->pluck('id', 'slug')
                    ->toArray();

                // Debugging: Log available categories and locations
                Log::info('Available Categories: ' . json_encode($categories));
                Log::info('Available Locations: ' . json_encode($locations));

                $skippedRows = [];
                $importedCount = 0;

                foreach ($csvData as $index => $row) {
                    // Ensure row has correct number of columns
                    if (count($row) !== count($expectedHeaders)) {
                        DB::rollback();
                        return redirect()->back()->with('error', "Invalid data in CSV at row " . ($index + 2) . ": incorrect number of columns.");
                    }

                    $row = array_combine($expectedHeaders, $row);

                    // Map category_id and location_id to integers
                    $category_id = !empty($row['category_id']) && isset($categories[$row['category_id']])
                        ? $categories[$row['category_id']]
                        : null;
                    $location_id = !empty($row['location_id']) && isset($locations[$row['location_id']])
                        ? $locations[$row['location_id']]
                        : null;

                    // if ($row['category_id'] && !$category_id) {
                    //     DB::rollback();
                    //     return redirect()->back()->with('error', "Invalid category_id '{$row['category_id']}' at row " . ($index + 2) . ". Available categories: " . implode(', ', array_keys($categories)));
                    // }
                    // if ($row['location_id'] && !$location_id) {
                    //     DB::rollback();
                    //     return redirect()->back()->with('error', "Invalid location_id '{$row['location_id']}' at row " . ($index + 2) . ". Available locations: " . implode(', ', array_keys($locations)));
                    // }

                    $validator = Validator::make($row, [
                        'title' => 'required',
                        'slug' => 'nullable',
                        'category_id' => 'nullable|string',
                        'location_id' => 'nullable|string',
                        'map' => 'nullable|string',
                        'hospital_name' => 'nullable|string',
                        'experience' => 'nullable|string',
                        'amount' => 'required|numeric',
                        'website' => 'nullable|url',
                        'qualification' => 'nullable|string',
                        'language' => 'required|string',
                        'address' => 'nullable|string',
                        'city' => 'nullable|string',
                        'state' => 'nullable|string',
                        'pincode' => 'nullable|string',
                        'phone' => 'nullable|numeric',
                        'email' => 'nullable|email',
                        'details' => 'nullable',
                        'images' => 'nullable',
                    ]);

                    if ($validator->fails()) {
                        DB::rollback();
                        return redirect()->back()->withErrors($validator)->with('error', "Validation failed at row " . ($index + 2));
                    }

                    // Check if phone or email already exists
                    $existingDoctor = Doctor::where(function ($query) use ($row) {
                        if (!empty($row['phone'])) {
                            $query->orWhere('phone', $row['phone']);
                        }
                        if (!empty($row['email'])) {
                            $query->orWhere('email', $row['email']);
                        }
                    })->first();

                    if ($existingDoctor) {
                        $skippedRows[] = "Row " . ($index + 2) . ": Skipped due to duplicate phone ({$row['phone']}) or email ({$row['email']})";
                        Log::warning("Skipped row " . ($index + 2) . ": Duplicate phone ({$row['phone']}) or email ({$row['email']})");
                        continue;
                    }

                    $doctorData = [
                        'title' => $row['title'],
                        'slug' => $row['slug'] ??  Str::slug($row['title']),
                        'category_id' => $category_id ?? 0,
                        'location_id' => $location_id ?? 0,
                        'map' => $row['map'] ?? '',
                        'hospital_name' => $row['hospital_name'],
                        'experience' => $row['experience'],
                        'amount' => $row['amount'],
                        'website' => $row['website'],
                        'qualification' => $row['qualification'],
                        'language' => $row['language'],
                        'phone' => $row['phone'],
                        'email' => $row['email'],
                        'address' => $row['address'],
                        'city' => $row['city'],
                        'state' => $row['state'],
                        'pincode' => $row['pincode'],
                        'is_top' => $row['is_top'] ? 1 : 0,
                        'meta_title' => $row['meta_title'],
                        'meta_description' => $row['meta_description'],
                        'meta_keyword' => json_encode(array_filter(explode(',', $row['meta_keyword']))),
                        'meta_tag' => json_encode(array_filter(explode(',', $row['meta_tag']))),
                        'details' => $row['details'],
                        'images' => json_encode(array_map(function ($img, $index) {
                            return [$index + 1 => trim($img)];
                        }, array_filter(explode(',', $row['images'])), array_keys(array_filter(explode(',', $row['images']))))) ?? 'storage/photos/06e3b2e0-fbb7-495c-ba5a-298d8b7feea4/Doctor-Thumbnail-e1577333179759.jpg',
                    ];

                    Doctor::updateOrCreate(['slug' => $row['slug']], $doctorData);
                    $importedCount++;
                }

                DB::commit();

                $message = "Imported $importedCount doctors successfully.";
                if (!empty($skippedRows)) {
                    $message .= " Skipped rows: " . implode('; ', $skippedRows);
                }

                return redirect('admin/doctors/list')->with('success', $message);
            } catch (\Exception $e) {
                DB::rollback();
                Log::error('Import Error: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
            }
        }

        return view('admin.pages.doctors.import');
    }

    public function downloadSample()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="doctor_sample.csv"',
        ];

        $columns = [
            'title',
            'slug',
            'category_id',
            'location_id',
            'map',
            'hospital_name',
            'experience',
            'amount',
            'website',
            'qualification',
            'language',
            'phone',
            'email',
            'address',
            'city',
            'state',
            'pincode',
            'is_top',
            'meta_title',
            'meta_description',
            'meta_keyword',
            'meta_tag',
            'details',
            'images'
        ];

        // Fetch sample category and location slugs
        $category = Post::where('post_type', 'doctor-category')->first();
        $location = Post::where('post_type', 'location')->first();

        $sampleData = [
            [
                'Dr. John Doe',
                'dr-john-doe',
                $category ? $category->slug : 'cardiology',
                $location ? $location->slug : 'new-york',
                'https://maps.example.com',
                'City Hospital',
                '10 years',
                '500',
                'https://drjohndoe.com',
                'MD, PhD',
                'English, Spanish',
                '1234567890',
                'john.doe@example.com',
                '123 Main St',
                'New York',
                'NY',
                '10001',
                '1',
                'Dr. John Doe Cardiology',
                'Expert cardiologist in New York',
                'cardiology,heart,doctor',
                'doctor,health',
                'Experienced cardiologist with 10 years of practice.',
                'image1.jpg,image2.jpg'
            ]
        ];

        $callback = function () use ($columns, $sampleData) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($sampleData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
