@extends('admin.layouts.admin-layout')
{{-- Content --}}
@section('content')
    <div class="table-outer">

        <div class="card-body">
            <div class="row mx-0 py-3">
                <div class="col-lg-6 col-sm-6">
                    <h6 class="page-title">Edit Doctors</h6>
                </div>
                <div class="col-lg-6 col-sm-6 text-sm-right mt-sm-0 mt-3 right-part">
                    <a href="{{ route('doctors.index') }}" class="btn btn-sm btn-primary box-shadow1 text-white text-small"><i
                            class="fa fa-fw fa-backward"></i>Go Back</a>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <form class="actionForm need-validation" action="{{ route('doctors.edit', $result->uuid) }}"
                            method="post" enctype="multipart/form-data" novalidate>
                            {{ csrf_field() }}

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="slug">Doctor Name</label>
                                            <input type="text" id="title" name="title"
                                                value="{{ old('title') ?? ($result->title ?? '') }}" class="form-control"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="slug">Slug</label>
                                            <input type="text" id="slug" name="slug"
                                                value="{{ old('slug') ?? ($result->slug ?? '') }}" class="form-control"
                                                required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="hospital_name">Hospital Name</label>
                                            <input type="text" id="hospital_name" class="form-control" autocomplete="off"
                                                name="hospital_name"
                                                value="{{ old('hospital_name') ?? ($result->hospital_name ?? '') }}"
                                                >
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="experience">Experience (Year*)</label>
                                            <input type="number" min="0" id="experience" placeholder="Eg:7"
                                                class="form-control no-arrows" autocomplete="off" name="experience"
                                                value="{{ old('experience') ?? ($result->experience ?? '') }}" >
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="amount">Fees (Indian Ruppes)</label>
                                            <input type="number" min="0" id="amount"
                                                class="form-control no-arrows" id="amount" class="form-control"
                                                autocomplete="off" name="amount"
                                                value="{{ old('amount') ?? ($result->amount ?? '') }}" required>
                                        </div>
                                    </div>


                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="website">Website</label>
                                            <input type="url" id="website" class="form-control" autocomplete="off"
                                                name="website" value="{{ old('website') ?? ($result->website ?? '') }}"
                                                >
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="qualification">Qualification</label>
                                            <input type="text" id="qualification" class="form-control" autocomplete="off"
                                                name="qualification"
                                                value="{{ old('qualification') ?? ($result->qualification ?? '') }}"
                                                >
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="language">Language</label>
                                            <input type="text" id="language" class="form-control" autocomplete="off"
                                                name="language" value="{{ old('language') ?? ($result->language ?? '') }}"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="phone">Phone</label>
                                            <input type="text" id="phone" pattern="\d{10}" maxlength="10"
                                                title="Enter exactly 10 digits" class="form-control" autocomplete="off"
                                                name="phone" value="{{ old('phone') ?? ($result->phone ?? '') }}"
                                                >
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input type="email" id="email" class="form-control" autocomplete="off"
                                                name="email" value="{{ old('email') ?? ($result->email ?? '') }}"
                                                >
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="address">Address</label>
                                            <input type="text" id="address" class="form-control" autocomplete="off"
                                                name="address" value="{{ old('address') ?? ($result->address ?? '') }}"
                                                >
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="city">City</label>
                                            <input type="text" id="city" class="form-control" autocomplete="off"
                                                name="city" value="{{ old('city') ?? ($result->city ?? '') }}"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="state">State</label>
                                            <input type="text" id="state" class="form-control" autocomplete="off"
                                                name="state" value="{{ old('state') ?? ($result->state ?? '') }}"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="pincode">Pincode</label>
                                            <input type="text" pattern="\d{6}" maxlength="6"
                                                title="Enter a valid 6-digit PIN code" id="pincode"
                                                class="form-control" autocomplete="off" name="pincode"
                                                value="{{ old('pincode') ?? ($result->pincode ?? '') }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="data">List In Sections (Home Page)</label>
                                            <select class="form-control" id="is_top" name="is_top">
                                                <option value="">-- Select One --</option>
                                                @foreach (getPostData('doctor-section')->get() as $data)
                                                    <option value="{{ $data->id }}"
                                                        {{ $result->is_top ?? old('is_top') == $data->id ? 'selected' : '' }}>
                                                        {{ $data->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="category">Speciality</label>
                                            <select class="form-control" id="category" name="category_id">
                                                <option value="">-- Select One --</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ $result->category_id == $category->id ? 'selected' : '' }}>
                                                        {{ $category->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="location">Location</label>
                                            <select class="form-control" id="location_id" name="location_id">
                                                <option value="">-- Select One --</option>
                                                @foreach ($locations as $location)
                                                    <option value="{{ $location->id }}"
                                                        {{ $result->location_id == $location->id ? 'selected' : '' }}>
                                                        {{ $location->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="map">Map</label>
                                            <textarea type="text" id="map" class="form-control" autocomplete="off" placeholder="Ex url"
                                                name="map">{{ old('map') ?? ($result->map ?? '') }}</textarea>
                                        </div>
                                    </div>

                                    {{-- <div class="col-lg-12 mb-4">
                                        <div class="card border-dark">
                                            <h5 class="card-header bg-dark text-light">Doctor Schedule<button type="button"
                                                    class="btn btn-sm float-right addNewFieldDoctorSchedule">
                                                    <i class="la la-fw la-plus"></i>Add Schedule </button>
                                            </h5>

                                            <div class="card-body">
                                                <div class="row addedFieldDoctorSchedule">
                                                    @if (old('from_date', []))
                                                        @foreach (old('from_date', []) as $key => $from_date)
                                                            <div class="col-md-12 other-info-data doctor-schedule">
                                                                <div class="form-group">
                                                                    <div class="row">
                                                                        <div class="col-md-5">
                                                                            <label for="from_date">Start Doctor</label>
                                                                            <input type="text"
                                                                                class="form-control timepicker from_date"
                                                                                value="{{ $from_date ?? '' }}"
                                                                                autocomplete="off" name="from_date[]"
                                                                                required="">
                                                                        </div>
                                                                        <div class="col-md-5">
                                                                            <label for="end_date">End Doctor</label>
                                                                            <input type="text"
                                                                                class="form-control timepicker end_date"
                                                                                autocomplete="off" name="end_date[]"
                                                                                value="{{ old('end_date')[$key] ?? '' }}"
                                                                                required="">
                                                                        </div>
                                                                        @if ($key > 0)
                                                                            <div class="col-md-2 mt-md-0 mt-2 text-right">
                                                                                <span class="input-group-btn">
                                                                                    <button
                                                                                        class="btn btn--danger btn-lg removeInfoBtn w-100"
                                                                                        type="button">
                                                                                        <i class="fa fa-times"></i>
                                                                                    </button>
                                                                                </span>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        @if (!empty($result->doctor_schedules))
                                                            @foreach (json_decode($result->doctor_schedules, true) as $key => $item)
                                                                <div class="col-md-12 other-info-data doctor-schedule">
                                                                    <div class="form-group">
                                                                        <div class="row">
                                                                            <div class="col-md-5">
                                                                                <label for="from_date">Start Doctor</label>
                                                                                <input type="text"
                                                                                    class="form-control timepicker from_date"
                                                                                    value="{{ $item['from_date'] ?? '' }}"
                                                                                    autocomplete="off" name="from_date[]"
                                                                                    required="">
                                                                            </div>
                                                                            <div class="col-md-5">
                                                                                <label for="end_date">End Doctor</label>
                                                                                <input type="text"
                                                                                    class="form-control timepicker end_date"
                                                                                    autocomplete="off"
                                                                                    value="{{ $item['end_date'] ?? '' }}"
                                                                                    name="end_date[]" required="">
                                                                            </div>
                                                                            @if ($key > 0)
                                                                                <div
                                                                                    class="col-md-2 mt-md-0 mt-2 text-right">
                                                                                    <span class="input-group-btn">
                                                                                        <button
                                                                                            class="btn btn--danger btn-lg removeInfoBtn w-100"
                                                                                            type="button">
                                                                                            <i class="fa fa-times"></i>
                                                                                        </button>
                                                                                    </span>
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    @endif

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>What Includes</label>
                                            <small class="ml-2 mt-2 text-facebook">Separate multiple by
                                                <code>,</code>(comma)
                                                or <code>enter</code> key</small>
                                            <!-- Multiple select-2 with tokenize -->
                                            <select class="select2-auto-tokenize form-control" name="included[]"
                                                multiple="multiple">

                                                @if (old('included', []))
                                                    @foreach (old('included', []) as $key => $included)
                                                        <option value="{{ $included }}" selected>{{ $included }}
                                                        </option>
                                                    @endforeach
                                                @else
                                                    @php
                                                        // Decode the 'included' field only if it's a string, otherwise use it directly
                                                        $included = is_string($result->included)
                                                            ? json_decode($result->included, true)
                                                            : $result->included;
                                                    @endphp
                                                    @if (!empty($included))
                                                        @foreach ($included as $key => $included)
                                                            <option value="{{ $included }}" selected>
                                                                {{ $included }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                @endif


                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>What Excludes</label>
                                            <small class="ml-2 mt-2 text-facebook">Separate multiple by
                                                <code>,</code>(comma)
                                                or <code>enter</code> key</small>
                                            <!-- Multiple select-2 with tokenize -->
                                            <select class="select2-auto-tokenize  form-control" name="excluded[]"
                                                multiple="multiple">
                                                @if (old('excluded', []))
                                                    @foreach (old('excluded', []) as $key => $excluded)
                                                        <option value="{{ $excluded }}" selected>{{ $excluded }}
                                                        </option>
                                                    @endforeach
                                                @else
                                                    @php
                                                        // Decode the 'excluded' field only if it's a string, otherwise use it directly
                                                        $excluded = is_string($result->excluded)
                                                            ? json_decode($result->excluded, true)
                                                            : $result->excluded;
                                                    @endphp
                                                    @if (!empty($excluded))
                                                        @foreach ($excluded as $key => $excluded)
                                                            <option value="{{ $excluded }}" selected>
                                                                {{ $excluded }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                @endif
                                            </select>
                                        </div>
                                    </div> --}}


                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="nicEditor0">Details</label>
                                            <textarea rows="10" id="summernote" data-plugin="summernote" name="details" class="form-control nicEdit"
                                                id="nicEditor0">{{ old('details') ?? ($result->details ?? '') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="card border-dark mb-4">
                                            <div class="card-header bg-dark text-light d-flex justify-content-between">
                                                <h5 class="text-white">Images</h5>
                                                <button type="button" class="btn btn-sm addBtn"><i
                                                        class="fa fa-fw fa-plus"></i>Add New </button>
                                            </div>
                                            <div class="card-body">
                                                <p><small class="text-facebook">Images will be resize
                                                        into 626x417px</small></p>
                                                <div class="row element">
                                                    @if (!@empty($result->images))
                                                        @foreach (json_decode($result->images, true) as $key => $image)
                                                            <div class="col-md-3 imageItem">
                                                                <div class="payment-method-item">
                                                                    <div class="payment-method-header d-flex flex-wrap">
                                                                        <div class="thumb" style="position: relative;">
                                                                            <div class="avatar-preview">
                                                                                <div class="profilePicPreview"
                                                                                    style="background-image: url({{ $image[$key + 1] ?? '' }})">
                                                                                </div>
                                                                            </div>
                                                                            <div class="avatar-edit">
                                                                                <input id="thumbnail{{ $key + 1 }}"
                                                                                    type="text" name="images[]"
                                                                                    value="{{ $image[$key + 1] ?? '' }}"
                                                                                    class="profilePicUpload">
                                                                                <label
                                                                                    data-input="thumbnail{{ $key + 1 }}"
                                                                                    class="bg-primary lfm"><i
                                                                                        class="fa fa-pencil-square-o"
                                                                                        aria-hidden="true"></i></label>
                                                                            </div>

                                                                            @if ($key > 0)
                                                                                <div class="avatar-remove">
                                                                                    <label class="bg-danger removeBtn">
                                                                                        <i class="fa fa-close"></i>
                                                                                    </label>
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="card border-dark">
                                            <h5 class="card-header bg-dark text-light">SEO Information
                                            </h5>
                                            <div class="card-body">

                                                <div class="form-group">
                                                    <label for="slug">Meta Title</label>
                                                    <input type="text" id="meta_title" name="meta_title"
                                                        value="{{ old('meta_title') ?? ($result->meta_title ?? '') }}"
                                                        class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label for="slug">Meta Description</label>
                                                    <input type="text" id="meta_description" name="meta_description"
                                                        value="{{ old('meta_description') ?? ($result->meta_description ?? '') }}"
                                                        class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label>Meta Keyword</label>
                                                    <small class="ml-2 mt-2 text-facebook">Separate multiple by
                                                        <code>,</code>(comma)
                                                        or <code>enter</code> key</small>
                                                    <!-- Multiple select-2 with tokenize -->
                                                    <select class="select2-auto-tokenize form-control"
                                                        name="meta_keyword[]" multiple="multiple">
                                                        @if (old('meta_keyword', []))
                                                            @foreach (old('meta_keyword', []) as $key => $meta_keyword)
                                                                <option value="{{ $meta_keyword }}" selected>
                                                                    {{ $meta_keyword }}
                                                                </option>
                                                            @endforeach
                                                        @else
                                                            @php
                                                                // Decode the 'meta_keyword' field only if it's a string, otherwise use it directly
                                                                $meta_keyword = is_string($result->meta_keyword)
                                                                    ? json_decode($result->meta_keyword, true)
                                                                    : $result->meta_keyword;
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

                                                <div class="form-group">
                                                    <label>Meta Tag</label>
                                                    <small class="ml-2 mt-2 text-facebook">Separate multiple by
                                                        <code>,</code>(comma)
                                                        or <code>enter</code> key</small>
                                                    <!-- Multiple select-2 with tokenize -->
                                                    <select class="select2-auto-tokenize form-control" name="meta_tag[]"
                                                        multiple="multiple">
                                                        @if (old('meta_tag', []))
                                                            @foreach (old('meta_tag', []) as $key => $meta_tag)
                                                                <option value="{{ $meta_tag }}" selected>
                                                                    {{ $meta_tag }}
                                                                </option>
                                                            @endforeach
                                                        @else
                                                            @php
                                                                // Decode the 'meta_tag' field only if it's a string, otherwise use it directly
                                                                $meta_tag = is_string($result->meta_tag)
                                                                    ? json_decode($result->meta_tag, true)
                                                                    : $result->meta_tag;
                                                            @endphp
                                                            @if ($meta_tag)
                                                                @foreach ($meta_tag as $key => $meta_tag)
                                                                    <option value="{{ $meta_tag }}" selected>
                                                                        {{ $meta_tag }}
                                                                    </option>
                                                                @endforeach
                                                            @endif
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer  text-center">
                                <button type="submit" class="btn btn-primary px-5 py-2">Update</button>
                            </div>
                        </form>
                    </div><!-- card end -->
                </div>
            </div>
        </div>
    </div>








@endsection

{{-- Styles Section --}}
@section('styles')
    <link href="{{ asset('admin/assets/vendors/select2/dist/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/vendors/datepicker/css/datepicker.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/assets/vendors/summernote/dist/summernote.css') }}" rel="stylesheet" />
@endsection

{{-- Scripts Section --}}
@section('scripts')
    <script src="{{ asset('admin/assets/vendors/datepicker/js/datepicker.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/datepicker/js/datepicker.en.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/select2/dist/js/select2.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/summernote/dist/summernote.min.js') }}" type="text/javascript"></script>

    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>


    <script>
        $('.lfm').filemanager('image');

        $(document).ready(function() {
            $('#summernote').summernote({
                height: 200, // set the height of the editor
                minHeight: 100, // set minimum height of editor
                maxHeight: 300, // set maximum height of editor
                focus: true, // set focus to editable area after initializing summernote
                placeholder: 'Start typing here...', // set placeholder text
                toolbar: [
                    ['style', ['style']],
                    // ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    // ['insert', ['link', 'picture', 'video']],
                    // ['view', ['fullscreen', 'codeview', 'help']]
                ],
                callbacks: {
                    onInit: function() {
                        console.log('Summernote is initialized');
                    },
                    onChange: function(contents, $editable) {
                        console.log('Content is changed:', contents);
                    },
                    onImageUpload: function(files) {
                        console.log('Image upload:', files);
                        // Handle image upload here
                    }
                }
            });
        });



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


            // Initialize Datepicker for a pair of inputs
            function initializeSingleDatepicker(fromDateInput, endDateInput) {
                fromDateInput.datepicker({
                    language: 'en',
                    dateFormat: 'yyyy-mm-dd',
                    onSelect: function(fd, d, picker) {
                        if (!d) return;

                        var nextDay = new Date(d);
                        nextDay.setDate(d.getDate() + 1);

                        if (endDateInput.length > 0) {
                            endDateInput.datepicker('option', 'minDate', nextDay);
                            endDateInput.datepicker('setDate', nextDay);
                        } else {
                            console.error("End date picker not found.");
                        }
                    }
                });

                endDateInput.datepicker({
                    language: 'en',
                    dateFormat: 'yyyy-mm-dd'
                });
            }

            // Initialize all Datepickers
            function initializeDatepicker() {
                $('.from_date').each(function() {
                    var endPicker = $(this).closest('.doctor-schedule').find('.end_date');
                    initializeSingleDatepicker($(this), endPicker);
                });
            }

            // Event Listeners
            $(document).ready(function() {
                // Initialize plugins on page load
                initializeSelect2();
                initializeDatepicker();

                // Add new image field
                var counter = '{{ $result->images ? count(json_decode($result->images, true)) : 0 }}';
                $('.addBtn').on('click', function() {
                    counter++;
                    $('.element').append(`
                <div class="col-md-3 imageItem">
                    <div class="payment-method-item">
                        <div class="payment-method-header d-flex flex-wrap">
                            <div class="thumb" style="position: relative;">
                                <div class="avatar-preview">
                                    <div class="profilePicPreview" style="background-image: url('https://script.viserlab.com/travellab/assets/images/default.png')"></div>
                                </div>
                                <div class="avatar-edit">
                                    <input id="thumbnail${counter}" type="text" name="images[]" class="profilePicUpload">
                                    <label data-input="thumbnail${counter}" class="bg-primary lfm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></label>
                                </div>
                                <div class="avatar-remove">
                                    <label class="bg-danger removeBtn">
                                        <i class="fa fa-close"></i>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `);
                    $('.lfm').filemanager('image');
                });

                // Remove image field
                $(document).on('click', '.removeBtn', function() {
                    $(this).parents('.imageItem').remove();
                });

                // File upload preview
                $(document).on('change', '.profilePicUpload', function() {
                    proPicURL(this);
                });


                // Add new field doctor schedule

                $('.addNewFieldDoctorSchedule').on('click', function() {

                    var html = `
                <div class="col-md-12 other-info-data doctor-schedule">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-5">
                                <label for="from_date">Start Doctor</label>
                                <input type="text" class="form-control timepicker from_date" value="From" autocomplete="off" name="from_date[]" required="">
                            </div>
                            <div class="col-md-5">
                                <label for="end_date">End Doctor</label>
                                <input type="text" class="form-control timepicker end_date" value="To" autocomplete="off" name="end_date[]" required="">
                            </div>
                            <div class="col-md-2 mt-md-0 mt-2 text-right">
                                <span class="input-group-btn">
                                    <button class="btn btn--danger btn-lg removeInfoBtn w-100" type="button">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>`;
                    var $newElement = $(html).appendTo('.addedFieldDoctorSchedule');
                    initializeSingleDatepicker($newElement.find('.from_date'), $newElement.find(
                        '.end_date'));
                });

                // Remove other-info-data fields
                $(document).on('click', '.removeInfoBtn', function() {
                    $(this).closest('.other-info-data').remove();
                });
            });


        })(jQuery);
    </script>
    <script>
        function generateSlug(str) {
            return str
                .toLowerCase() // Convert to lowercase
                .trim() // Remove spaces from start and end
                .replace(/[^\w\s-]/g, '') // Remove all non-word characters (except spaces and hyphens)
                .replace(/\s+/g, '-') // Replace spaces with hyphens
                .replace(/-+/g, '-'); // Ensure only single hyphen between words
        }

        document.addEventListener('DOMContentLoaded', function() {
            const titleInput = document.getElementById('title');
            const slugInput = document.getElementById('slug');

            titleInput.addEventListener('keyup', function() {
                const slug = generateSlug(titleInput.value);
                slugInput.value = slug;
            });
        });
    </script>
@endsection
