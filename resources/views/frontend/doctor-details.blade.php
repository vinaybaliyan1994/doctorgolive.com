{{-- Extends layout --}}
@extends('frontend.layouts.default')

@section('title', $doctor->meta_title ?? ($doctor->title ?? 'Doctor Details'))

@section('seo-header')
    <title>{{ $doctor->meta_title ?? ($doctor->title ?? 'Doctor Details') }}</title>
    <meta name="description"
        content="{{ $doctor->meta_description ?? 'Consult with ' . $doctor->title ?? '' . ', a renowned ' . $doctor->category->title . ' at ' . $doctor->hospital_name . '.' }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <meta name="keywords" content="{{ implode(', ', json_decode($doctor->meta_keyword, true) ?? []) }}">
    <link rel="canonical" href="{{ url('doctor-details/' . $doctor->slug) }}">
    <meta property="og:title" content="{{ $doctor->meta_title ?? $doctor->title ?? '' }}">
    <meta property="og:description"
        content="{{ $doctor->meta_description ?? 'Consult with ' . $doctor->title ?? '' . ', a renowned ' . $doctor->category->title . ' at ' . $doctor->hospital_name . '.' }}">
    <meta property="og:image"
        content="{{ asset(json_decode($doctor->images, true)[0][1] ?? 'frontend/assets/images/doc-prof-1.png') }}">
    <meta property="og:url" content="{{ url('doctor-details/' . $doctor->slug) }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $doctor->meta_title ?? $doctor->title ?? '' }}">
    <meta name="twitter:description"
        content="{{ $doctor->meta_description ?? 'Consult with ' . $doctor->title ?? '' . ', a renowned ' . $doctor->category->title . ' at ' . $doctor->hospital_name . '.' }}">
    <meta name="twitter:image"
        content="{{ asset(json_decode($doctor->images, true)[0][1] ?? 'frontend/assets/images/doc-prof-1.png') }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('sitemap.xml') }}">

    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/style.css') }}">
    <link href="{{ asset('frontend/assets/css/select2.min.css') }}" rel="stylesheet" />

@endsection

{{-- Content --}}
@section('content')
    <main id="main-content">
        <div class="talk-expert" data-aos="fade-left">
            <a href="#"><img src="{{ asset('frontend/assets/images/talk-expert.png') }}" class="img-fluid"
                    alt="Talk to Expert"></a>
        </div>

        <section class="doctor-details-section">
            <div class="container">
                @php
                    $images = json_decode($doctor->images, true) ?? [];
                @endphp
                <div class="doctor-card row">
                    <!-- Doctor Image and Basic Info -->
                    <div class="col-md-4 text-center">
                        <img src="{{ asset(!empty($images) ? $images[0][1] : 'frontend/assets/images/doc-prof-1.png') }}"
                            class="doctor-img img-fluid mb-3" alt="{{ $doctor->title ?? '' }}">
                        <div class="contact-info">
                            <p><strong>Qualification:</strong> {{ $doctor->qualification ?? '' }}</p>
                            <p><strong>Language:</strong> {{ $doctor->language ?? '' }}</p>
                            <p><strong>Website:</strong> <a href="{{ $doctor->website }}"
                                    target="_blank">{{ $doctor->website }}</a></p>
                        </div>
                        <button class="btn btn-book mt-3" data-toggle="modal" data-target="#appointmentModal">Book
                            Appointment</button>
                    </div>

                    <!-- Doctor Details -->
                    <div class="col-md-8 doctor-info">
                        <h2 class="h4">{{ $doctor->title ?? '' }}</h2>
                        <p><strong>Speciality:</strong> {{ $doctor->category->title ?? '' }}</p>
                        <p><strong>Hospital:</strong> {{ $doctor->hospital_name ?? '' }}</p>
                        <p><strong>Location:</strong> {{ $doctor->location->title ?? '' }}, {{ $doctor->city ?? '' }},
                            {{ $doctor->state ?? '' }} - {{ $doctor->pincode ?? '' }}</p>
                        <p><strong>Address:</strong> {{ $doctor->address ?? '' }}</p>
                        <p><strong>Experience:</strong> {{ $doctor->experience ?? '' }}+ Years</p>
                        <p><strong>Consultation Fee:</strong> ₹ {{ $doctor->amount ?? '' }}</p>
                        <div class="verify mt-2">
                            <span><img src="{{ asset('frontend/assets/images/verified.png') }}" alt="Verified"></span>
                            <span class="g-rating"><img src="{{ asset('frontend/assets/images/google-rating.png') }}"
                                    alt="Google Rating"></span>
                        </div>

                        <!-- Availability -->
                        <div class="availability">
                            <p><strong>Availability:</strong></p>
                            <span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span><span>S</span>
                            <p class="mt-2"><span class="orange-color">Today</span> 17:00 PM - 19:00 PM</p>
                        </div>

                        <!-- Doctor Details Accordion -->
                        <div class="accordion mt-4" id="doctor-detail-accordion">
                            {!! $doctor->details !!}
                        </div>
                    </div>
                </div>

                <!-- Appointment Modal -->
                <div class="modal fade" id="appointmentModal" tabindex="-1" role="dialog"
                    aria-labelledby="appointmentModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="modal-title" id="appointmentModalLabel">Book Appointment with
                                    {{ $doctor->title ?? '' }}</h6>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form id="appointment-form">
                                    @csrf
                                    <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="name" name="name"
                                            placeholder="Full Name" required>
                                        <span class="error" id="name-error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="Email" required>
                                        <span class="error" id="email-error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input type="tel" class="form-control" id="phone" name="phone"
                                            placeholder="Phone" required>
                                        <span class="error" id="phone-error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input type="date" class="form-control" id="appointment_date"
                                            placeholder="Preferred Date" name="appointment_date" required
                                            min="{{ date('Y-m-d') }}">
                                        <span class="error" id="appointment_date-error"></span>
                                    </div>
                                    <div class="form-group">
                                        <input type="time" class="form-control" id="appointment_time"
                                            placeholder="Preferred Time" name="appointment_time" required>
                                        <span class="error" id="appointment_time-error"></span>
                                    </div>
                                    <div class="form-group">
                                        <textarea class="form-control" id="message" name="message" rows="4"
                                            placeholder="Additional Message (Optional)"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-book">Submit Appointment</button>
                                </form>
                                <div id="form-message" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

