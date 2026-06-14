{{-- Extends layout --}}
@extends('frontend.layouts.default')
@section('title', 'Home')
@section('seo-header')
    <title>Amazing Bali Doctor - Explore Beautiful Destinations</title>
    <meta name="description"content="desc">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://example.com/doctors/amazing-bali">
    <meta property="og:title" content="Amazing Bali Doctor - 5 Days of Adventure">
    <meta property="og:description"
        content="Explore Bali's stunning beaches and rich culture with our all-inclusive package.">
    <meta property="og:image" content="https://example.com/images/doctor-bali.jpg')}}">
    <meta property="og:url" content="https://example.com/doctors/amazing-bali">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Amazing Bali Doctor - 5 Days of Adventure">
    <meta name="twitter:description" content="Book now and experience Bali's beauty. Exclusive deals available!">
    <meta name="twitter:image" content="https://example.com/images/doctor-bali.jpg')}}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="https://example.com/sitemap.xml">


    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/style.css') }}">
    <link href="{{ asset('frontend/assets/css/select2.min.css') }}" rel="stylesheet" />
@endsection
{{-- Content --}}
@section('content')
    @php
        $selectedLocations = request()->get('locations', '');
        $selectedCategories = request()->get('categories', '');
        $selectedDurations = request()->get('durations', '');
    @endphp

    <main id="main-content">
        <div class="search-sec">
            <div class="search-outer">
                <div class="container">
                    @include('frontend.component.__search-doctor')
                </div>
            </div>
        </div>

        <div class="talk-expert" data-aos="fade-left">
            <a href="#"><img src="{{ asset('frontend/assets/images/talk-expert.png') }}" class="img-fluid"
                    alt="images/talk-expert.png"></a>
        </div>
        <section class="listing-sec">
            <div class="container">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card" data-aos="fade-in" data-aos-duration="1000">
                            <article class="card-group-item">
                                <div class="card-header">
                                    <h6 class="title">Locations </h6>
                                </div>
                                <div class="filter-content">
                                    <div class="card-body">
                                        @foreach ($locations as $key => $list)
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input changeSubmit"
                                                    value="{{ $list->id ?? '' }}" id="loc{{ $key }}"
                                                    @if (in_array($list->id, explode(',', $selectedLocations))) checked @endif>
                                                <label class="custom-control-label"
                                                    for="loc{{ $key }}">{{ $list->title ?? '' }}</label>
                                            </div> <!-- form-check.// -->
                                        @endforeach
                                        {{-- <div class="custom-control">
                                            <a href="#">
                                                See More
                                            </a>
                                        </div> --}}
                                    </div> <!-- card-body.// -->
                                </div>
                            </article> <!-- card-group-item.// -->

                        </div> <!-- card.// -->
                        <div class="card mt-3" data-aos="fade-in" data-aos-duration="1000">
                            <article class="card-group-item">
                                <div class="card-header">
                                    <h6 class="title">Speciality </h6>
                                </div>
                                <div class="filter-content">
                                    <div class="card-body">
                                        @foreach ($categories as $key => $list)
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" name="categories[]"
                                                    class="custom-control-input changeSubmit"
                                                    value="{{ $list->id ?? '' }}" id="cat{{ $key }}"
                                                    @if (in_array($list->id, explode(',', $selectedCategories))) checked @endif>
                                                <label class="custom-control-label"
                                                    for="cat{{ $key }}">{{ $list->title ?? '' }}</label>
                                            </div> <!-- form-check.// -->
                                        @endforeach
                                        {{-- <div class="custom-control">
                                            <a href="#">
                                                See More
                                            </a>
                                        </div> --}}
                                    </div> <!-- card-body.// -->
                                </div>
                            </article> <!-- card-group-item.// -->

                        </div> <!-- card.// -->


                        {{-- <div class="card mt-3" data-aos="fade-in" data-aos-duration="1000">
                            <article class="card-group-item">
                                <div class="card-header">
                                    <h6 class="title">Consultation Fee </h6>
                                </div>
                                <div class="filter-content">
                                    <div class="card-body">
                                        <div class="nor-label">Rupees (₹)</div>
                                        <div class="ran-bar">
                                            <img src="{{ asset('frontend/assets/images/rangebar.jpg') }}"
                                                class="img-fluid">
                                        </div>
                                    </div> <!-- card-body.// -->
                                </div>
                            </article> <!-- card-group-item.// -->

                        </div> <!-- card.// -->
                        <div class="card mt-3" data-aos="fade-in" data-aos-duration="1000">
                            <article class="card-group-item">
                                <div class="card-header">
                                    <h6 class="title">Experience</h6>
                                </div>
                                <div class="filter-content">
                                    <div class="card-body">
                                        <div class="nor-label">Experience (Year)</div>
                                        <div class="nor-label">0-50</div>
                                        <div class="ran-bar">
                                            <img src="{{ asset('frontend/assets/images/rangebar.jpg') }}"
                                                class="img-fluid">
                                        </div>
                                    </div> <!-- card-body.// -->
                                </div>
                            </article> <!-- card-group-item.// -->

                        </div> <!-- card.// --> --}}



                        <div class="card mt-3" data-aos="fade-in" data-aos-duration="1000">
                            <article class="card-group-item">
                                <div class="card-header">
                                    <h6 class="title">Availability</h6>
                                </div>
                                <div class="filter-content">
                                    <div class="card-body">
                                        <div class="week-list mb-2">
                                            <span><a href="#">Any</a></span>
                                            <span><a href="#">M</a></span>
                                            <span><a href="#">T</a></span>
                                            <span><a href="#">W</a></span>
                                            <span><a href="#">T</a></span>
                                            <span><a href="#">F</a></span>
                                            <span><a href="#">S</a></span>
                                            <span><a href="#">S</a></span>
                                        </div>
                                        <div class="nor-label">00:00 AM - 11:00 PM</div>
                                        <div class="ran-bar">
                                            <img src="{{ asset('frontend/assets/images/rangebar.jpg') }}"
                                                class="img-fluid">
                                        </div>
                                    </div> <!-- card-body.// -->
                                </div>
                            </article> <!-- card-group-item.// -->

                        </div> <!-- card.// -->
                        {{-- <div class="card mt-3" data-aos="fade-in" data-aos-duration="1000">
                            <img src="{{ asset('frontend/assets/images/family-app.png') }}">
                        </div> --}}
                    </div>
                    <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="list-top" data-aos="fade-in" data-aos-duration="1000">
                                    <p class="totalFilter"> </p>
                                    <div class="filter-content">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="av-Check1">
                                            <label class="custom-control-label" for="av-Check1">Available Now</label>
                                        </div> <!-- form-check.// -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="list-nav" data-aos="fade-in" data-aos-duration="1000">
                                    <ul>
                                        <li><a href="#">Distance</a></li>
                                        <li><a href="#">Fees</a></li>
                                        <li><a href="#">Experience</a></li>
                                        <li><a href="#">Consulting Time</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div id="getData">

                        </div>
                        <div id="summerLoader" class="row justify-content-center d-none">
                            @for ($i = 0; $i < 4; $i++)
                                <div class=" col-md-12">
                                    <div class="card summer-card summer-placeholder">
                                        <div class="summer-image-placeholder mb-3"></div>
                                        <div class="badge summer-badge-placeholder mb-2"></div>
                                        <div class="summer-line summer-line-wide mb-2"></div>
                                        <div class="summer-line summer-line-medium mb-3"></div>
                                        <div class="d-flex gap-2 mt-2">
                                            <div class="summer-btn-placeholder"></div>
                                            <div class="summer-icon-placeholder"></div>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>







                    </div>
                </div>
        </section>
    </main>
    <!-- Hidden inputs to store comma-separated values -->
    <input type="hidden" name="locations" id="locationsInput" value="{{ $selectedLocations }}">
    <input type="hidden" name="categories" id="categoriesInput" value="{{ $selectedCategories }}">
    <input type="hidden" name="durations" id="durationsInput" value="{{ $selectedDurations }}">
@endsection

{{-- footer Section --}}
@section('styles')
    <style>
        .summer-card {
            padding: 1rem;
            margin: 0.5rem;
            border: none;
            box-shadow: 0 4px 8px rgba(255, 170, 0, 0.2);
            border-radius: 20px;
            background: linear-gradient(to bottom, #fffef4, #ffe8b3);
            min-width: 250px;
            animation: pulse 1.5s infinite;
        }

        .summer-placeholder {
            opacity: 1;
        }

        .summer-image-placeholder {
            height: 150px;
            background-color: rgba(255, 193, 7, 0.2);
            /* Bootstrap warning with opacity */
            border-radius: 0.5rem;
        }

        .summer-badge-placeholder {
            width: 120px;
            height: 24px;
            background-color: rgba(255, 193, 7, 1);
            color: transparent;
            border-radius: 1rem;
        }

        .summer-line {
            background-color: rgba(255, 193, 7, 0.5);
            border-radius: 0.25rem;
            height: 16px;
        }

        .summer-line-wide {
            width: 70%;
        }

        .summer-line-medium {
            width: 50%;
        }

        .summer-btn-placeholder {
            width: 100px;
            height: 36px;
            background-color: rgba(255, 193, 7, 0.5);
            border-radius: 50px;
        }

        .summer-icon-placeholder {
            width: 36px;
            height: 36px;
            background-color: rgba(40, 167, 69, 0.5);
            /* Bootstrap success */
            border-radius: 50%;
        }

        /* Pulse animation */
        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        /* ////////////select /////////////// */
        /* Ensure Select2 container doesn't overlap */
        .select2-container {
            width: 100% !important;
            z-index: 10;
            /* Prevent overlap with other elements */
            position: relative;
        }

        /* Style the Select2 dropdown trigger */
        .select2-container--default .select2-selection--single {
            height: 48px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            background: #fff;
            display: flex;
            align-items: center;
            padding: 0 40px 0 15px;
            font-size: 16px;
            color: #333;
        }

        /* Add custom icons for location and speciality */
        .select2-container--default .select2-selection--single.search-location {
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="%23808080" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>') no-repeat right 40px center;
            background-size: 16px;
        }

        .select2-container--default .select2-selection--single.search-service {
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="%23808080" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M8 11h8M12 8v7"></path></svg>') no-repeat right 40px center;
            background-size: 16px;
        }

        /* Style the Select2 arrow */
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 46px;
            width: 30px;
            right: 5px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="%23808080" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>') no-repeat center;
            background-size: 16px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            display: none;
            /* Hide default arrow */
        }

        /* Fix dropdown overlap and style */
        .select2-container--default .select2-dropdown {
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            z-index: 9999;
            /* Ensure dropdown is above other elements */
            margin-top: 2px;
            background: #fff;
        }

        /* Style dropdown options */
        .select2-container--default .select2-results__option {
            padding: 10px 15px;
            font-size: 16px;
            color: #333;
        }

        .select2-container--default .select2-results__option--highlighted {
            background: #ff4d4f;
            color: #fff;
        }

        /* Prevent text overflow in selected option */
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 46px;
            padding-right: 50px;
            /* Space for icons */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Focus state */
        .select2-container--default .select2-selection--single:focus {
            border-color: #ff4d4f;
            box-shadow: 0 0 0 2px rgba(255, 77, 79, 0.2);
            outline: none;
        }

        /* Fix open state overlap */
        .select2-container--open .select2-dropdown--below {
            top: 100%;
            margin-top: 2px;
        }

        .select2-container--open .select2-dropdown--above {
            bottom: 100%;
            margin-bottom: 2px;
        }

        /* Responsive adjustments */
        @media (max-width: 767px) {
            .select2-container--default .select2-selection--single {
                height: 42px;
                font-size: 14px;
                padding: 0 35px 0 12px;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 40px;
                width: 25px;
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                line-height: 40px;
                padding-right: 40px;
            }
 
            .select2-container--default .select2-results__option {
                font-size: 14px;
                padding: 8px 12px;
            }
        }
    </style>


@endsection
{{-- scripts Section --}}
@section('scripts')
    <script src="{{ asset('frontend/assets/js/select2.min.js') }}"></script>
    <script>
        $(document).ready(function() {

            function updateUrlParams() {
                // Build a comma-separated list of selected checkboxes
                let selectedLocations = [];
                let selectedCategories = [];
                let selectedDurations = [];

                $('input[type="checkbox"]').each(function() {
                    if ($(this).is(':checked')) {
                        if ($(this).attr('id').startsWith('loc')) {
                            selectedLocations.push($(this).val());
                        } else if ($(this).attr('id').startsWith('cat')) {
                            selectedCategories.push($(this).val());
                        } else if ($(this).attr('id').startsWith('dur')) {
                            selectedDurations.push($(this).val());
                        }
                    }
                });

                // Update hidden inputs with the comma-separated values
                // $('#locationsInput').val(selectedLocations.join(','));
                // $('#categoriesInput').val(selectedCategories.join(','));
                var params = {
                    locations: selectedLocations.join(','),
                    categories: selectedCategories.join(','),
                    durations: selectedDurations.join(','),
                };

                // Remove empty params
                for (const key in params) {
                    if (!params[key]) {
                        delete params[key];
                    }
                }

                var newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname +
                    '?' + $.param(params);
                window.history.replaceState({
                    path: newUrl
                }, '', newUrl);
            }

            loadData();

            $('.changeSubmit').on('change', function() {
                // Submit the form
                // $('#myForm').submit();
                updateUrlParams();
                // Load countries
                loadData();
            });

            function loadData() {
                // Show summer loader
                $('#getData').addClass('d-none');
                $('#summerLoader').removeClass('d-none');

                $.ajax({
                    url: "{{ route('doctor.index') }}" + window.location.search,
                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        $('#getData').html(response.html);
                        $('.totalFilter').html(response.totleCount ? 'Total ' + response.totleCount +
                            ' Doctors Found' :
                            `No Doctors Found!`);

                    },
                    complete: function() {
                        // Hide loader, show actual content
                        $('#summerLoader').addClass('d-none');
                        $('#getData').removeClass('d-none');
                    }
                });
            }
        });
    </script>


    <script>
        $(document).ready(function() {

            $('#search-service').select2();

            // Initialize Select2 for #location
            $('#location').select2({
                placeholder: 'Select location',
                allowClear: true,
                ajax: {
                    url: '{{ route('doctor.location') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term || '',
                            category: 'location',
                            page: params.page || 1
                        };
                    },
                    processResults: function(data, params) {
                        console.log('Location AJAX response:', data); // Debug response
                        params.page = params.page || 1;
                        return {
                            results: data.results || [],
                            pagination: {
                                more: data.results && data.results.length >=
                                    10 // Assume 10 items per page
                            }
                        };
                    },
                    cache: true,
                    error: function(xhr, status, error) {
                        console.error('Location AJAX error:', status, error, xhr.responseText);
                        return {
                            results: []
                        }; // Return empty results on error
                    }
                },
                minimumInputLength: 0, // Allow fetching all on focus
                templateResult: function(data) {
                    return data.text || data.title || data.id; // Display text or title
                },
                templateSelection: function(data) {
                    return data.text || data.title || 'Select location'; // Display selected text
                },
                escapeMarkup: function(markup) {
                  // Disable escaping to allow HTML rendering
                  return markup;
              }
            });

            // Handle location change to populate locality dropdown
            $('#search-service').on('change', function() {
                const service = $(this).val();
                if (service) {
                    $('.search-form').submit();
                }
            });


            $('.searchLocation').on('change', function() {

                const location = $(this).val();
                const $speciality = $('#search-service');

                // Clear speciality dropdown
                $speciality.val(null).trigger('change');
                $speciality.prop('disabled', !location); // Disable if no location selected

                if (location) {
                    // Initialize or update Select2 for #search-service
                    $speciality.select2({
                        placeholder: 'Search by Speciality or Service',
                        allowClear: true,
                        ajax: {
                            url: '{{ route('doctor.speciality') }}',
                            dataType: 'json',
                            delay: 250,
                            data: function(params) {
                                return {
                                    q: params.term || '',
                                    location: location,
                                    page: params.page || 1
                                };
                            },
                            processResults: function(data, params) {
                                console.log('Speciality AJAX response:',
                                    data); // Debug response
                                params.page = params.page || 1;
                                return {
                                    results: data.results || [],
                                    pagination: {
                                        more: data.results && data.results.length >= 10
                                    }
                                };
                            },
                            cache: true,
                            error: function(xhr, status, error) {
                                console.error('Speciality AJAX error:', status, error, xhr
                                    .responseText);
                                return {
                                    results: []
                                };
                            }
                        },
                        minimumInputLength: 0,
                        templateResult: function(data) {
                            return data.text || data.title || data.id;
                        },
                        templateSelection: function(data) {
                            return data.text || data.title || 'Search by Speciality or Service';
                        },
                        escapeMarkup: function(markup) {
                            // Disable escaping to allow HTML rendering
                            return markup;
                        }
                    });
                }
            });
        });
    </script>
@endsection
