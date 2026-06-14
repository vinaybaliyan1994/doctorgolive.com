<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Enquiry;
use DataTables;
use Carbon\Carbon;
use App\Models\PujaEnquiry;
use App\Models\TaxiEnquiry;
use App\Models\DoctorEnquiry;
use App\Models\HotelEnquiry;
use Embed\Adapters\Carto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class EnquiryController extends Controller
{
    // ===========================DoctorEnquiryIndex===========================
    function DoctorEnquiryIndex(Request $request)
    {
        if ($request->ajax()) {
            $status = request('status');
            if ($status == '0') {
                $status = '2';
            }
            $data = Appointment::with('doctor')->select('*');
            return Datatables::of($data)
                ->addIndexColumn()
                ->escapeColumns([])->addColumn('status', function ($row) {
                    $checked = $row->status == 1 ? "checked" : "";
                    $status = '<input type="checkbox" class="changStatus nativeCheckbox" data-url="' . url("admin/locations/update-status") . '" data-id="' . $row->id . '" netliva-switch data-active-text="Active" data-passive-text="InActive" data-passive-text="Script" data-active-color="#0A0" data-passive-color="#C00" ' . $checked . '>';
                    return $status;
                })->addColumn('doctor_id', function ($row) {
                    return  $row->doctor->title ?? '';
                })->addColumn('created_at', function ($row) {
                    return  Carbon::parse($row->created_at)->format('d-M-Y');
                })

                ->escapeColumns([])->addColumn('action', function ($row) {
                    // Dynamic Modal for each row
                    $modalId = 'modal_' . $row->uuid; // Unique ID for each row's modal

                    $model = '<div class="modal fade" id="' . $modalId . '" tabindex="-1" role="dialog" aria-labelledby="showDetails" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="showDetails">Enquiry Of ' . e($row->name) . '</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Name</th>
                            <td>' . e($row->name) . '</td>
                        </tr>
                        <tr>
                            <th>E-mail</th>
                            <td>' . e($row->email) . '</td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td>' . e($row->phone) . '</td>
                        </tr>
                        <tr>
                            <th>Preferred Date</th>
                            <td>' . ($row->appointment_date ? Carbon::parse($row->appointment_date)->format('d-M-Y') : 'N/A') . '</td>
                        </tr>
                        <tr>
                            <th>Preferred Time</th>
                            <td>' . ($row->appointment_time ? Carbon::parse($row->appointment_time)->format('h:i A') : 'N/A') . '</td>
                        </tr>
                        <tr>
                            <th>Page-From</th>
                            <td>' . e($row->page_url ?? 'N/A') . '</td>
                        </tr>
                        <tr>
                            <th>Additional Message</th>
                            <td>' . e($row->message ?? 'N/A') . '</td>
                        </tr>
                        <tr>
                            <th>Date</th>
                            <td>' . ($row->created_at ? Carbon::parse($row->created_at)->format('d-M-Y') : 'N/A') . '</td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>'; // Action buttons
                  //  $delete = '<a href="javascript:void(0)" data-url="' . route('DoctorEnquiry.delete', $row->uuid) . '" class="btn btn-sm btn-danger btn-icon dataDelete" title="Delete"><i class="bx bxs-trash-alt"></i> Delete</a>';
                    $status = '
                            <div class="btn-group">
                                <button type="button" data-toggle="modal" data-target="#' . $modalId . '" class="btn btn-sm btn-primary btn-icon" title="View details">
                                    <i class="bx bx-show-alt"></i> View
                                </button>
                                
                            </div>' . $model;

                    return $status;
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        return view('admin.pages.enquiry.enquiry-doctor');
    }

    public function DoctorEnquiryDelete($uuid)
    {
        try {
            if ($uuid) {
                DB::beginTransaction();
                $cat = DoctorEnquiry::where('uuid', $uuid)->delete();
                if ($cat) {
                    DB::commit();
                    return responseJson('success', 'Doctor Enquiry  deleted successfully.', '200');
                } else {
                    return responseJson('error', 'Failed to delete try again.', '400');
                }
            } else {
                return responseJson('error', 'Doctor Enquiry details not found.', '400');
            }
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    // ===========================DoctorEnquiryIndex===========================

   
  
    // ===========================ContactEnquiryIndex===========================

    function ContactEnquiryIndex(Request $request)
    {
        if ($request->ajax()) {
            $status = request('status');
            if ($status == '0') {
                $status = '2';
            }
            $data = Enquiry::select('*');
            return Datatables::of($data)
                ->addIndexColumn()
                ->escapeColumns([])->addColumn('status', function ($row) {
                    $checked = $row->status == 1 ? "checked" : "";
                    $status = '<input type="checkbox" class="changStatus nativeCheckbox" data-url="' . url("admin/locations/update-status") . '" data-id="' . $row->id . '" netliva-switch data-active-text="Active" data-passive-text="InActive" data-passive-text="Script" data-active-color="#0A0" data-passive-color="#C00" ' . $checked . '>';
                    return $status;
                })->addColumn('created_at', function ($row) {
                    return  Carbon::parse($row->created_at)->format('d-M-Y');
                })

                ->escapeColumns([])->addColumn('action', function ($row) {
                    // Dynamic Modal for each row
                    $modalId = 'modal_' . $row->uuid; // Unique ID for each row's modal

                    $model = '
                        <div class="modal fade" id="' . $modalId . '" tabindex="-1" aria-labelledby="showDetails" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="showDetails">Enquiry Of ' . $row->name . '</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                       <table class="table table-bordered">
                                       <tr>
                                            <th>Name</th>
                                        <td>' . $row->name . '</td>
                                        </tr>
                                        <tr>
                                            <th>E-mail</th>
                                        <td>' . $row->email . '</td>
                                        </tr>
                                        <tr>
                                            <th>Phone</th>
                                        <td>' . $row->phone . '</td>
                                        </tr>
                                        <tr>
                                            <th>Subject</th>
                                        <td>' . $row->subject . '</td>
                                        </tr>

                                        <tr>
                                            <th>Page-From</th>
                                        <td>' . $row->page_url . '</td>
                                        </tr>
                                        <tr>
                                            <th>Message</th>
                                        <td>' . $row->enq_message . '</td>
                                        </tr>
                                        <tr>
                                            <th>Date</th>
                                        <td>' . Carbon::parse($row->created_at)->format('d-M-Y') . '</td>
                                       </tr>
                                       </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>';

                    // Action buttons
                    $status = '
                            <div class="btn-group">
                                <button type="button" data-bs-toggle="modal" data-bs-target="#' . $modalId . '" class="btn btn-sm btn-primary btn-icon" title="View details">
                                    <i class="bx bx-show-alt"></i> View
                                </button>
                                <a href="javascript:void(0)" data-url="' . route('DoctorEnquiry.delete', $row->uuid) . '" class="btn btn-sm btn-danger btn-icon dataDelete" title="Delete">
                                    <i class="bx bxs-trash-alt"></i> Delete
                                </a>
                            </div>' . $model;

                    return $status;
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        return view('admin.pages.enquiry.enquiry-contact');
    }
    public function ContactEnquiryDelete($uuid)
    {
        try {
            if ($uuid) {
                DB::beginTransaction();
                $cat = Enquiry::where('uuid', $uuid)->delete();
                if ($cat) {
                    DB::commit();
                    return responseJson('success', 'Contact Enquiry  deleted successfully.', '200');
                } else {
                    return responseJson('error', 'Failed to delete try again.', '400');
                }
            } else {
                return responseJson('error', 'Contact Enquiry details not found.', '400');
            }
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    // ===========================ContactEnquiryIndex===========================


}
