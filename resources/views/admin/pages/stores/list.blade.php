@extends('admin.layouts.admin-layout')
{{-- Content --}}
@section('content')
    <div class="table-outer">
        <div class="table-header d-flex border-0 pt-3 pb-3">
            <div class="card-title">
                <h3 class="card-label">stores
                    <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->
                </h3>
            </div>
        </div>


        <div class="card-body">
            <div class="row">
                <div class="col-sm-6 pt-3">
                    <form action="" method="get" class="w-100">
                        <div class="row col-lg-12 pl-0 pr-0">
                            <div class="col-sm-3">
                                <div class="dataTables_length">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="0"
                                            @if (request('status') == '0') {{ runTimeSelection(0, request('status')) }} @endif>
                                            InActive</option>
                                        <option value="1"
                                            @if (request('status') == '1') {{ runTimeSelection(1, request('status')) }} @endif>
                                            Active</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-3">
                                <label> &nbsp; </label>
                                <div class="dataTables_length">
                                    <button type="submit" class="btn btn-success mt-7" data-toggle="tooltip"
                                        title="Apply Filter">Filter</button>


                                    <a href="{{ url('/') }}/admin/stores/list" class="btn btn-default mt-7"
                                        data-toggle="tooltip" title="" data-original-title="Reset">Reset</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!--begin::Button-->

                <div class="col-sm-4 pt-5">
                    <a href="{{ url('/admin/faqcategories/list') }}" class="btn btn-success font-weight-bolder">
                        Faq Category
                    </a>
                    <a href="{{ url('/admin/stores/add') }}" class="btn btn-primary font-weight-bolder">
                        <i class="la la-plus"></i>Add Faq
                    </a>
                </div>
                <div class="col-sm-2 pt-5">
                    @include('admin.layouts.partials.filters.common-filter')
                </div>
            </div>
            <!--end::Button-->
        </div>

        <!--begin: Datatable-->
        <table class="table table-bordered data-table">
            <thead>
                <tr>
                    <th class="custom_sno">SNo.</th>
                    <th>Store ID</th>
                    <th>Name</th>
                    <th>Region</th>
                    <th>State</th>
                    <th>City</th>
                    <th>Address</th>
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
@endsection

@section('styles')
    <!-- PLUGINS STYLES-->
    <link href="{{ asset('admin/assets/vendors/DataTables/datatables.min.css') }}" rel="stylesheet" />
@endsection
@section('scripts')
    <!-- PAGE LEVEL PLUGINS-->
    <script src="{{ asset('admin/assets/vendors/DataTables/datatables.min.js') }}" type="text/javascript"></script>
    <script>
        var i=1;
        var table = $(".data-table").DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ request('url') }}",
            columns: [{
                    "render": function() {
                        return i++;
                    }
                },
                {
                    data: "store_id",
                    name: "store_id",
                },
                {
                    data: "name",
                    name: "name",
                },

                {
                    data: "status",
                    name: "status",
                },
                {
                    data: "action",
                    name: "action",
                    orderable: false,
                    searchable: false,
                },
            ],
            order: [
                [0, 'desc']
            ]
        });
    </script>
@endsection
