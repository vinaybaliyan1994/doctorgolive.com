{{-- Extends layout --}}
@extends('frontend.layouts.default')
@section('title','Home')
@section('seo-header')
<title>Amazing Bali Doctor - Explore Beautiful Destinations</title>
<meta name="description" content="Discover Bali's beauty with our exclusive 5-day doctor package. Beaches, temples, and culture await!">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://example.com/doctors/amazing-bali">
<meta property="og:title" content="Amazing Bali Doctor - 5 Days of Adventure">
<meta property="og:description" content="Explore Bali's stunning beaches and rich culture with our all-inclusive package.">
<meta property="og:image" content="https://example.com/images/doctor-bali.jpg">
<meta property="og:url" content="https://example.com/doctors/amazing-bali">
<meta property="og:type" content="website">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Amazing Bali Doctor - 5 Days of Adventure">
<meta name="twitter:description" content="Book now and experience Bali's beauty. Exclusive deals available!">
<meta name="twitter:image" content="https://example.com/images/doctor-bali.jpg">
<link rel="sitemap" type="application/xml" title="Sitemap" href="https://example.com/sitemap.xml">
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [
            {
                "@type": "ListItem",
                "position": 1,
                "name": "Home",
                "item": "https://example.com"
            },
            {
                "@type": "ListItem",
                "position": 2,
                "name": "Doctors",
                "item": "https://example.com/doctors"
            },
            {
                "@type": "ListItem",
                "position": 3,
                "name": "Amazing Bali Doctor",
                "item": "https://example.com/doctors/amazing-bali"
            }
        ]
    }
    </script>
@endsection
{{-- Content --}}
@section('content')
    <!-- ===============  breadcrumb area start =============== -->
    <div class="breadcrumb breadcrumb-style-one">
        <div class="container">
            <div class="col-lg-12 text-center">
        <h2 class="breadcrumb-title">Thanks {{ $enquiry->name ?? ''}}</h2>
                <ul class="d-flex justify-content-center breadcrumb-items">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item active">Thanks</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- ===============  breadcrumb area end =============== -->

    <!-- ===============  Error Wrapper Start =============== -->
    <div class="contact-wrapper pt-100">
        <div class="container">
           <div class="row align-items-center justify-content-lg-center gy-5">
            <div class="col-lg-6">
                <div class="contatc-intro-figure">
                    <img src="frontend/assets/images/banner/contact-bg.png" alt="" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-5">

            </div>
           </div>
        </div>



    </div>
    <!-- ===============  Error Wrapper end =============== -->



  <!-- End Travel Community -->
@endsection

{{-- footer Section --}}
@section('styles')

@endsection
{{-- scripts Section --}}
@section('scripts')

@endsection
