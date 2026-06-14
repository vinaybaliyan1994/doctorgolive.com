<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <META NAME="ROBOTS" CONTENT="NOINDEX, NOFOLLOW">

    <title>Doctor</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <link rel="stylesheet" type="text/css"
        href="{{ asset('frontend/assets/libs/font-awesome/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/bootstrap.4.1.3.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/aos.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.theme.default.min.css') }}">

</head>

<body id="top">
    <header class="vh-100">
        <nav class="navbar navbar-expand-lg navbar-dark landing-menu transparent">
            <div class="container">
                <div class="header-brand">
                    <a href="#" title="Doctor Logo">
                        <img class="logo-default" src="{{ asset('frontend/assets/images/logo.png') }}"
                            alt="Doctor Logo">
                        <img class="logo-new" src="{{ asset('frontend/assets/images/logo-new.png') }}"
                            alt="Doctor Logo">
                    </a>
                </div>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown"
                    aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav ml-auto">
                        <li><a href="{{url('/')}}">Home </a></li>
                        {{-- <li><a href="#">How it Works</a></li>
                        <li><a href="#">Pricing</a></li>
                        <li><a href="#">Features</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Contact us</a></li> --}}
                        <li><a href="#" class="download-btn">Download</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="container">
            <div class="row mt-5 pt-5 justify-content-between">
                <div class="col-auto my-auto">
                    <div class="banner-cont" data-aos="fade-right" data-aos-duration="1000">
                        <h2>Introducing<br>Get the <strong>Best Software</strong><br> of
                            <strong>Physiotherapy</strong><br> for Your <strong> Clinic</strong>
                        </h2>
                        <div class="banner-btn mt-5">
                            <a href="#" class="learn-more mr-3">LEARN MORE</a>
                            <a href="#" class="book-demo">BOOK A DEMO</a>
                        </div>
                    </div>
                </div>
                <div class="col-auto">
                    <img src="{{ asset('frontend/assets/images/banner-cont4.png') }}" alt="images/banner-cont4.png"
                        class="img-fluid" data-aos="fade-left" data-aos-duration="1000">
                </div>
            </div>
        </div>
    </header>

    <main id="main-content">
        <section class="software-feature">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-heading" data-aos="fade-down" data-aos-duration="1000">
                            <h3>Awesome App & Software Features</h3>
                            <span class="sub-heading">Booking, Scheduling, Exercise Animations, Staff Attendance,
                                Enventry, Billing, Reminder, Report, with unlimited cloud storage etc. <br>
                                – Doctorgolive does it all.</span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="img-box">
                            <img src="{{ asset('frontend/assets/images/software-feature-img.png') }}" data-aos="fade-up"
                                class="img-fluid" data-aos-duration="1000">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <article class="article--featured-artist"
            style="background-image: url({{ asset('frontend/assets/images/leader-bg.jpg') }});">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-12 text-center" data-aos="fade-left" data-aos-duration="1000">
                        <h2>Book Hassle Free Apointment<br>
                            on a Click!</h2>

                    </div>

                </div>
            </div>
        </article>
        <section class="pt-5 pb-5 app-screen">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-heading" data-aos="fade-down" data-aos-duration="1000">
                            <h3 class="violet-color">App Screens</h3>
                            <span class="sub-heading">Accessible from web and mobile apps. An easy-to-use web
                                application and user friendly Apps for Doctor and for<br> patient’s work when Internet
                                is down & automatically sync when Internet comes back online.</span>
                        </div>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-md-12">
                        <div class="img-box">
                            <div class="owl-carousel loop owl-theme">
                                <div class="owl-cont shadow-owl"> <img
                                        src="{{ asset('frontend/assets/images/app-screens/app-screen-1.jpg') }}">
                                </div>
                                <div class="owl-cont shadow-owl"> <img
                                        src="{{ asset('frontend/assets/images/app-screens/app-screen-2.jpg') }}">
                                </div>
                                <div class="owl-cont shadow-owl"><img
                                        src="{{ asset('frontend/assets/images/app-screens/app-screen-3.jpg') }}">
                                </div>
                                <div class="owl-cont shadow-owl"><img
                                        src="{{ asset('frontend/assets/images/app-screens/app-screen-4.jpg') }}">
                                </div>
                                <div class="owl-cont shadow-owl"><img
                                        src="{{ asset('frontend/assets/images/app-screens/app-screen-5.jpg') }}">
                                </div>
                                <div class="owl-cont shadow-owl"><img
                                        src="{{ asset('frontend/assets/images/app-screens/app-screen-6.jpg') }}">
                                </div>
                                <div class="owl-cont shadow-owl"><img
                                        src="{{ asset('frontend/assets/images/app-screens/app-screen-7.jpg') }}">
                                </div>
                            </div>
                            <!-- <img src="images/app-screen.png"> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="available-sec">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="cont-box white-color pt-3 pb-3" data-aos="fade-down" data-aos-duration="1000">
                            <h4>Available on iOS and Android</h4>
                            <p>Save your time. Save your money. Ready to go app for you.</p>
                            <div class="button-sec">
                                <a href="#"><img
                                        src="{{ asset('frontend/assets/images/available-ios.png') }}"></a>&nbsp;&nbsp;
                                <a href="#"><img
                                        src="{{ asset('frontend/assets/images/available-google.png') }}"></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="avail-img" data-aos="fade-up" data-aos-duration="1000">
                            <img src="{{ asset('frontend/assets/images/availble-img.png') }}">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="get-with pt-5 pb-5">
            <div class="row no-gutters">
                <div class="col-md-12">
                    <div class="main-heading" data-aos="fade-down" data-aos-duration="1000">
                        <h3 class="main-heading violet-color">What you will get with DoctorGoLive!</h3>
                        <span class="sub-heading">When buying DoctorGoLive you will get right in your hand a powerful
                            tool to boost your Clinical/hospital business. You will <br> get not just a application but
                            a complete ready-to-use snippets to start right away with your project.</span>
                    </div>
                </div>
            </div>
            <div class="row mt-5 mb-5 no-gutters">
                <div class="col-md-12">
                    <div class="tab-menu text-center" data-aos="fade-down" data-aos-duration="1000">
                        <ul class="nav nav-pills mb-5" id="pills-tab" role="tablist">
                            <li>
                                <a class="active" id="pills-home-tab" data-toggle="pill" href="#pills-dashboard"
                                    role="tab" aria-controls="pills-home" aria-selected="true">Dashboard</a>
                            </li>
                            <li>
                                <a id="pills-profile-tab" data-toggle="pill" href="#pills-doc-web" role="tab"
                                    aria-controls="pills-profile" aria-selected="false">Doctor Web</a>
                            </li>
                            <li>
                                <a id="pills-contact-tab" data-toggle="pill" href="#pills-inventory" role="tab"
                                    aria-controls="pills-contact" aria-selected="false">Inventory</a>
                            </li>
                            <li>
                                <a id="pills-contact-tab" data-toggle="pill" href="#pills-management" role="tab"
                                    aria-controls="pills-contact" aria-selected="false">Management</a>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-dashboard" role="tabpanel"
                            aria-labelledby="pills-home-tab">
                            <div class="row no-gutters align-items-center">
                                <div class="col-md-6">
                                    <img src="{{ asset('frontend/assets/images/dashbard-screen.png') }}"
                                        class="img-fluid" data-aos="fade-down" data-aos-duration="1000">
                                </div>
                                <div class="col-md-6">
                                    <div class="dashboard-cont cont-box" data-aos="fade-up" data-aos-duration="1000">
                                        <span class="dash-inc">
                                            <img src="{{ asset('frontend/assets/images/dash-inc.png') }}"
                                                width="20px"> Dashboard included
                                        </span>
                                        <h4>See Everything<br> At A Glance</h4>
                                        <h5 class="mt-3 mb-3">Start the right way<br>
                                            <span><span class="blue-color"><strong> Start with</strong></span> <span
                                                    class="orange-color"><strong>DoctorGo</strong>Live</span></span>
                                        </h5>
                                        <p class="bigger"><strong> Thinking about a new project? Start in no time with
                                                the tools</strong> <br>
                                            <span class="orange-color"><strong>DoctorGo</strong>Live</span>
                                        </p>
                                        <p>Our amazing product deserves an outstanding way to show it. DoctorGoLive will
                                            provide you with a quality application no matter what your idea is about.
                                        </p>
                                        <p class="mt-5"><a href="#" class="learn-more mr-3">LEARN MORE</a>
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-doc-web" role="tabpanel"
                            aria-labelledby="pills-profile-tab">
                            <div class="row no-gutters align-items-center">
                                <div class="col-md-6">
                                    <img src="{{ asset('frontend/assets/images/dashbard-screen.png') }}"
                                        class="img-fluid" data-aos="fade-down" data-aos-duration="1000">
                                </div>
                                <div class="col-md-6">
                                    <div class="dashboard-cont cont-box" data-aos="fade-up" data-aos-duration="1000">
                                        <span class="dash-inc">
                                            <img src="{{ asset('frontend/assets/images/dash-inc.png') }}"
                                                width="20px"> Dashboard included
                                        </span>
                                        <h4>See Everything<br> At A Glance</h4>
                                        <h5 class="mt-3 mb-3">Start the right way<br>
                                            <span><span class="blue-color"><strong> Start with</strong></span> <span
                                                    class="orange-color"><strong>DoctorGo</strong>Live</span></span>
                                        </h5>
                                        <p class="bigger"><strong> Thinking about a new project? Start in no time with
                                                the tools</strong> <br>
                                            <span class="orange-color"><strong>DoctorGo</strong>Live</span>
                                        </p>
                                        <p>Our amazing product deserves an outstanding way to show it. DoctorGoLive will
                                            provide you with a quality application no matter what your idea is about.
                                        </p>
                                        <p class="mt-5"><a href="#" class="learn-more mr-3">LEARN MORE</a>
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-inventory" role="tabpanel"
                            aria-labelledby="pills-contact-tab">
                            <div class="row no-gutters align-items-center">
                                <div class="col-md-6">
                                    <img src="{{ asset('frontend/assets/images/dashbard-screen.png') }}"
                                        class="img-fluid" data-aos="fade-down" data-aos-duration="1000">
                                </div>
                                <div class="col-md-6">
                                    <div class="dashboard-cont cont-box" data-aos="fade-up" data-aos-duration="1000">
                                        <span class="dash-inc">
                                            <img src="{{ asset('frontend/assets/images/dash-inc.png') }}"
                                                width="20px"> Dashboard included
                                        </span>
                                        <h4>See Everything<br> At A Glance</h4>
                                        <h5 class="mt-3 mb-3">Start the right way<br>
                                            <span><span class="blue-color"><strong> Start with</strong></span> <span
                                                    class="orange-color"><strong>DoctorGo</strong>Live</span></span>
                                        </h5>
                                        <p class="bigger"><strong> Thinking about a new project? Start in no time with
                                                the tools</strong> <br>
                                            <span class="orange-color"><strong>DoctorGo</strong>Live</span>
                                        </p>
                                        <p>Our amazing product deserves an outstanding way to show it. DoctorGoLive will
                                            provide you with a quality application no matter what your idea is about.
                                        </p>
                                        <p class="mt-5"><a href="#" class="learn-more mr-3">LEARN MORE</a>
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-management" role="tabpanel"
                            aria-labelledby="pills-management-tab">
                            <div class="row no-gutters align-items-center">
                                <div class="col-md-6">
                                    <img src="{{ asset('frontend/assets/images/dashbard-screen.png') }}"
                                        class="img-fluid" data-aos="fade-down" data-aos-duration="1000">
                                </div>
                                <div class="col-md-6">
                                    <div class="dashboard-cont cont-box" data-aos="fade-up" data-aos-duration="1000">
                                        <span class="dash-inc">
                                            <img src="{{ asset('frontend/assets/images/dash-inc.png') }}"
                                                width="20px"> Dashboard included
                                        </span>
                                        <h4>See Everything<br> At A Glance</h4>
                                        <h5 class="mt-3 mb-3">Start the right way<br>
                                            <span><span class="blue-color"><strong> Start with</strong></span> <span
                                                    class="orange-color"><strong>DoctorGo</strong>Live</span></span>
                                        </h5>
                                        <p class="bigger"><strong> Thinking about a new project? Start in no time with
                                                the tools</strong> <br>
                                            <span class="orange-color"><strong>DoctorGo</strong>Live</span>
                                        </p>
                                        <p>Our amazing product deserves an outstanding way to show it. DoctorGoLive will
                                            provide you with a quality application no matter what your idea is about.
                                        </p>
                                        <p class="mt-5"><a href="#" class="learn-more mr-3">LEARN MORE</a>
                                        </p>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>

        </section>
        <section class="exercise-sec grey-bg pt-5 pb-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-heading" data-aos="fade-down" data-aos-duration="1000">
                            <h3 class="main-heading violet-color">Add Exercises, Photos and Videos</h3>
                            <span class="sub-heading">Doctorgolive’s Exercises Photos gives you a revolutionary way to
                                document and<br> track your patients’ conditions. It’s as easy as snapping a Exercies,
                                photo or video,<br> dragging it into a patient’s Exercies so helpful.</span>
                        </div>
                    </div>

                </div>
                <div class="row mt-5 mb-5 no-gutters align-items-center">
                    <div class="col-md-6">
                        <div class="cont-box" data-aos="fade-down" data-aos-duration="1000">
                            <h3 class="violet-color">DoctorGoLive <br>
                                <span class="primary-color"> Add exercises, Photos & Videos</span>
                            </h3>
                            <ul>
                                <li>
                                    Exercises of GIF, Digital images/videos can lead to greater accuracy in diagnosis
                                    and treatment</li>
                                <li>Track a patient’s moles, rashes, etc. from visit to visit</li>
                                <li>Useful to record a patient’s range of movement or response during neurological exams
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset('frontend/assets/images/exercise-right-img.png') }}" class="img-fluid"
                            data-aos="flip-right">
                    </div>
                </div>
        </section>
        <section class="product-sec pt-5 pb-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-heading" data-aos="fade-down" data-aos-duration="1000">
                            <h3 class="main-heading violet-color">Products & Inventory</h3>
                            <span class="sub-heading">Easily sell retail or therapeutic items along with a patient’s
                                treatment, such as vitamins,<br> ice packs, exercise equipment, braces and other
                                items.</span>
                        </div>
                    </div>

                </div>
                <div class="row mt-5 mb-5 no-gutters align-items-center">
                    <div class="col-md-6">
                        <img src="{{ asset('frontend/assets/images/product-img.png') }}" data-aos="fade-down"
                            class="img-fluid" data-aos-duration="1000">
                    </div>
                    <div class="col-md-6">
                        <div class="cont-box pt-2" data-aos="fade-up">
                            <h3 class="violet-color">DoctorGoLive <br>
                                <span class="primary-color">Product & Inventory</span>
                            </h3>
                            <ul>
                                <li>
                                    Have up-to-date information about your stock levels</li>
                                <li>Track the tax on all purchased items</li>
                                <li>Use DGL to add and record commissions payable to practitioners</li>
                            </ul>
                        </div>
                    </div>

                </div>
        </section>
        <section class="res-brand-sec pt-5 pb-3">
            <div class="container">
                <div class="row mt-5 mb-5  align-items-center">
                    <div class="col-md-6">
                        <img src="{{ asset('frontend/assets/images/brand-img.png') }}" class="img-fluid"
                            data-aos="fade-down" data-aos-duration="1000">
                    </div>
                    <div class="col-md-6">
                        <div class="cont-box white-color" data-aos="fade-up">
                            <h3>DoctorGoLive <br>
                                <span>Respects Your Brand</span>
                            </h3>
                            <p>Doctorgolive’s online booking pages can be completely customized to look just like your
                                clinic’s own brand.</p>
                            <ul>
                                <li>
                                    Use your own clinic’s domain name</li>
                                <li>Presents a professional image</li>
                                <li>Offers a seamless online experience to your clients</li>
                            </ul>
                        </div>
                    </div>


                </div>
        </section>
        <section class="sms-sec pt-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-heading" data-aos="fade-down" data-aos-duration="1000">
                            <h3>SMS & Mailing Services</h3>
                            <span>Most of us have trouble keeping track of our receipts, and nobody likes waiting around
                                to <br>
                                receive new copies. Enter emailable invoices: your clients will absolutely love this
                                feature.</span>
                        </div>
                    </div>
                </div>
                <div class="row mt-5 no-gutters align-items-center">
                    <div class="col-md-7">
                        <img src="{{ asset('frontend/assets/images/sms-pic.png') }}" class="img-fluid mb-5"
                            data-aos="fade-up" data-aos-duration="1000">
                    </div>
                    <div class="col-md-5">
                        <div class="cont-box" data-aos="fade-down">
                            <h4>DoctorGoLive <br>
                                SMS & Mailing Services</h4>
                            <p><strong>Doctorgolive’s online booking pages can be com-<br>pletely customized to look
                                    just like your clinic’s own<br> brand.</strong></p>
                            <ul>
                                <li>
                                    Use your own clinic’s domain name</li>
                                <li>Presents a professional image</li>
                                <li>Offers a seamless online experience to your clients</li>
                            </ul>
                        </div>
                    </div>

                </div>
        </section>
        <section class="report-sec pt-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="cont-box white-color text-center" data-aos="fade-down" data-aos-duration="1000">
                            <h3>DoctorGoLive </h3>
                            <span>Integrated Into the Schedule & Crystal Clear Reporting</span>


                        </div>
                    </div>

                </div>
                <div class="row mt-5 mb-5 no-gutters align-items-center justify-content-center">

                    <div class="col-md-4">
                        <div class="cont-box white-color" data-aos="fade-up" data-aos-duration="1000">
                            <h3>DoctorGoLive </h3>
                            Integrated Into the Schedule
                            <p><strong>A prettier, better designed way to invoice clients<br> and manage your clinic’s
                                    financials.</strong></p>
                            <ul>
                                <li>
                                    Use your own clinic’s domain name</li>
                                <li>Presents a professional image</li>
                                <li>Offers a seamless online experience to your clients</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <img src="{{ asset('frontend/assets/images/report-img.png') }}" class="img-fluid"
                            data-aos="fade-up" data-aos-duration="1000">
                    </div>

                </div>
        </section>
        <section class="people-sec pb-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="testimonials-clean">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="main-heading" data-aos="fade-down" data-aos-duration="1000">
                                            <h3 class="violet-color">What People Say!</h3>
                                            <span class="sub-heading">When buying DoctorGoLive you will get right in
                                                your hand a powerful tool to boost<br>
                                                ready-to-use snippets to start right away with your project.</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="owl-carousel owl-theme testi-carausal">
                                            <div class="item">
                                                <div class="box" data-aos="fade-down" data-aos-duration="1000">
                                                    <p class="description">Aenean tortor est, vulputate quis leo in,
                                                        vehicula rhoncus lacus. Praesent aliquam in tellus eu gravida.
                                                        Aliquam varius finibus est.</p>
                                                </div>
                                                <div class="author"><img class="rounded-circle"
                                                        src="{{ asset('frontend/assets/images/testimonial.png') }}">
                                                    <h5 class="name">Ben Johnson</h5>
                                                    <p class="title">CEO of Company Inc.</p>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="box">
                                                    <p class="description">Praesent aliquam in tellus eu gravida.
                                                        Aliquam varius finibus est, et interdum justo suscipit id.</p>
                                                </div>
                                                <div class="author"><img class="rounded-circle"
                                                        src="{{ asset('frontend/assets/images/testimonial.png') }}">
                                                    <h5 class="name">Carl Kent</h5>
                                                    <p class="title">Founder of Style Co.</p>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="box">
                                                    <p class="description">Aliquam varius finibus est, et interdum
                                                        justo suscipit. Vulputate quis leo in, vehicula rhoncus lacus.
                                                        Praesent aliquam in tellus eu.</p>
                                                </div>
                                                <div class="author"><img class="rounded-circle"
                                                        src="{{ asset('frontend/assets/images/testimonial.png') }}">
                                                    <h5 class="name">Emily Clark</h5>
                                                    <p class="title">Owner of Creative Ltd.</p>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="box" data-aos="fade-down" data-aos-duration="1000">
                                                    <p class="description">Aenean tortor est, vulputate quis leo in,
                                                        vehicula rhoncus lacus. Praesent aliquam in tellus eu gravida.
                                                        Aliquam varius finibus est.</p>
                                                </div>
                                                <div class="author"><img class="rounded-circle"
                                                        src="{{ asset('frontend/assets/images/testimonial.png') }}">
                                                    <h5 class="name">Ben Johnson</h5>
                                                    <p class="title">CEO of Company Inc.</p>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="box">
                                                    <p class="description">Praesent aliquam in tellus eu gravida.
                                                        Aliquam varius finibus est, et interdum justo suscipit id.</p>
                                                </div>
                                                <div class="author"><img class="rounded-circle"
                                                        src="{{ asset('frontend/assets/images/testimonial.png') }}">
                                                    <h5 class="name">Carl Kent</h5>
                                                    <p class="title">Founder of Style Co.</p>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="box">
                                                    <p class="description">Aliquam varius finibus est, et interdum
                                                        justo suscipit. Vulputate quis leo in, vehicula rhoncus lacus.
                                                        Praesent aliquam in tellus eu.</p>
                                                </div>
                                                <div class="author"><img class="rounded-circle"
                                                        src="{{ asset('frontend/assets/images/testimonial.png') }}">
                                                    <h5 class="name">Emily Clark</h5>
                                                    <p class="title">Owner of Creative Ltd.</p>
                                                </div>
                                            </div>
                                            <div class="item">
                                                <div class="box" data-aos="fade-down" data-aos-duration="1000">
                                                    <p class="description">Aenean tortor est, vulputate quis leo in,
                                                        vehicula rhoncus lacus. Praesent aliquam in tellus eu gravida.
                                                        Aliquam varius finibus est.</p>
                                                </div>
                                                <div class="author"><img class="rounded-circle"
                                                        src="{{ asset('frontend/assets/images/testimonial.png') }}">
                                                    <h5 class="name">Ben Johnson</h5>
                                                    <p class="title">CEO of Company Inc.</p>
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
        </section>
        <section class="map-sec">
            <img src="{{ asset('frontend/assets/images/map.png') }}" class="img-fluid">
        </section>

    </main>



    <p id="back-top">
        <a href="#top"><i class="fas fa-arrow-up"></i></a>
    </p>
    @include('frontend.layouts.base._footer')

    <script src="{{ asset('frontend/assets/js/owl.carousel.js') }}"></script>
    <script>
        $(function() {
            if ($(this).scrollTop() > 24) {
                $('.landing-menu').removeClass("transparent");
            } else {
                $('.landing-menu').addClass("transparent");
            }
            $(window).scroll(function() {
                if ($(this).scrollTop() > 24) {
                    $('.landing-menu').removeClass("transparent");
                } else {
                    $('.landing-menu').addClass("transparent");
                }
                if ($(this).scrollTop() > 100) {
                    $('#back-top').fadeIn();
                } else {
                    $('#back-top').fadeOut();
                }
            });

            // scroll body to 0px on click
            $('#back-top a').click(function() {
                $('body,html').animate({
                    scrollTop: 0
                }, 800);
                return false;
            });
        });
        jQuery(document).ready(function($) {
            $('.loop').owlCarousel({
                center: true,
                items: 2,
                loop: true,
                margin: 10,
                responsive: {
                    600: {
                        items: 4
                    }
                }
            });
            $('.testi-carausal').owlCarousel({
                loop: true,
                margin: 10,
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


        });
    </script>
</body>

</html>