{{-- Styles Section --}}
@section('styles')
    <style>
        .doctor-details-section {
            padding: 50px 0;
            background-color: #f8f9fa;
        }

        .doctor-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .doctor-img {
            max-width: 200px;
            border-radius: 10px;
        }

        .doctor-info h2 {
            color: #ff6200;
            font-weight: 700;
        }

        .doctor-info p {
            margin-bottom: 10px;
        }

        .contact-info {
            background: #e9ecef;
            padding: 15px;
            border-radius: 5px;
        }

        .availability {
            margin-top: 20px;
        }

        .availability span {
            display: inline-block;
            margin-right: 5px;
            padding: 5px 10px;
            background: #dee2e6;
            border-radius: 5px;
        }

        .accordion .card {
            border: none;
            margin-bottom: 10px;
        }

        .accordion .card-header {
            background: #f8f9fa;
            padding: 10px;
        }

        .accordion .card-header h5 {
            margin: 0;
            font-size: 1.2rem;
        }

        .accordion .card-body {
            padding: 15px;
        }

        .btn-book {
            background: #ff6200;
            color: white;
            font-weight: 600;
        }

        .btn-book:hover {
            background: #e55a00;
        }

        .talk-expert {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }

        #appointment-form .error {
            color: red;
            font-size: 0.9rem;
        }

        .modal-content {
            border-radius: 10px;
        }

        .form-group {
            margin-bottom: 0.5rem;
        }
    </style>
@endsection

{{-- Scripts Section --}}
@section('scripts')
    <!-- Bootstrap 4 JS and dependencies -->
    <script src="{{ asset('frontend/assets/js/select2.min.js') }}"></script>
    <!-- Initialize AOS if used -->
    <script>
        AOS.init();

        // Client-side form validation and AJAX submission
        $(document).ready(function() {
            $('#appointment-form').on('submit', function(e) {
                e.preventDefault();
                $('#form-message').html('');

                // Clear previous errors
                $('.error').html('');

                // Basic client-side validation
                let isValid = true;
                const name = $('#name').val().trim();
                const email = $('#email').val().trim();
                const phone = $('#phone').val().trim();
                const appointment_date = $('#appointment_date').val();
                const appointment_time = $('#appointment_time').val();

                if (!name) {
                    $('#name-error').html('Name is required.');
                    isValid = false;
                }
                if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    $('#email-error').html('Valid email is required.');
                    isValid = false;
                }
                if (!phone || !/^\d{10}$/.test(phone)) {
                    $('#phone-error').html('Valid 10-digit phone number is required.');
                    isValid = false;
                }
                if (!appointment_date) {
                    $('#appointment_date-error').html('Date is required.');
                    isValid = false;
                }
                if (!appointment_time) {
                    $('#appointment_time-error').html('Time is required.');
                    isValid = false;
                }

                if (!isValid) return;

                // AJAX submission
                $.ajax({
                    url: '{{ route('book.appointment') }}',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#form-message').html(
                                '<div class="alert alert-success">Appointment booked successfully! We will contact you soon.</div>'
                            );
                            $('#appointment-form')[0].reset();
                            setTimeout(() => $('#appointmentModal').modal('hide'), 2000);
                        } else {
                            $('#form-message').html('<div class="alert alert-danger">Error: ' +
                                response.message + '</div>');
                        }
                    },
                    error: function(xhr) {
                        $('#form-message').html(
                            '<div class="alert alert-danger">An error occurred. Please try again.</div>'
                        );
                    }
                });
            });
        });
    </script>
@endsection
