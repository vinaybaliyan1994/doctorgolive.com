@extends('admin.layouts.admin-layout')
@section('title', 'Booking Details')
@section('styles')
    @parent

@endsection

@section('content')
    @parent
    <!-- body code  -->
    <div class="container-fluid">
        <!-- Content Row -->
        <div class="my-4 card">
            <!--end create post  -->
            <!-- DataTales  -->
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Doctor Enquiry</h6>
            </div>
            {{-- <button type="bu tton" class="btn btn-sm btn-danger text-light delete"
            id="{{ $enq->id }}"><i class="fa fa-trash"></i>
        </button> --}}
            <div class="card-body">
                <!--begin: Datatable-->
                <table class="table table-bordered data-table">
                    <thead>
                        <tr>
                            <th class="custom_sno">SNo.</th>
                            <th>Patient Name</th>
                            <th>Doctor Name</th>
                            <th>E-mail</th>
                            <th>Phone</th>
                            <th>Page-From</i></th>
                            <th>Date</th>
                            <th class="custom_action">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <!--end: Datatable-->
            </div>
        </div>
    </div>
    <!--end body code  -->
@endsection
<!--start FOOTER  -->
{{-- FOOTER --}}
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
                    url: "{{ route('DoctorEnquiryIndex') }}",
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
                        data: "name",
                        render: highlightSearchTerm,
                    },
                    {
                        data: "doctor_id",
                        render: highlightSearchTerm,
                    },
                    {
                        data: "email",
                        render: highlightSearchTerm,
                    },
                    {
                        data: "phone",
                        orderable: false
                    },

                    {
                        data: "page_url",
                        orderable: false
                    },
                    {
                        data: "created_at",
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

    <!--================ End Footer Area =================-->


@endsection
