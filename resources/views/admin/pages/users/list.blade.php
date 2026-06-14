@extends('admin.layouts.admin-layout')
@section('content')
    <div class="table-outer mt-2">
        <div class="table-header d-flex border-0 pt-3 pb-3">
            <h3 class="card-label text-center ">Users</h3>
            <form action="" method="get" class="w-100">
                <div class="row">
                    <div class="col-lg-12 pl-0 pr-0">
                        <div class="d-flex justify-content-center">
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <select id="statusFilter" name="status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="0" @if (request('status') == '0') {{ 'selected' }} @endif>
                                            InActive
                                        </option>
                                        <option value="1" @if (request('status') == '1') {{ 'selected' }} @endif>
                                            Active</option>
                                    </select>
                                    <div class="btn-group">
                                        <button type="submit" class="btn btn-success mt-7" data-toggle="tooltip"
                                            title="Apply Filter">Filter</button>
                                        <a href="{{ url('/admin/users/list') }}" class="btn btn-default mt-7"
                                            data-toggle="tooltip" title="Reset Filter">Reset</a>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <a href="{{ url('/admin/users/add') }}" class="btn btn-primary font-weight-bolder">
                                    <i class="la la-plus"></i>Add User</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="table-body">
            <table class="table table-bordered table-striped data-table">
                <thead>
                    <tr>
                        <th class="custom_sno">SNo.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>User Contact</th>
                        <th>User Role</th>
                        <th class="custom_status">Status</th>
                        <th class="custom_action">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
@endsection

@section('styles')
    <link href="{{ asset('admin/assets/vendors/DataTables/datatables.min.css') }}" rel="stylesheet" />
@endsection

@section('scripts')
    <script src="{{ asset('admin/assets/vendors/DataTables/datatables.min.js') }}" type="text/javascript"></script>
    <script>
        $(document).ready(function() {
            var table = $(".data-table").DataTable({
                serverSide: true,
                ajax: {
                    url: "{{ request('url') }}",
                    data: function(d) {
                        d.status = $('#statusFilter').val(); // Capture status filter value
                    }
                },
                columns: [{
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1; // Serial number
                        }
                    },
                    {
                        data: "name",
                        render: highlightSearchTerm
                    },
                    {
                        data: "email",
                        render: highlightSearchTerm
                    },
                    {
                        data: "mobile",
                        render: highlightSearchTerm
                    },
                    {
                        data: "role",
                        orderable: false,
                        render: highlightSearchTerm
                    },
                    {
                        data: "status",
                        orderable: false
                    },
                    {
                        data: "action",
                        orderable: false,
                        searchable: false
                    }
                ],
                order: [
                    [0, 'desc']
                ]
            });

            // Highlight the matched search term
            function highlightSearchTerm(data, type, row) {
                if (type === 'display' || type === 'filter') {
                    var searchTerm = $('.dataTables_filter input').val();
                    console.log(searchTerm);
                    if (searchTerm) {
                        var regex = new RegExp('(' + searchTerm + ')', 'gi');
                        return data.replace(regex, '<span class="highlight">$1</span>');
                    }
                }
                return data;
            }

            // Trigger DataTable reload on filter change
            $('#statusFilter').on('change', function() {
                table.ajax.reload();
            });
        });
    </script>
@endsection
