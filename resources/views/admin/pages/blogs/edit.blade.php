@extends('admin.layouts.admin-layout')
@section('title', 'Edit - Post')
@section('styles')
    @parent
    <!-- custom link  -->
    <script src="https://unpkg.com/react@16.8.6/umd/react.production.min.js"></script>
    <script src="https://unpkg.com/react-dom@16.8.6/umd/react-dom.production.min.js"></script>
    <link rel="stylesheet" href="{{ asset('vendor/laraberg/css/laraberg.css') }}">

    <script src="{{ asset('vendor/laraberg/js/laraberg.js') }}"></script>
    <style>
        .wp-block {
            max-width: 100% !important;
        }

        .sidenav {
            height: 100%;
            width: 350px;
            background-color: #ffffff;
            z-index: 999;
            position: fixed;
            top: 58px;
            padding: 10px;
            right: -350px;
            overflow-x: hidden;
            transition: 0.5s;
            padding-top: 60px;
        }


        .sidenav .closebtn {
            position: absolute;
            top: 0;
            width: 45px;
            height: 45px;
            padding: 12px;
            line-height: 20px;
            border-radius: 40px;
            text-align: center;
            background-color: #8aff75;
            right: 25px;
            font-size: 36px;
            z-index: 9;
            cursor: pointer;
        }

        #main {
            transition: margin-right .5s;
        }

        .laraberg__editor {
            z-index: 9;
        }
    </style>
