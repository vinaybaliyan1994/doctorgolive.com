@extends('admin.layouts.admin-layout')
@section('title', 'Slider')
@section('header')
    @parent
    <!-- custom link  -->
    <link rel="stylesheet" href="{{ asset('frontend/switch/css/bootstrap-switch-button.min.css') }}">
@endsection
@section('content')
    @parent
    <!-- body code  -->
    <div class="container-fluid">
        <div class="p-2">
            <div class="text-center  mb-4 float-right">
                <h4>UPLOAD Slider</h4>
                <span>Batter Look Image Size = 1880*1057px</span>
            </div>
            <div class="row">
                <!-- add slider  -->
                <form id="uploadIMG" action="javascript:void(0)" enctype="multipart/form-data" method="POST">
                    @csrf
                    <span class="mb-4">Thumbnail</span>
                    <div class="input-group">
                        <span class="input-group-btn">
                            <a id="thumbTR" data-input="img" data-preview="preview" class="btn btn-primary">
                                <i class="fa fa-picture-o"></i> Choose
                            </a>
                        </span>
                        <input id="img" name="img" class="form-control" type="text">
                    </div>
                    <div id="preview">

                    </div>
                </form>
            </div>
            <span id="imgView"></span>

            <!--end UPLOAD IMAGE  -->
            <!-- DataTales  -->
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Slider</h6>
            </div>
            <!-- get slider  -->
            <div class="w-100 card p-5 pt-2" id="slider"></div>
        </div>

    </div>
    <!--end body code  -->
@endsection
<!--start FOOTER  -->
{{-- FOOTER --}}
@section('script')
    @parent
    <!--================ End Footer Area =================-->
    <script src="{{url('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>
    <script>
        $('#lfm').filemanager('image');
        $('#thumbTR').filemanager('image');
    </script>
    <script>
        $(document).ready(function() {
            // load slider by id ajax
            // ajax get normal data
            $('#slider').load("{{ route('slider.create') }}");
            // img post
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('#uploadIMG').submit(function(e) {
                e.preventDefault();

                var formData = new FormData(this);
                // waiting alt
                $("#imgView").html('<i class="fas fa-spinner fa-spin"></i>Please Wait..');
                $.ajax({
                    type: 'POST',
                    url: "{{ route('slider.store') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        this.reset();
                        $("#imgView").html('<span class="text-success alt">' + data +
                        '</span>');
                        // call load slider
                        $('#slider').load("{{ route('slider.create') }}");
                    },
                    error: function(data) {
                        console.log(data);
                    }
                });
            });
            $("#img").on("change", function() {
                $("#uploadIMG").submit();
            });



        });
    </script>

@endsection
