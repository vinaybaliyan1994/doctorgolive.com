<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index($customerId = null)
    {

        try {
            $roles = Role::orderBy('uuid', 'desc')->paginate(8);
            // dd($patients);
            return view('admin.pages.adminrole.list', compact('roles'));
        } catch (\Exception $e) {
            dd($e);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    public function add(Request $request, $roleId = null)
    {
        try {
            if ($request->isMethod('post')) {
                $validator = Validator::make($request->all(), [
                    'role' => 'required',
                ], [
                    'role.required' => 'Enter role title.',
                ]);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput($request->all());
                }

                DB::beginTransaction();


                $array = [
                    'role' => $request->role,
                    'created_by' => auth()->user()->id,
                    'updated_by' => auth()->user()->id,

                ];
                $UserMobile = Role::where('role', $array['role'])->exists();
                if ($UserMobile) {
                    return redirect()->back()->withErrors(['Role title already exist.'])->withInput($request->all());
                }
                // dd(  $array );
                $response = Role::UpdateOrCreate(['uuid' => null], $array);
                DB::commit();
                return redirect('/admin/roles/list')->with('success', 'Role details added successfully.');
            }
            return view('admin.pages.adminrole.add');
        } catch (\Exception $e) {
            dd($e);
            DB::rollback();
            return redirect()->back()->withErrors($e->getMessage());
        }
    }
    public function edit(Request $request, $uuid)
    {
        try {
            if ($request->isMethod('post')) {
                $validator = Validator::make($request->all(), [
                    'role' => 'required',
                ], [
                    'role.required' => 'Enter role title.',
                ]);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput($request->all());
                }

                DB::beginTransaction();


                $array = [
                    'role' => $request->role,
                    'updated_by' => auth()->user()->id,

                ];
                $UserEmail = Role::where('role', $array['role'])->where('uuid', '!=', $uuid)->exists();
                if ($UserEmail) {
                    return redirect()->back()->withErrors(['Role title already exist.'])->withInput($request->all());
                }

                // dd(  $array );
                $response = Role::UpdateOrCreate(['uuid' => $uuid], $array);
                DB::commit();
                return redirect('admin/roles/list')->with('success', 'Role details added successfully.');
            }

            $details = Role::where('uuid',   $uuid)->first();
            if ($details) {
                return view('admin.pages.adminrole.edit', compact('details'));
            } else {
                return redirect()->back()->withErrors(['Role details not exist.']);
            }
        } catch (\Exception $e) {
            dd($e);
            DB::rollback();
            return redirect()->back()->withErrors($e->getMessage());
        }
    }
    public function permissions(Request $request, $uuid)
    {
        try {
            if ($request->isMethod('post')) {
                // dd($request->all());

                DB::beginTransaction();

                $permissionArray = [];
                $modules = modulesList();
                if ($modules) {
                    foreach ($modules as $key => $module) {
                        if (isset($request['permissions'][$module['id']])) {
                            $permission = $request['permissions'][$module['id']];
                        } else {
                            $permission = 0;
                        }
                        $permissionArray[$module['slug']] = (int) $permission;
                    }
                }
                $array = [
                    'permission' => json_encode($permissionArray),
                    'updated_by' => auth()->user()->id,
                ];

                // dd(  $array );
                $response = Role::UpdateOrCreate(['uuid' => $uuid], $array);
                DB::commit();
                return redirect('admin/roles/list')->with('success', 'Role permissions updated successfully.');
            }

            $details = Role::where('uuid', $uuid)->first();
            if ($details) {
                return view('admin.pages.adminrole.permission', compact('details'));
            } else {
                return redirect()->back()->withErrors(['Role details not exist.']);
            }
        } catch (\Exception $e) {
            dd($e);
            DB::rollback();
            return redirect()->back()->withErrors($e->getMessage());
        }
    }



    // public function delete($uuid)
    // {
    //     try {
    //         if ($uuid) {
    //             DB::beginTransaction();
    //             $cat = Patient::find($uuid);
    //             if ($cat->delete()) {
    //                 DB::commit();
    //                 return redirect()->back()->with('success', 'Patient deleted successfully.');
    //             } else {
    //                 return redirect()->back()->with('error', 'Failed to delete try again.');
    //             }
    //         } else {
    //             return redirect()->back()->with('error', 'Patient details not found.');
    //         }
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return redirect()->back()->with('error', $e->getMessage());
    //     }
    // }


    public function updateStatus($uuid, $status)
    {
        try {
            if ($uuid) {
                DB::beginTransaction();
                $status = ($status == 1) ? $status = '0' : $status = '1';
                $updateArr = [
                    'status' => $status,
                ];
                $response = Role::UpdateOrCreate(['uuid' => $uuid], $updateArr);
                DB::commit();
                return redirect()->back()->with('success', 'Role status updated successfully.');
            } else {
                return redirect()->back()->with('error', 'Role details not found.');
            }
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

}