@endsection
@section('content')
    @parent
    <div class="p-2">
        <form class="actionAjaxForm" action="{{ route('module.edit', ['module' => $module, 'uuid' => $post->uuid]) }} "
            enctype="multipart/form-data" method="POST">
            @csrf
            <!-- body code  -->
            {{-- message --}}
            <div id="main">
                <div class="row">
                    <div class="col-sm-9 ">
                        <div class="row">
                            <!--    title-->
                            <div class="forms-inputs col-sm-6"> <span>Title*</span>
                                <input type="text"
                                    data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                                    name="title" id="title" data-column="title" class="form-control update"
                                    value="{{ $post->title }}" autocomplete="off" required>
                                <div class="invalid-feedback">
                                    Enter Title
                                </div>
                                <p class="text-danger ">{{ $errors->first('title') }}
                                <p>
                            </div>
                            <!--    slug-->
                            <div class="forms-inputs col-sm-6"> <span>SLUG*</span>
                                <input type="text"
                                    data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                                    name="slug" id="slug" data-column="slug" class="form-control update"
                                    value="{{ $post->slug }}" autocomplete="off" required>
                                <div class="invalid-feedback">
                                    Enter slug
                                </div>
                                <p class="text-danger">{{ $errors->first('slug') }}
                                <p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-3 pt-4">
                        <div class="d-flex justify-content-center">
                            <div class="btn-group" role="group" aria-label="submit page">

                                <select name="status" id="status"
                                    data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                                    data-column="status" class="btn btn-primary btn-sm clickUpdate">
                                    {{-- <option value="">Select Status</option> --}}
                                    <option value="0" @if ($post->status == 0) selected @endif>Draft</option>
                                    <option value="1" @if ($post->status == 1) selected @endif>Publish
                                    </option>
                                </select>
                                <button type="submit" value="publish"
                                    class="btn btn-success btn-sm clickUpdate">publish</button>
                                <a href="#" class="btn btn-primary btn-sm" onclick="openNav()">&#9776; OPEN SEO</a>
                            </div>
                        </div>
                    </div>
                </div>
                <textarea id="content" name="details" class="form-control">{{ $post->details }}</textarea>
            </div>
            <div id="mySidenav" class="sidenav shadow">
                <span class="closebtn" onclick="closeNav()">&times;</span>
                <div class="">
                    <!-- SEO  Title     -->
                    <div class="mt-3">
                        <div class="forms-inputs">
                            <span class="mb-4">SEO Title</span>
                        </div>
                        <textarea data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}" name="meta_title"
                            data-column="meta_title" class="form-control update pt-3" rows="3" placeholder="Title..">{{ $post->meta_title ?? '' }}</textarea>
                    </div>
                    <!-- keywords     -->
                    <div class="mt-4">
                        <div class="forms-inputs">
                            <span class="mb-4">SEO keywords</span>
                        </div>
                        @php
                            $keywords = json_decode($post->meta_keyword ?? '[]', true);
                        @endphp
                        <select class="select2-auto-tokenize form-control update pt-3 keyword" name="meta_keyword[]"
                            data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                            data-column="meta_keyword" multiple="multiple" required>
                            @if (!empty($keywords))
                                @foreach ($keywords as $keyword)
                                    <option value="{{ $keyword }}" selected>{{ $keyword }}</option>
                                @endforeach
                            @endif
                        </select>

                        <span class="keyword-outer"><span id="keyword-miter">0</span> /
                            17</span>
                    </div>
                    <!-- Description     -->
                    <div class="mt-4">
                        <div class="forms-inputs">
                            <span class="mb-4">SEO Description</span>
                        </div>
                        <textarea data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                            name="meta_description" data-column="meta_description" class="form-control update pt-3 description" rows="5">{{ $post->meta_description ?? '' }}</textarea>
                        <span class="description-outer"><span id="description-miter"></span> / 155</span>
                    </div>

                    <!-- Category -->

                    <div class="form-group">
                        <label>SEO Category</label>
                        <small class="ml-2 mt-2 text-facebook">Separate multiple by
                            <code>,</code>(comma)
                            or <code>enter</code> key</small>
                        <!-- Multiple select-2 with tokenize -->
                        @php
                            $blogCategory = App\Models\Post::where([
                                'post_type' => 'blog-category',
                                'status' => '1',
                            ])->get();
                        @endphp
                        <select class="select2-auto-tokenize2 form-control update" name="category_ids[]"
                            data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                            data-column="category_ids" multiple="multiple" required>
                            @if (!empty($blogCategory))
                                @foreach ($blogCategory as $key => $category)
                                    <option value="{{ $category->id }}"
                                        @if (!empty($post->category_ids)) @foreach (explode(',', $post->category_ids) as $post_category)
                                            {{ $post_category == $category->id ? 'selected' : '' }}
                                        @endforeach @endif>
                                        {{ $category->title }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <!-- Tags -->

                    <div class="form-group">
                        <label>SEO Tags</label>
                        <small class="ml-2 mt-2 text-facebook">Separate multiple by
                            <code>,</code>(comma)
                            or <code>enter</code> key</small>
                        <!-- Multiple select-2 with tokenize -->
                        @php
                            $blogTags = App\Models\Post::where([
                                'post_type' => 'blog-tag',
                                'status' => '1',
                            ])->get();
                        @endphp
                        <select class="select2-auto-tokenize2 form-control update" name="tag_ids[]"
                            data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                            data-column="tag_ids" multiple="multiple" required>
                            @if (!empty($blogTags))
                                @foreach ($blogTags as $key => $tag)
                                    <option value="{{ $tag->id }}"
                                        @if (!empty($post->tag_ids)) @foreach (explode(',', $post->tag_ids) as $post_tag)
                                            {{ $post_tag == $tag->id ? 'selected' : '' }}
                                        @endforeach @endif>
                                        {{ $tag->title }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <!-- Thumbnail     -->
                    <div class="card border-dark mb-4 mt-3">
                        <div class="card-header bg-dark text-light d-flex justify-content-between">
                            <h5 class="text-white">Thumbnail</h5>
                        </div>
                        <div class="card-body">
                            <p><small class="text-facebook">Images will be resize into 626x417px</small>
                            </p>
                            <div class="row element">
                                <div class="col-md-3 imageItem">
                                    <div class="payment-method-item">
                                        <div class="payment-method-header d-flex flex-wrap">
                                            <div class="thumb" style="position: relative;">
                                                <div class="avatar-preview">
                                                    <div class="profilePicPreview"
                                                        style="background-image: url({{ $post->thumbnail }})">
                                                    </div>
                                                </div>
                                                <div class="avatar-edit">
                                                    <input type="hidden" id="uuid" name="uuid"
                                                        value="{{ $post->uuid }}">
                                                    <input id="thumbnail1" type="text" name="thumbnail"
                                                        data-url="{{ route('module.ajaxUpdate', ['module' => $module, 'uuid' => $post->uuid]) }}"
                                                        data-column="thumbnail" value="{{ $post->thumbnail }}"
                                                        class="profilePicUpload update">
                                                    <label data-input="thumbnail1" class="bg-primary lfm"><i
                                                            class="fa fa-pencil-square-o" aria-hidden="true"></i></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </form>
    </div>

    <!--end body code  -->
@endsection
@section('styles')
    <link href="{{ asset('admin/assets/vendors/select2/dist/css/select2.min.css') }}" rel="stylesheet">
@endsection
@section('scripts')
    <script src="{{ asset('admin/assets/vendors/select2/dist/js/select2.min.js') }}"></script>
    <script src="{{ url('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
    <script>
        // toggled

        function openNav() {
            document.getElementById("mySidenav").style.right = "0px";
            //document.getElementById("main").style.marginRight = "250px";
            // document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
        }

        function closeNav() {
            document.getElementById("mySidenav").style.right = "-350px";
            //document.getElementById("main").style.marginRight = "0";
            //document.body.style.backgroundColor = "white";
        }
    </script>
    <script>
        // multi select
        $(document).ready(function() {
            $(".select2-auto-tokenize2").select2({
                tags: false,
                tokenSeparators: [',']
            });
            $(".select2-auto-tokenize").select2({
                tags: true,
                tokenSeparators: [',']
            });
        });


        $('.sidebar-mini').addClass('sidebar-collapse');

        Laraberg.init('content', {
            height: '600px',
            sidebar: false,
            setting: false,
            laravelFilemanager: true,
            laravelFilemanager: true
        });

        // end custom block add

        // laravel filemanager
        $('.lfm').filemanager('image');
        $('#thumbTR').filemanager('image', {
            prefix: "{{ env('PREFIX_FILEMANAGER') }}"
        });

        $('#lfm').filemanager('image', {
            prefix: "{{ env('PREFIX_FILEMANAGER') }}"
        });

        // File Upload Preview Functionality
        function proPicURL(input) {
            var imageUrl = $(input).val(); // Get the image URL from the input field
            if (imageUrl) {
                var preview = $(input).parents('.thumb').find('.profilePicPreview');
                $(preview).css('background-image', 'url(' + imageUrl + ')');
                $(preview).addClass('has-image');
                $(preview).hide();
                $(preview).fadeIn(65);
            } else {
                alert('Please enter a valid image URL.');
            }
        }

        $(document).on('change', '.profilePicUpload', function() {
            proPicURL(this);
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function(e) {


            // Initialize keyword SEO param on page load
            const keyTarget = '.keyword';

            $(keyTarget).select2({
                tags: true,
                tokenSeparators: [',']
            });

            updateKeywordMeter();

            $(keyTarget).on('change', function() {
                updateKeywordMeter();
            });

            function updateKeywordMeter() {
                const keyLength = $(keyTarget).val()?.length || 0;
                $('#keyword-miter').text(keyLength);

                const select2Selection = $(keyTarget).next('.select2-container').find('.select2-selection');

                let borderImage = "";

                if (keyLength < 2) {
                    borderImage =
                         "linear-gradient(to right, #da9f9f 25%, #cceaea 25%, #cceaea 50%,#cceaea 50%, #cceaea 75%, #cceaea 75%) 5"
                } else if (keyLength <= 6) {
                    borderImage =
                         "linear-gradient(to right, #f6c23e 25%, #f6c23e 25%, #cceaea 50%,#cceaea 50%, #cceaea 75%, #cceaea 75%) 5"
                } else if (keyLength <= 10) {
                    borderImage =
                         " linear-gradient(to right, #f6c23e 25%, #f6c23e 25%, #1cc88a 50%,#1cc88a 50%, #cceaea 75%, #cceaea 75%) 5"
                } else if (keyLength <= 14) {
                    borderImage =
                        "linear-gradient(to right, #11a616 25%, #11a616 25%, #4effb5 50%,#3ef69a 50%, #65f1b0 75%, #62efad 75%) 5"
                } else if (keyLength <= 17) {
                    borderImage =
                         "linear-gradient(to right, #11a616 25%, #11a616 25%, #11a616 50%,#11a616 50%, #19ad24 75%, #11a616 75%) 5"
                } else {
                    borderImage =
                       "linear-gradient(to right, rgb(255 0 0) 25%, rgb(255 0 0) 25%, rgb(255 33 0) 50%, rgb(255 9 0) 50%, rgb(255 0 0) 75%, rgb(255 1 0) 75%) 5 / 1 / 0 stretch"
                }

                select2Selection.css({
                    'border-width': '2px',
                    'border-style': 'solid',
                    'border-image': borderImage,
                    'border-image-slice': 1
                });
            }

            //description seo param
            var descTarget = '.description';
            var descLength = $(".description").val().length;
            getDescParm(descLength, descTarget);
            $('.description').keyup(function() {
                var descLength = $(this).val().length;
                getDescParm(descLength, descTarget);
            });


            //description param seo
            function getDescParm(descLength, descTarget) {
                $('#description-miter').text(descLength);
                if (descLength < 32) {
                    $(descTarget).css("border-image",
                        "linear-gradient(to right, #da9f9f 25%, #cceaea 25%, #cceaea 50%,#cceaea 50%, #cceaea 75%, #cceaea 75%) 5"
                    );
                } else if (descLength <= 64) {
                    $(descTarget).css("border-image",
                        "linear-gradient(to right, #f6c23e 25%, #f6c23e 25%, #cceaea 50%,#cceaea 50%, #cceaea 75%, #cceaea 75%) 5"
                    );
                } else if (descLength <= 96) {
                    $(descTarget).css("border-image",
                        " linear-gradient(to right, #f6c23e 25%, #f6c23e 25%, #1cc88a 50%,#1cc88a 50%, #cceaea 75%, #cceaea 75%) 5"
                    );
                } else if (descLength <= 128) {
                    $(descTarget).css("border-image",
                        "linear-gradient(to right, #11a616 25%, #11a616 25%, #4effb5 50%,#3ef69a 50%, #65f1b0 75%, #62efad 75%) 5"
                    );
                } else if (descLength <= 155) {
                    $(descTarget).css("border-image",
                        "linear-gradient(to right, #11a616 25%, #11a616 25%, #11a616 50%,#11a616 50%, #19ad24 75%, #11a616 75%) 5"
                    );
                } else if (descLength <= 160) {
                    $(descTarget).css("border-image",
                        "linear-gradient(to right, rgb(255 0 0) 25%, rgb(255 0 0) 25%, rgb(255 33 0) 50%, rgb(255 9 0) 50%, rgb(255 0 0) 75%, rgb(255 1 0) 75%) 5 / 1 / 0 stretch"
                    );
                }
            }
            // thumbnail post
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            

        });
    </script>

@endsection
