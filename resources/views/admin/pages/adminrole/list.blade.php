@extends('admin.layouts.admin-layout')
{{-- header Section --}}
@section('header')
    @parent
@endsection
{{-- Content --}}
@section('content')
    <div class="table-outer mt-2">
        <div class="table-header d-flex justify-content-between border-0 pt-3 pb-3">
            <h3 class="card-label">User Role List
            </h3>
            <!--begin::Button-->
            <a href="{{ url('/admin/roles/add') }}" class="btn btn-primary font-weight-bolder">
                <i class="la la-plus"></i>Add User Role</a>
            <!--end::Button-->
        </div>
        <div class="table-body">
            <!--begin: Datatable-->
            <table class="table data-table table-bordered table-hover" id="myTable">
                <thead>
                    <tr>
                        <th class="custom_sno">SNo.</th>
                        <th>Role Name</th>
                        {{-- <th>Status</th> --}}
                        <th class="custom_action">View | Permission</th>
                    </tr>
                </thead>
                <tbody>
                    @if (count($roles) > 0)
                        @foreach ($roles as $key => $value)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $value->role }}</td>
                                {{-- <td>
                                    <a href="{{ url('admin/roles/status/' . $value->uuid . '/' . $value->status) }}"
                                        onclick="changeStatus(this)">
                                        <span
                                            class="btn btn-{{ $value->status == 1 ? 'success' : 'danger' }} label-inline">
                                            {{ $value->status == 1 ? 'Active' : 'InActive' }}
                                        </span>
                                    </a>
                                </td> --}}
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ url('/admin/roles/edit/' . $value->uuid) }}"
                                            class="btn btn-clean btn-sm btn-icon btn-info" title="Edit details"
                                            data-toggle="tooltip">
                                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i> Edit
                                        </a>
                                        <a href="{{ url('/admin/roles/permissions/' . $value->uuid) }}"
                                            class="btn btn-clean btn-sm btn-icon btn-primary" title="View Permissions"
                                            data-toggle="tooltip">
                                            <i class="fa fa-user" aria-hidden="true"></i> Permission
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif

                </tbody>
            </table>
            <!--end: Datatable-->
            <div class="d-flex justify-content-end">
                <nav>
                    {{ $roles ? $roles->links() : '' }}
                </nav>
            </div>
        </div>
    </div>


    <script>
        function changeStatus() {
            confirm("Do you want to change status?");
        }
    </script>
@endsection

{{-- Styles Section --}}
@section('styles')
@endsection


{{-- Scripts Section --}}
@section('scripts')
@endsection
