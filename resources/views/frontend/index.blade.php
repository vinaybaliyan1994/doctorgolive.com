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
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.theme.default.min.css') }}">

@endsection
{{-- Content --}}
@section('content')
    <section class="home-banner">
        <div class="banner-bottom">
            <div class="search-outer">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-auto w-100">
                            <div class="banner-search" data-aos-duration="1000" data-aos="zoom-in">
                                <h2>Your Search Ends Here.</h2>
                                <p>Connect with a reliable Local Doctors in just a few Clicks</p>
                                <div class="search-box w-100">
                                    @include('frontend.component.__search-doctor')
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="banner-list">
                <div class="container">

                    <div class="row">
                        <div class="col-md-12">
                            <ul class="banner-points">
                                <li data-aos-duration="1000" data-aos="fade-zoom-in" data-aos-offset="0"><a
                                        href="#"><span class="ban-icon icon-1">&nbsp;</span><span>General Care
                                        </span></a></li>
                                <li data-aos-duration="1000" data-aos="fade-zoom-in" data-aos-delay="50"
                                    data-aos-offset="0"><a href="#"><span
                                            class="ban-icon icon-2">&nbsp;</span><span>Teeth Care </span></a></li>
                                <li data-aos-duration="1000" data-aos="fade-zoom-in" data-aos-delay="100"
                                    data-aos-offset="0"><a href="#"><span
                                            class="ban-icon icon-3">&nbsp;</span><span>Diabetes </span></a></li>
                                <li data-aos-duration="1000" data-aos="fade-zoom-in" data-aos-delay="150"
                                    data-aos-offset="0"><a href="#"><span
                                            class="ban-icon icon-4">&nbsp;</span><span>Skin & Hair Care</span></a></li>
                                <li data-aos-duration="1000" data-aos="fade-zoom-in" data-aos-delay="200"
                                    data-aos-offset="0"><a href="#"><span
                                            class="ban-icon icon-5">&nbsp;</span><span>Physiotherapy </span></a></li>
                                <li data-aos-duration="1000" data-aos="fade-zoom-in" data-aos-delay="250"
                                    data-aos-offset="0"><a href="#"><span
                                            class="ban-icon icon-6">&nbsp;</span><span>Women Health Care </span></a></li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
            <div class="banner-opt" data-aos-duration="1000" data-aos="fade-in">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <ul>
                                <li><span class="icon"><img src="{{ asset('frontend/assets/images/10k-plus.png') }}">
                                    </span><span class="text-bottom">Verified Doctors</span> </li>
                                <li><span class="icon"><img src="{{ asset('frontend/assets/images/award.png') }}">
                                    </span><span class="text-bottom">Only the Best Doctors</span> </li>
                                <li><span class="icon"><img src="{{ asset('frontend/assets/images/star.png') }}">
                                    </span><span class="text-bottom">Customer Happiness Ratings</span> </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mouse-outer">
                <a href="#main-content"><span class="mouse">&nbsp;</span></a>
            </div>
        </div>

    </section>
    <main id="main-content">
        <section class="video-highlight">
            <div class="container">
                <div class="row  justify-content-between">
                    <div class="col-md-7">
                        <div class="cont-box" data-aos-duration="1000" data-aos="fade-up">
                            <h4 class="orange-text">Welcome to our new age of Online Doctor Booking Experience!</h4>

                            <p> Customized Integrated Software management system designed to manage complete
                                hospital/clinic operations. DoctorGoLive is an integrated health care platform that
                                enables you and your family to manage Doctor Appointments and medical records on the go!
                                such as medical, financial, legal, organizational and corresponding service processing.
                                An ideal Cloud based Customized Management Software management system manages multiple
                                clinics and performs multiple functions.</p>

                            <p>You can monitor the access enable/disable features based on your specific clinic
                                requirements. For Unique practice we have unique software.</p>

                            <p>As it is customized system you can configure system as per you need and accordingly you
                                get the results.</p>

                            <p class="orange-text"><strong>So the next time you search for a Doctor near me, think
                                    DoctorGoLive!</strong></p>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="cont-box" data-aos-duration="1000" data-aos="fade-down">
                            <h3 class="orange-text">Latest Video Highlights</h3>
                            <h4>Physiotherapy | Latest Exercises for your good helath!</h4>
                        </div>
                        <div class="video-box">
                            <iframe width="100%" height="315" src="https://www.youtube.com/embed/YBJUXYzTH1g"
                                frameborder="0"
                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                            <span class="view-txt">
                                <a href="#">View&nbsp;More</a> <i class="fa fa-angle-double-right"></i>
                            </span>

                        </div>
                    </div>

                </div>
            </div>

        </section>
        <section class="top-doctor">
            @foreach (getPostData('doctor-section')->get() as $data)
                @php
                    $categories = [
                        'Cardiologist',
                        'Psychologist',
                        'Eye Specialist',
                        'Physio Therapiest',
                        'Dental Specialist',
                        'Lungs Specialist',
                        'Ear Specialist',
                        'Gaynaecologist',
                        'Family Care',
                        'Hair Specialist',
                        'Pharmacy',
                        'Orthopedic',
                    ];
                @endphp
                <div class="row pb-3 no-gutters">
                    <div class="col-md-12">
                        <div class="main-heading" data-aos-duration="1000" data-aos="fade-down">
                            <h3 class="white-color">{{ $data->title ?? '' }}</h3>

                        </div>
                    </div>
                </div>

                <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="carousel-inner">
                                    @foreach ($categories as $key => $value)
                                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                            @php
                                                $category = getPostData('doctor-category')
                                                    ->where(['title' => $value])
                                                    ->first();
                                            @endphp
                                            <div class="row no-gutters">
                                                @if (isset($category) && !empty($category))
                                                    @foreach (App\Models\Doctor::where(['category_id' => $category->id, 'is_top' => $data->id, 'status' => '1'])->with(['category:id,title,slug', 'location:id,title,slug'])->take(5)->get() as $key => $doctor)
                                                        @php
                                                            $images = json_decode($doctor->images, true) ?? [];
                                                        @endphp
                                                        <!-- Team member -->
                                                        <div class="col-xs-12 col"> <!-- OPEN -->
                                                            <div class="image-flip"> <!-- OPEN -->
                                                                <div class="mainflip"> <!-- OPEN -->
                                                                    <div class="frontside"> <!-- OPEN -->
                                                                        <div class="card"> <!-- OPEN -->
                                                                            <div class="card-body text-center">
                                                                                <!-- OPEN -->
                                                                                <p>
                                                                                    <img class="img-fluid"
                                                                                        src="{{ asset(!empty($images) ? $images[0][1] : 'frontend/assets/images/doc-prof-1.png') }}"
                                                                                        alt="card image">
                                                                                </p>
                                                                                <h4 class="card-title">
                                                                                    {{ $doctor->title ?? '' }}
                                                                                </h4>
                                                                                <h5><strong>Address:</strong>
                                                                                    {{ $doctor->address }}</h5>
                                                                                <p class="card-text">
                                                                                    <strong>Qualification:</strong>
                                                                                    {{ $doctor->qualification ?? '' }}
                                                                                </p>
                                                                                <a href="{{ url('doctor-details/' . $doctor->slug) }}"
                                                                                    class="btn-icon"><i
                                                                                        class="fa fa-plus"></i></a>
                                                                            </div> <!-- /card-body -->
                                                                        </div> <!-- /card -->
                                                                    </div> <!-- /frontside -->

                                                                    <div class="backside"> <!-- OPEN -->
                                                                        <div class="card"> <!-- OPEN -->
                                                                            <div class="card-body text-center mt-4">
                                                                                <!-- OPEN -->
                                                                                <h4 class="card-title">
                                                                                    {{ $doctor->title ?? '' }}</h4>
                                                                                <h5>Speciality:
                                                                                    {{ $doctor->category->title ?? '' }}
                                                                                </h5>
                                                                                <h5><strong>Address:</strong>
                                                                                    {{ $doctor->address }}</h5>
                                                                                <p class="card-text">
                                                                                    <strong>Qualification:</strong>
                                                                                    {{ $doctor->qualification ?? '' }}
                                                                                </p>
                                                                                <ul class="list-inline">
                                                                                    <li class="list-inline-item">
                                                                                        <a class="social-icon text-xs-center"
                                                                                            target="_blank"
                                                                                            href="#"><i
                                                                                                class="fa fa-facebook"></i></a>
                                                                                    </li>
                                                                                    <li class="list-inline-item">
                                                                                        <a class="social-icon text-xs-center"
                                                                                            target="_blank"
                                                                                            href="#"><i
                                                                                                class="fa fa-twitter"></i></a>
                                                                                    </li>
                                                                                    <li class="list-inline-item">
                                                                                        <a class="social-icon text-xs-center"
                                                                                            target="_blank"
                                                                                            href="#"><i
                                                                                                class="fa fa-skype"></i></a>
                                                                                    </li>
                                                                                    <li class="list-inline-item">
                                                                                        <a class="social-icon text-xs-center"
                                                                                            target="_blank"
                                                                                            href="#"><i
                                                                                                class="fa fa-google"></i></a>
                                                                                    </li>
                                                                                </ul> <a
                                                                                    href="{{ url('doctor-details/' . $doctor->slug) }}"
                                                                                    class="btn-icon"><i
                                                                                        class="fa fa-plus"></i></a>
                                                                            </div> <!-- /card-body -->
                                                                        </div> <!-- /card -->
                                                                    </div> <!-- /backside -->
                                                                </div> <!-- /mainflip -->
                                                            </div> <!-- /image-flip -->
                                                        </div> <!-- /col -->
                                                        <!-- ./Team member -->
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <ol class="carousel-indicators mob-hide">
                        @foreach ($categories as $key => $value)
                            <li data-target="#carouselExampleIndicators" data-slide-to="{{ $key }}"
                                class="{{ $key == 0 ? 'active' : '' }} icn-{{ $key + 1 }}">
                                <span>{{ $value ?? '' }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endforeach
            <!-- <img src="{{ asset('frontend/assets/images/doctor-down.png') }}" class="img-fluid"> -->
        </section>

        <section class="online-option">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-heading" data-aos-duration="1000" data-aos="fade-down">
                            <h3>The Best Online Opinion</h3>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-end align-items-center">
                    <div class="col-md-6 pt-2">
                        <div class="list-opt" data-aos-duration="1000" data-aos="fade-up">
                            <h3>Get Second Opinion from<br> Expert Daoctors</h3>
                            <ul class="mt-4">
                                <li>Verified Board Certified Doctors</li>
                                <li>Consult Doctors Online Anytime</li>
                                <li>Free Followups and Second opinion</li>
                                <li>It is Private and Secure</li>
                            </ul>
                            <div><a href="#contact-doctor" class="orange-btn mt-3">Ask a Doctor Now</a></div>
                            <span class="reco"><span class="orange-text">*</span> Recommended for non-emergency and
                                wellness</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="medical-news">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-heading" data-aos-duration="1000" data-aos="fade-down">
                            <h3>Medical News</h3>
                            <span class="sub-heading">All our consultants are highly experienced in their fields and
                                produce<br> excellent outcomes for patients</span>
                        </div>
                    </div>
                </div>
                <div class="owl-carousel owl-theme slider">
                    @foreach (getPostData('blog')->where(function ($query) {
                $query->where('category_ids', '154')->orWhere('category_ids', 'LIKE', '154,%')->orWhere('category_ids', 'LIKE', '%,154,%')->orWhere('category_ids', 'LIKE', '%,154');
            })->orderBy('id', 'DESC')->take(3)->get() as $key => $post)
                        @php
                            $thumbnail = $post->thumbnail ? $post->thumbnail : url('images/thumbnail.jpg');
                        @endphp
                        <div class="item">
                            <div class="card card-inverse card-info">
                                <img class="card-img-top" src="{{ $thumbnail }}">
                                <div class="card-block">

                                    <a href="{{ url('post', $post->slug) }}">
                                        <h4 class="card-title"> {{ $post->title }}</h4>
                                    </a>
                                    <div class="card-text">
                                        {{ $post->meta_description }}
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <figure class="profile profile-inline">
                                        <img src="{{ asset('frontend/assets/images/news-1.jpg') }}"
                                            class="profile-avatar" alt="">
                                    </figure>
                                    <span class="author">{{ getUser($post->created_by)->name ?? '' }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </section>
        <section class="blog-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-heading" data-aos-duration="1000" data-aos="fade-down">
                            <h3>Our Latest Blog</h3>
                        </div>
                    </div>
                </div>
                <div class="row mt-5 mb-5">
                    <div class="owl-carousel owl-theme blog-slider">
                        @if (!empty($posts))
                            @foreach ($posts as $key => $post)
                                @php
                                    $thumbnail = $post->thumbnail ? $post->thumbnail : url('images/thumbnail.jpg');
                                @endphp

                                <div class="item">
                                    <div class="blog-outer">
                                        <div class="blog-box">
                                            <div class="blog-pic">
                                                <img src="{{ $thumbnail }}" class="img-fluid">
                                            </div>
                                            <div class="blog-cont" data-aos-duration="1000" data-aos="fade-left">
                                                <div class="arrow-left"></div>
                                                <p><strong>Dr. MR Zulfi, Dir. PhysioActive India</strong></p>
                                                {{ $post->created_at->format('d-M-Y') }}
                                                <a href="javascript:void(0)">
                                                    <i class="fa-solid fa-comment"></i>

                                                </a>
                                                <p> {{ $post->title }}</p>

                                                <p> {{ $post->meta_description }}</p>
                                                <p><a href="{{ url('post', $post->slug) }}" class="read-more">Read
                                                        More</a></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif




                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-center">
                        <span><a href="{{ url('blogs') }}" class="view-more-txt">View More <i
                                    class="fa fa-angle-double-right"></i></a> </span>
                    </div>
                </div>
            </div>
        </section>
        <section class="contact-form" id="contact-doctor">
            <!-- <div class="contact-image"><img src="https://image.ibb.co/kUagtU/rocket_contact.png')}}" alt="rocket_contact" /></div> -->
            <div class="container">
                <form method="post">
                    <div class="row">
                        <div class="col-md-12">
                            <h3 data-aos-duration="1000" data-aos="fade-down">Join DoctorGoLive Now!</h3>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" name="txtName" class="form-control" placeholder="Your Name *"
                                    value="" />
                            </div>
                            <div class="form-group">
                                <input type="text" name="txtEmail" class="form-control" placeholder="Your Email *"
                                    value="" />
                            </div>
                            <div class="form-group">
                                <input type="text" name="txtPhone" class="form-control"
                                    placeholder="Your Phone Number *" value="" />
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <textarea name="txtMsg" class="form-control" placeholder="Your Message *" style="width: 100%; height: 150px;"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="submit" name="btnSubmit" class="orange-btn" value="Get Started" />
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
        <section class="ask-doctor">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <p>Get detailed medical advice and second opinion from expert doctors</p>
                        <p><a href="#contact-doctor" class="orange-btn">Ask a Doctor</a></p>
                        <p><span class="mendatory">*</span> Recommended for non-emergency and wellness</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection

{{-- footer Section --}}
@section('styles')
    <link href="{{ asset('frontend/assets/css/select2.min.css') }}" rel="stylesheet" />
    <style>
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

    <script src="{{ asset('frontend/assets/js/owl.carousel.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Add smooth scrolling to all links
            $("a").on('click', function(event) {

                // Make sure this.hash has a value before overriding default behavior
                if (this.hash !== "") {
                    // Prevent default anchor click behavior
                    event.preventDefault();

                    // Store hash
                    var hash = this.hash;

                    // Using jQuery's animate() method to add smooth page scroll
                    // The optional number (800) specifies the number of milliseconds it takes to scroll to the specified area
                    $('html, body').animate({
                        scrollTop: $(hash).offset().top - 68
                    }, 800, function() {

                        // Add hash (#) to URL when done scrolling (default click behavior)
                        window.location.hash = hash;
                    });
                } // End if
            });
        });
    </script>
    <script>
        jQuery(document).ready(function($) {
            $('.slider').owlCarousel({
                loop: true,
                margin: 0,
                nav: false,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 1
                    },
                    1000: {
                        items: 3
                    }
                }
            });
            $('.blog-slider').owlCarousel({
                loop: true,
                margin: 15,
                nav: false,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 1
                    },
                    1000: {
                        items: 2
                    }
                }
            });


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
                    return data.text || data.title ? $('<span>' + (data.text || data.title) +
                        '</span>') : data.id;
                },
                templateSelection: function(data) {
                    return data.text || data.title ? $('<span>' + (data.text || data.title) +
                        '</span>') : 'Select location';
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
