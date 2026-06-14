@extends('admin.layouts.admin-layout')
{{-- Content --}}
@section('content')
    <div class="table-outer mt-2">
        <div class="table-header border-0 pt-3 pb-3">
            <h3 class="card-label">{{ $page_title ?? '' }}</h3>
            <div class="row justify-content-center">
                <div class="col-sm-4">
                    <form action="" method="get" class="w-100">
                        <div class="input-group">
                            <select name="status" value="" class="form-control ">
                                <option value="">All Status</option>
                                <option value="0"
                                    @if (request('status') == '0') {{ runTimeSelection(0, request('status')) }} @endif>
                                    InActive</option>
                                <option value="1"
                                    @if (request('status') == '1') {{ runTimeSelection(1, request('status')) }} @endif>
                                    Active</option>
                            </select>

                            <div class="btn-group">
                                <button type="submit" class="btn btn-success mt-7" data-toggle="tooltip"
                                    title="Apply Filter">Filter</button>
                                <a href="{{ url('/admin/users/list') }}" class="btn btn-default mt-7" data-toggle="tooltip"
                                    title="Reset Filter">Reset</a>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-4">
                    <a href="{{ url('/admin/doctors/add') }}" class="btn btn-primary font-weight-bolder">
                        <i class="la la-plus"></i>Add Doctors</a>
                </div>

                <div class="col-lg-2">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                        Import
                    </button>
                </div>
                <div class="col-lg-2">
                    <a class="btn btn-primary" href="{{ route('doctors.downloadSample') }}">Download Sample CSV</a>
                </div>
            </div>
        </div>
        <div class="table-body">
            <!--begin: Datatable-->
            <table class="table table-bordered data-table">
                <thead>
                    <tr>
                        <th class="custom_sno">SNo.</th>
                        <th>Title</th>
                        <th>Slug</th>
                        {{-- <th>Home  <i class="fa fa-eye"></i></th>
                        <th>Footer <i class="fa fa-eye"></i></th>
                        <th>Header <i class="fa fa-eye"></i></th> --}}
                        <th class="custom_status">Status</th>
                        <th class="custom_action">Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
            <!--end: Datatable-->
        </div>
    </div>
        <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Import Doctor</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('doctors.import') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="file" accept=".csv">
                        <button class="btn btn-primary" type="submit">Import</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <!-- PLUGINS STYLES-->
    <link href="{{ asset('admin/assets/vendors/DataTables/datatables.min.css') }}" rel="stylesheet" />
@endsection
@section('scripts')
    <!-- PAGE LEVEL PLUGINS-->
    <script src="{{ asset('admin/assets/vendors/DataTables/datatables.min.js') }}" type="text/javascript"></script>

    <script>
        $(document).ready(function() {
            var table = $(".data-table").DataTable({
                serverSide: true,
                ajax: {
                    url: "{{ request('url') }}",
                    data: function(d) {
                        d.status = $('#statusFilter').val();
                        d.role_id = $('#roleFilter').val();
                    }
                },
                columns: [{
                        "render": function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart +
                                1; // Adjust for pagination
                        }
                    },
                    {
                        data: "title",
                        render: highlightSearchTerm,
                    },
                    {
                        data: "slug",
                        render: highlightSearchTerm,
                    },
                    // {
                    //     data: "home",
                    //     orderable: false
                    // },
                    // {
                    //     data: "footer",
                    //     orderable: false
                    // },
                    // {
                    //     data: "header",
                    //     orderable: false
                    // },
                    {
                        data: "status",
                        orderable: false
                    },
                    {
                        data: "action",
                        name: "action",
                        orderable: false,
                        searchable: false
                    }
                ],
                order: [
                    [1, 'asc'] // Adjust this to the column you want to order by initially
                ],
                initComplete: function() {
                    // No need to reset counter anymore
                }
            });

            function highlightSearchTerm(data, type, row) {
                if ((type === 'display' || type === 'filter') && data) { // Check if data is not null or undefined
                    var searchTerm = $('.dataTables_filter input').val();
                    if (searchTerm) {
                        var regex = new RegExp('(' + searchTerm + ')', 'gi');
                        return data.replace(regex, '<span class="highlight">$1</span>');
                    }
                }
                return data || ''; // Return an empty string if data is null
            }

            $('#statusFilter, #roleFilter').on('change', function() {
                table.ajax.reload(); // Reload table data based on new filter values
            });
        });
    </script>
@endsection
