@extends('admin.layouts.admin-layout')
{{-- Content --}}
@section('content')
    <div class="table-outer mt-2">
        <div class="table-header">
            <div class="row mx-0 py-3">
                <div class="col-lg-6 col-sm-6">
                    <h6 class="page-title">{{ $page_title ?? '' }}</h6>
                </div>
                <div class="col-lg-6 col-sm-6 text-sm-right mt-sm-0 mt-3 right-part">
                    <a href="{{ route('module.index', ['module' => $module]) }}"
                        class="btn btn-sm btn-primary box-shadow1 text-white text-small"><i
                            class="fa fa-fw fa-backward"></i>Go Back</a>
                </div>
            </div>
        </div>
        <div class="table-body">
            <form class="actionForm need-validation"
                action="{{ route('module.edit', ['module' => $module, 'uuid' => $post->uuid]) }} " method="post"
                enctype="multipart/form-data" novalidate>
                {{ csrf_field() }}

                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-8">
                            <div class="form-group">
                                <label for="slug">Title</label>
                                <input type="text" id="title" name="title"
                                    value="{{ old('title') ?? ($post->title ?? '') }}" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="slug">Slug</label>
                                <input type="text" id="slug" name="slug"
                                    value="{{ old('slug') ?? ($post->slug ?? '') }}" class="form-control" required>
                            </div>
                            <h5>SEO Information</h5>
                            <div class="form-group">
                                <label for="slug">Meta Title</label>
                                <input type="text" id="meta_title" name="meta_title"
                                    value="{{ old('meta_title') ?? ($post->meta_title ?? '') }}" class="form-control"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="slug">Meta Description</label>
                                <input type="text" id="meta_description" name="meta_description"
                                    value="{{ old('meta_description') ?? ($post->meta_description ?? '') }}"
                                    class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Meta Keyword</label>
                                <small class="ml-2 mt-2 text-facebook">Separate multiple by
                                    <code>,</code>(comma)
                                    or <code>enter</code> key</small>
                                <!-- Multiple select-2 with tokenize -->
                                <select class="select2-auto-tokenize form-control" name="meta_keyword[]" multiple="multiple"
                                    required>

                                    @if (old('meta_keyword', []))
                                        @foreach (old('meta_keyword', []) as $key => $meta_keyword)
                                            <option value="{{ $meta_keyword }}" selected>{{ $meta_keyword }}
                                            </option>
                                        @endforeach
                                    @else
                                        @php
                                            // Decode the 'meta_keyword' field only if it's a string, otherwise use it directly
                                            $meta_keyword = is_string($post->meta_keyword)
                                                ? json_decode($post->meta_keyword, true)
                                                : $post->meta_keyword;
                                        @endphp
                                        @if ($meta_keyword)
                                            @foreach ($meta_keyword as $key => $meta_keyword)
                                                <option value="{{ $meta_keyword }}" selected>
                                                    {{ $meta_keyword }}
                                                </option>
                                            @endforeach
                                        @endif
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="card border-dark mb-4">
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
                                                            <input id="thumbnail1" type="text" name="thumbnail"
                                                                value="{{ $post->thumbnail }}" class="profilePicUpload">
                                                            <label data-input="thumbnail1" class="bg-primary lfm"><i
                                                                    class="fa fa-pencil-square-o"
                                                                    aria-hidden="true"></i></label>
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
                </div>
                @include('admin.pages.component._is-button', [
                    'home' => old('home'),
                    'header' => old('header'),
                    'footer' => old('footer'),
                    'status' => old('status'),
                ])
                <div class="card-footer  text-center">
                    <button type="submit" class="btn btn-primary px-5 py-2">Create</button>
                </div>
            </form>

        </div>
    </div>
@endsection

{{-- Styles Section --}}
@section('styles')
    <link href="{{ asset('admin/assets/vendors/select2/dist/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('scripts')
    <script src="{{ asset('admin/assets/vendors/select2/dist/js/select2.min.js') }}"></script>
    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>


    <script>
        $('.lfm').filemanager('image');
        (function($) {
            "use strict";
            // Initialize Select2
            function initializeSelect2() {
                $(".select2-auto-tokenize").select2({
                    tags: true,
                    tokenSeparators: [',']
                });
            }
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

            // Event Listeners
            $(document).ready(function() {
                // File upload preview
                $(document).on('change', '.profilePicUpload', function() {
                    proPicURL(this);
                });
                initializeSelect2();

                $('#title').on('keyup', function() {
                    let title = $(this).val();
                    let slug = title
                        .toLowerCase() // Convert to lowercase
                        .replace(/ /g, '-') // Replace spaces with dashes
                        .replace(/[^\w-]+/g, ''); // Remove all non-word characters
                    $('#slug').val(slug); // Set the slug field
                });
            });
        })(jQuery);
    </script>
@endsection
