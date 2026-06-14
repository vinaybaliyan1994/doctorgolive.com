@extends('admin.layouts.admin-layout')
@section('title', 'Blog - Post')
@section('styles')
    <!--plugins-->
    <link href="{{ asset('admin/assets/vendors/DataTables/datatables.min.css') }}" rel="stylesheet" />
@endsection
@section('content')
    <!-- body code  -->
    <div class="table-outer product-ourt pt-2">
        <div class="table-header">
            <!-- error alert  -->
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ $error }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <p aria-hidden="true">&times;</p>
                        </button>
                    </div>
                @endforeach
            @endif

            <!-- success alert  -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <p aria-hidden="true">&times;</p>
                    </button>
                </div>
            @endif

            <form action="{{ route('module.add', ['module' => $module]) }}" method="post" class="needs-validation" novalidate>
                @csrf
                <div class="text-left">
                    <div class="row">
                        <div class="col-sm-5">
                            <!-- seo -->
                            <div class="btn-group btn-sm btn-group" role="group" aria-label="First group">
                                <p class="btn">SEO URL Rank</p>
                                <p id="url-miter" class="btn text-light">0</p>
                                <p class="btn bg-green"> / 62</p>
                                <p id="seo_average" class="btn text-light">No</p>
                            </div>
                        </div>
                        <div class="col-sm-7">
                            <h4 class="mt-2">Create Post</h4>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-10">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="forms-inputs w-100">
                                    <span>Post Title*</span>
                                    <input type="text" name="title" id="title" class="form-control"
                                        value="{{ old('title') }}" autocomplete="off" required>
                                    <div class="invalid-feedback">
                                        Enter post Name
                                    </div>
                                    <div class="text-danger">
                                        {{ $errors->first('title') }}
                                    </div>
                                </div>
                                <div class="forms-inputs-select mt-2">
                                    <span for="basic-url">Your Auto Generated URL</span>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <i class="input-group-text m-hide border-0 pr-1"
                                                id="basic-addon3">{{ url('') }}</i>
                                        </div>
                                        <input type="text" name="slug" id="slug"
                                            class="form-control border-0 pl-1" value="{{ old('slug') }}"
                                            autocomplete="off" placeholder="Auto Generate Post url*"
                                            aria-describedby="basic-addon3" required readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-2">
                        <div class="mb-3"> <button v-on:click.stop.prevent="submit"
                                class="btn btn-dark w-100 mt-3">Create</button>
                        </div>
                    </div>
                </div>
            </form>

            <!--end create post  -->
            <!-- DataTales  -->
            <div class="btn-group btn-group-sm m-2">
                <a class="btn btn-dark" href="{{ route('module.index', ['module' => 'blogs']) }}">All Posts({{ $allpost ?? 0 }})</a>
                <a class="btn btn-success" href="{{ route('module.index', ['module' => 'blogs']) }}"> Publish({{ $publish ?? 0 }}) </a>
                <a class="btn btn-danger" href=""
                    class="text-dark">Draft({{ $draft ?? 0 }})</a>
            </div>
        </div>
        @include('admin.pages.component._table')
    </div>
    <!--  post-->
@endsection
<!--start FOOTER  -->
{{-- FOOTER --}}
@section('scripts')

    <script>
        $(document).ready(function() {
            // nav togggled
            $('.accordion').addClass('toggled');

            $('#url-miter, #seo_average').css("background-color", "#aa0505");
            // create slug
            $('#title').keyup(function() {
                var text = $(this).val();
                text = text.replace(/[`~!@#$%^&*()_\-+=\[\]{};:'"\\|\/,.<>?\s]/g, ' ')
                    .toLowerCase() //replace all special characters | symbols with a space
                    .replace(/^\s+|\s+$/gm, '') // trim spaces at start and end of string
                    .replace(/\s+/g, '-'); // replace space with dash/hyphen
                $('#slug').val(text);
                // seo



                var length = text.length;
                $('#url-miter').text(length);
                if (length < 15) {
                    $('#url-miter, #seo_average').css("background-color", "#aa0505");
                    $('#seo_average').text("bad");
                } else if (length <= 30) {
                    $('#url-miter, #seo_average').css("background-color", "#ff7900");
                    $('#seo_average').text("Good");
                } else if (length <= 45) {
                    $('#url-miter, #seo_average').css("background-color", "#020285");
                    $('#seo_average').text("Very Good");
                } else if (length <= 62) {
                    $('#url-miter, #seo_average').css("background-color", "green");
                    $('#seo_average').text("Excelent");
                } else if (length <= 63) {
                    $('#url-miter, #seo_average').css("background-color", "#aa0505");
                    $('#seo_average').text("Bad Url");
                }


            });
        });
    </script>
@endsection
