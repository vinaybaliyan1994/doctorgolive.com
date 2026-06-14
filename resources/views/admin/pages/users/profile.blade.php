@extends('admin.layouts.admin-layout')
{{-- Content --}}
@section('content')
    <div class="row justify-content-center mt-5">
        <div class="col-md-2 mb-3">
            <ul class="nav nav-pills flex-column mt-5 card" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="profile-tab"
                        href="{{ route('user.profile', auth()->user()->uuid) }}">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="contact-tab"
                        href="{{ route('user.changePassword', auth()->user()->uuid) }}">Change Password</a>
                </li>
            </ul>
        </div>
        <!-- /.col-md-4 -->
        <div class="col-md-10">
            <div class="row">
                <div class=" form-bg col-sm-9">
                    <h4 class="text-center mt-2">Update Profile </h4>

                    <div class="">
                        <div class="container mt-4">
                            <div class="text-center position-relative">
                                <button id="imageUpload" class="btn btn-primary position-absolute mt-2"
                                    title="upload profile image"><i class="fa fa-camera" aria-hidden="true"></i>
                                </button>
                                <img id="profile-img" class="img-circle"
                                    src="{{ asset(auth()->user()->profile ? 'profile/' . auth()->user()->profile : '/admin/assets/img/admin-avatar.png') }}">
                            </div>
                        </div>

                        {{-- <h5 class="font-strong m-b-10 m-t-10">{{ ucfirst(auth()->user()->name) }}</h5>
                        <div class="m-b-20 text-muted">{{ auth()->user()->user_name }}</div> --}}


                        <form method="POST" action="" class="actionForm needs-validation p-3" novalidate
                            enctype="multipart/form-data">
                            {{ csrf_field() }}

                            {{-- <h5 class="font-weight-bold">Edit Profile</h5> --}}
                            @if (auth()->user()->role_id == 3)
                                {{--  industry --}}
                                <div class="">
                                    <div class="row align-items-center">
                                        <div class="form-group col-md-6">
                                            <label for="name">Industry Name <span class="text-danger">*</span></label>

                                            <div>
                                                <input type="text" id="name" name="name"
                                                    value="{{ old('name') ?? $industry->name }}" class="form-control"
                                                    placeholder="Enter your Industry" required autocomplete="off">

                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="name">Officer Name <span class="text-danger">*</span></label>
                                            <div>
                                                <input type="text" id="nodal_officer_name" name="nodal_officer_name"
                                                    value="{{ old('nodal_officer_name') ?? $industry->nodal_officer_name }}"
                                                    class="form-control" placeholder="Enter Officer Name" required
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="name">Nodal Officer Designation <span
                                                    class="text-danger">*</span></label>
                                            <div>
                                                <input type="text" id="officer_name_designation"
                                                    name="officer_name_designation"
                                                    value="{{ old('officer_name_designation') ?? $industry->officer_name_designation }}"
                                                    class="form-control" placeholder="Enter Nodal Officer Designation"
                                                    autocomplete="off">
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="email">Nodal Officer Contact </label>
                                            <div>
                                                <input type="number" id="nodal_contact" name="nodal_contact"
                                                    value="{{ old('nodal_contact') ?? $industry->nodal_contact }}"
                                                    autocomplete="off" class="form-control"
                                                    placeholder="Enter  Officer Contact">
                                            </div>

                                        </div>
                                        {{-- <div class="form-group col-md-6">
                                            <label for="name">Alternate Nodal Officer Address <span class="text-danger">*</span></label>
                                            <div>
                                                <input type="text" id="alt_nodal_address" name="alt_nodal_address" value="{{ $industry->alt_nodal_address }}"
                                                    class="form-control" placeholder="Enter your Address" required autocomplete="off">

                                            </div>
                                        </div> --}}
                                        <div class="form-group col-md-6">
                                            <label for="name">Alternate Nodal Officer Name </label>
                                            <div>
                                                <input type="text" id="alt_officer_name" name="alt_officer_name"
                                                    value="{{ old('alt_officer_name') ?? $industry->alt_officer_name }}"
                                                    class="form-control" placeholder="Enter Alternate Nodal Officer Name"
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="name">Alternate Nodal Officer Designation </label>
                                            <div>
                                                <input type="text" id="alt_nodal_designation"
                                                    name="alt_nodal_designation"
                                                    value="{{ old('alt_nodal_designation') ?? $industry->alt_nodal_designation }}"
                                                    class="form-control"
                                                    placeholder="Enter Alternate Nodal Officer Designation"
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="email">Alternate Nodal Officer Email </label>
                                            <div>
                                                <input type="email" id="alt_email" name="alt_email"
                                                    value="{{ old('alt_email') ?? $industry->alt_email }}"
                                                    autocomplete="off" class="form-control" placeholder="Enter Email">
                                            </div>

                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="email">Alternate Nodal Officer Contact </label>
                                            <div>
                                                <input type="number" id="alternate_contact_details"
                                                    name="alternate_contact_details"
                                                    value="{{ old('alternate_contact_details') ?? $industry->alternate_contact_details }}"
                                                    autocomplete="off" class="form-control" placeholder="Enter contact">
                                            </div>

                                        </div>


                                        <div class="form-group col-md-6">
                                            <label for="email">Availability of In-House R&D </label>
                                            <div>
                                                <select name="availability_of_rd" id="availability_of_rd">
                                                    <option value="Yes"
                                                        {{ (old('availability_of_rd') ?? $industry->availability_of_rd) == 'Yes' ? 'selected' : '' }}>
                                                        Yes
                                                    </option>
                                                    <option value="No"
                                                        {{ (old('availability_of_rd') ?? $industry->availability_of_rd) == 'No' ? 'selected' : '' }}>
                                                        No
                                                    </option>

                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6" id="rd_details"
                                            style="display: {{ $industry->availability_of_rd == 'Yes' ? 'block' : 'none' }};">
                                            <label for="rd_details">Provide Details </label>
                                            <div>
                                                <textarea id="rd_details" name="rd_details" class="form-control" placeholder="Enter Provide Details"
                                                    autocomplete="off" rows="4">{{ old('rd_details') ?? $industry->rd_details }}</textarea>
                                            </div>
                                        </div>


                                        <div class="form-group col-md-6" id="infrastructure_available_div"
                                            style="display: {{ $industry->availability_of_rd == 'No' ? 'block' : 'none' }};">
                                            <label for="name">Infrastructure Available </label>
                                            <div>
                                                <input type="text" id="infrastructure_available"
                                                    name="infrastructure_available"
                                                    value="{{ old('infrastructure_available') ?? $industry->infrastructure_available }}"
                                                    class="form-control" placeholder="Enter Infrastructure Available"
                                                    autocomplete="off">

                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="product_portfolio">Product Portfolio </label>
                                            <div>
                                                <textarea id="product_portfolio" name="product_portfolio" autocomplete="off" class="form-control"
                                                    placeholder="Enter Technology Product Portfolio" rows="4">{{ old('product_portfolio') ?? $industry->product_portfolio }}</textarea>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="Future_R&D">Future R&D Requirements </label>
                                            <div>
                                                <textarea id="rd_requirement" name="rd_requirement" class="form-control" placeholder="Enter Future R&D Requirements"
                                                    autocomplete="off" rows="4">{{ old('rd_requirement') ?? $industry->rd_requirement }}</textarea>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="name">Website </label>
                                            <div>
                                                <input type="url" id="website" name="website"
                                                    value="{{ old('website') ?? $industry->website }}"
                                                    class="form-control" placeholder="Enter Url Exp : http://domain.com"
                                                    autocomplete="off">
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="name">Brochure Link </label>
                                            <div>
                                                <input type="url" id="brochure_link" name="brochure_link"
                                                    value="{{ old('brochure_link') ?? $industry->brochure_link }}"
                                                    class="form-control" placeholder="Enter brochure Url Exp : http://domain.com/path/name.pdf"
                                                    autocomplete="off">
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="filename" class="custom-label">Brochure Upload</label>
                                            <input type="file" id="filename" name="filename"
                                                class="form-control-file" accept=".pdf">
                                            <div id="file-error" class="text-danger"></div>
                                            @if (!empty($industry->brochure))
                                                <a target="_blank" href="{{ asset('storage/' . $industry->brochure) }}">
                                                    Download Broucher</a>
                                            @endif

                                        </div>
                                    </div>

                                </div>
                            @endif
                            @if (auth()->user()->role_id == 4)
                                {{--  academia --}}
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="name" class="custom-label">Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="name" name="name"
                                            value="{{ old('name') ?? $academia->name }}"
                                            class="form-control custom-input" placeholder="Enter User Name" required>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="research" class="custom-label">Area Of Research</label>
                                        <textarea type="text" id="research" name="research" class="form-control custom-input"
                                            placeholder="Enter your research">{{ old('research') ?? $academia->research }}</textarea>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="officer_name" class="custom-label">Nodal Officer Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="officer_name" name="officer_name"
                                            value="{{ old('nodal_officer_name') ?? $academia->nodal_officer_name }}"
                                            class="form-control custom-input" placeholder="Enter Nodal Officer Name"
                                            required>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="officer_name_designation" class="custom-label">Nodal Officer
                                            Designation
                                            <span class="text-danger">*</span></label>
                                        <input type="text" id="officer_name_designation"
                                            name="officer_name_designation"
                                            value="{{ old('officer_name_designation') ?? $academia->officer_name_designation }}"
                                            class="form-control custom-input" placeholder="Enter Designation" required>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="nodal_email" class="custom-label">Nodal Officer Email <span
                                                class="text-danger">*</span></label>
                                        <input type="email" id="nodal_email" name="nodal_email"
                                            value="{{ old('nodal_email') ?? $academia->nodal_email }}"
                                            class="form-control custom-input" placeholder="Enter Email" required>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="nodal_contact" class="custom-label">Nodal Officer Contact</label>
                                        <input type="number" id="nodal_contact" name="nodal_contact"
                                            value="{{ old('nodal_contact') ?? $academia->nodal_contact }}"
                                            class="form-control custom-input" placeholder="Enter Contact">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="alt_officer_name" class="custom-label">Alternate Nodal Officer
                                            Name</label>
                                        <input type="text" id="alt_officer_name" name="alt_officer_name"
                                            value="{{ old('alt_officer_name') ?? $academia->alt_officer_name }}"
                                            class="form-control custom-input" placeholder="Enter Alternate Name">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="alt_nodal_designation" class="custom-label">Alternate Nodal Officer
                                            Designation</label>
                                        <input type="text" id="alt_nodal_designation" name="alt_nodal_designation"
                                            value="{{ old('alt_nodal_designation') ?? $academia->alt_nodal_designation }}"
                                            class="form-control custom-input" placeholder="Enter Alternate Designation">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="alt_email" class="custom-label">Alternate Nodal Officer Email</label>
                                        <input type="email" id="alt_email" name="alt_email"
                                            value="{{ old('alt_email') ?? $academia->alt_email }}"
                                            class="form-control custom-input" placeholder="Enter Email">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="alt_number" class="custom-label">Alternate Nodal Officer
                                            Contact</label>
                                        <input type="number" id="alt_number" name="alt_number"
                                            value="{{ old('alt_number') ?? $academia->alt_number }}"
                                            class="form-control custom-input" placeholder="Enter Contact">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="tech_developed" class="custom-label">Technology Developed</label>
                                        <input type="text" id="tech_developed" name="tech_developed"
                                            value="{{ old('technology_development') ?? $academia->technology_development }}"
                                            class="form-control custom-input" placeholder="Enter Technology Developed">
                                    </div>


                                    <div class="form-group col-md-6">
                                        <label for="accre_status" class="custom-label">Accreditation Status <span
                                                class="text-danger">*</span></label>
                                        <select name="accre_status" id="accre_status"
                                            class="form-control custom-select py-2">
                                            <option value="yes"
                                                {{ $academia->accreditation_status == 'yes' ? 'selected' : '' }}>Yes
                                            </option>
                                            <option value="no"
                                                {{ $academia->accreditation_status == 'no' ? 'selected' : '' }}>
                                                No</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6" id="pro_details_div"
                                        style="{{ $academia->accreditation_status == 'yes' ? 'display: block;' : 'display: none;' }}">
                                        <label for="pro_details" class="custom-label">Provide Details <span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="pro_details" name="pro_details"
                                            value="{{ old('pro_details', $academia->accreditation_details) }}"
                                            class="form-control custom-input" placeholder="Enter Details"
                                            {{ $academia->accreditation_status == 'yes' ? 'required' : '' }}
                                            autocomplete="off">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="name">Website </label>
                                        <div>
                                            <input type="url" id="website" name="website"
                                                value="{{ old('website') ?? $academia->website }}"
                                                class="form-control" placeholder="Enter Url Exp : http://domain.com"
                                                autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="name">Brochure Link </label>
                                        <div>
                                            <input type="url" id="brochure_link" name="brochure_link"
                                                value="{{ old('brochure_link') ?? $academia->brochure_link }}"
                                                class="form-control" placeholder="Enter brochure Url Exp : http://domain.com/path/name.pdf"
                                                autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="filename" class="custom-label">Brochure Upload</label>
                                        <input type="file" id="filename" name="filename" class="form-control-file"
                                            accept=".pdf">
                                        <div id="file-error" class="text-danger"></div>

                                        @if (!empty($academia->brochure))
                                            <a target="_blank" href="{{ asset('storage/' . $academia->brochure) }}">
                                                Download Broucher</a>
                                        @endif
                                    </div>
                                </div>
                            @endif





                            <input type="file" id="file-input" style="display: none;">

                            <div class="col-md-12">
                                @if (auth()->user()->role_id != 3 and auth()->user()->role_id != 4)
                                    <h5 class="font-weight-bold">User Information</h5>
                                    <div class="row align-items-center">
                                        <div class="form-group col-md-12">
                                            <label>Name</label>
                                            <div><input type="text" name="name" value="{{ $details->name }}"
                                                    required="required" class="form-control"
                                                    placeholder="Enter User Name">
                                            </div>
                                        </div>
                                        <input type="hidden" name="profile_image" id="profile_image">
                                    </div>
                                @endif
                                <div class="row justify-content-center">
                                    <div class="">
                                        <label for=""></label>
                                        <button type="submit" class="btn btn-success">Update</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <!-- Modal -->
                        <div id="cropAvatarmodal" class="modal fade" tabindex="-1" role="dialog">
                            <div class="modal-dialog  modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Crop Image</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <img id="uploadedAvatar" src="" alt="Uploaded Image">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" id="crop" class="btn btn-primary">Crop</button>
                                        <button type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- Styles Section --}}
@section('styles')
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/cropperjs/cropper.min.css') }}" />
    <style>
        .img-result {
            width: 200px;
        }

        .cropper-container {
            margin: 0 auto 20px auto;
        }

        .img-container img {
            max-width: 100%;
        }

        #profile-img {
            cursor: pointer;
            width: 160px;
        }

        .custom-file-upload {
            width: 160px
        }

        .cropper-container.cropper-bg {
            width: 100% !important;
        }
    </style>
@endsection

{{-- Scripts Section --}}
@section('scripts')
    @if (auth()->user()->role_id == 4)
        <script>
            window.addEventListener('DOMContentLoaded', function() {
                var accreStatusSelect = document.getElementById('accre_status');
                var proDetailsDiv = document.getElementById('pro_details_div');
                var proDetailsInput = document.getElementById('pro_details');
                var filenameInput = document.getElementById('filename');
                var fileErrorDiv = document.getElementById('file-error');
                var academicEditForm = document.getElementById('academicEditForm');

                accreStatusSelect.addEventListener('change', function() {
                    if (accreStatusSelect.value === 'yes') {
                        proDetailsDiv.style.display = 'block';
                        proDetailsInput.required = true;
                    } else {
                        proDetailsDiv.style.display = 'none';
                        proDetailsInput.required = false;
                        proDetailsInput.value = ''; // Clear the input value if not required
                        proDetailsInput.classList.remove(
                            'is-invalid'); // Remove invalid class if previously added
                        proDetailsInput.nextElementSibling?.remove(); // Remove any error message
                    }
                });

                // Trigger the change event on page load to set the initial state
                accreStatusSelect.dispatchEvent(new Event('change'));


            });
        </script>
    @endif
    @if (auth()->user()->role_id == 3)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var inHouseSelect = document.getElementById('availability_of_rd');
                var proDetailsDiv = document.getElementById('rd_details');
                var infrastructureAvailableDiv = document.getElementById('infrastructure_available_div');
                var brochureLinkInput = document.getElementById('brochure_link');
                var brochureLinkErrorDiv = document.getElementById('brochure-link-error');

                inHouseSelect.addEventListener('change', function() {
                    if (inHouseSelect.value === 'Yes') {
                        proDetailsDiv.style.display = 'block';
                        infrastructureAvailableDiv.style.display = 'none';
                        document.getElementById('pro_details').required = true;
                        document.getElementById('infrastructure_available').required = false;
                    } else if (inHouseSelect.value === 'No') {
                        proDetailsDiv.style.display = 'none';
                        infrastructureAvailableDiv.style.display = 'block';
                        document.getElementById('infrastructure_available').required = true;
                        document.getElementById('pro_details').required = false;
                    } else {
                        proDetailsDiv.style.display = 'none';
                        infrastructureAvailableDiv.style.display = 'none';
                        document.getElementById('pro_details').required = false;
                        document.getElementById('infrastructure_available').required = false;
                    }
                });

                // Trigger the change event on page load to set the initial state
                inHouseSelect.dispatchEvent(new Event('change'));

                // Prevent special characters from being typed in text fields
                document.querySelectorAll('input[type="text"], textarea').forEach(function(input) {
                    input.addEventListener('input', function() {
                        if (/[^a-zA-Z0-9 ,.&-]/.test(this.value)) {
                            this.value = this.value.replace(/[^a-zA-Z0-9 ,.&-]/g, '');
                            if (!this.nextElementSibling || !this.nextElementSibling.classList.contains(
                                    'error-message')) {
                                this.classList.add('is-invalid');
                                this.insertAdjacentHTML('afterend',
                                    '<div class="error-message text-danger">Special characters are not allowed.</div>'
                                );
                            }
                        } else {
                            this.classList.remove('is-invalid');
                            if (this.nextElementSibling && this.nextElementSibling.classList.contains(
                                    'error-message')) {
                                this.nextElementSibling.remove();
                            }
                        }
                    });
                });

                // Validate mobile number length on input
                document.querySelectorAll('input[name="nodal_contact"], input[name="alternate_contact_details"]')
                    .forEach(function(
                        input) {
                        input.addEventListener('input', function() {
                            if (this.value.length > 10) {
                                this.classList.add('is-invalid');
                                if (!this.nextElementSibling || !this.nextElementSibling.classList.contains(
                                        'error-message')) {
                                    this.insertAdjacentHTML('afterend',
                                        '<div class="error-message text-danger">Mobile number must not exceed 10 digits.</div>'
                                    );
                                }
                            } else {
                                this.classList.remove('is-invalid');
                                if (this.nextElementSibling && this.nextElementSibling.classList.contains(
                                        'error-message')) {
                                    this.nextElementSibling.remove();
                                }
                            }
                        });
                    });

                // Validate URL
                brochureLinkInput.addEventListener('input', function() {
                    var value = this.value.trim();
                    var urlPattern = /^(https?:\/\/)?([\w\d\-]+\.)+[\w\d\-]+(\/[\w\d\-.,@?^=%&:\/~+#]*)?$/i;
                    if (value && !urlPattern.test(value)) {
                        brochureLinkErrorDiv.textContent = 'Please enter a valid URL.';
                        this.classList.add('is-invalid');
                    } else {
                        brochureLinkErrorDiv.textContent = '';
                        this.classList.remove('is-invalid');
                    }
                });

                // jQuery validation on form submission
                $('form.needs-validation').on('submit', function(event) {
                    var isValid = true;

                    // Clear previous error messages
                    $('.error-message').remove();
                    $('#brochure-link-error').text('');

                    // Validate each input field
                    $(this).find(
                            'input[type="text"], input[type="number"], input[type="email"], select, textarea')
                        .each(function() {
                            var $input = $(this);
                            var value = $input.val().trim();

                            if ($input.attr('required') && value === '') {
                                isValid = false;
                                $input.addClass('is-invalid');
                                $input.after(
                                    '<div class="error-message text-danger">This field is required.</div>'
                                );
                            } else {
                                $input.removeClass('is-invalid');
                            }

                            // Special character validation
                            if ($input.attr('type') !== 'email' && $input.attr('name') !==
                                'officer_name_designation' && /[^a-zA-Z0-9 ,.&-]/.test(value)) {
                                isValid = false;
                                $input.addClass('is-invalid');
                                $input.after(
                                    '<div class="error-message text-danger">Special characters are not allowed.</div>'
                                );
                            } else {
                                $input.removeClass('is-invalid');
                            }
                        });

                    // Validate mobile number
                    $('input[name="nodal_contact"], input[name="alt_number"]').each(function() {
                        var $input = $(this);
                        var value = $input.val().trim();

                        if (!/^\d{10}$/.test(value)) {
                            isValid = false;
                            $input.addClass('is-invalid');
                            $input.after(
                                '<div class="error-message text-danger">Mobile number must be exactly 10 digits.</div>'
                            );
                        } else {
                            $input.removeClass('is-invalid');
                        }
                    });

                    // Validate URL
                    var brochureLinkValue = brochureLinkInput.value.trim();
                    var urlPattern = /^(https?:\/\/)?([\w\d\-]+\.)+[\w\d\-]+(\/[\w\d\-.,@?^=%&:\/~+#]*)?$/i;
                    if (brochureLinkValue && !urlPattern.test(brochureLinkValue)) {
                        isValid = false;
                        brochureLinkErrorDiv.textContent = 'Please enter a valid URL.';
                        brochureLinkInput.classList.add('is-invalid');
                    }

                    if (!isValid) {
                        event.preventDefault();
                    }
                });

                // Remove validation error on input change
                $('input, select, textarea').on('change', function() {
                    $(this).removeClass('is-invalid');
                    $(this).next('.error-message').remove();
                });
            });
        </script>
    @endif
    <script>
        $(document).ready(function() {
            $('.toggle-password').click(function() {
                // Toggle the font awesome icons
                $(this).find('i').toggleClass('fa-eye fa-eye-slash');

                // Toggle the password field's type attribute
                var input = $('#password');
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                } else {
                    input.attr('type', 'password');
                }
            });
        });
    </script>
    <script src="{{ asset('admin/assets/vendors/cropperjs/cropper.min.js') }}"></script>
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            var profile_image = document.getElementById('profile_image');
            var avatar = document.getElementById('profile-img');
            var imageUpload = document.getElementById('imageUpload');
            var image = document.getElementById('uploadedAvatar');
            var input = document.getElementById('file-input');
            var cropBtn = document.getElementById('crop');

            var $modal = $('#cropAvatarmodal');
            var cropper;

            imageUpload.addEventListener('click', (e) => {
                input.click();
            });
            $('[data-toggle="tooltip"]').tooltip();

            input.addEventListener('change', function(e) {
                var files = e.target.files;
                var done = function(url) {
                    // input.value = '';
                    console.log(input.value)
                    image.src = url;
                    $modal.modal('show');
                };
                // var reader;
                // var file;
                // var url;

                if (files && files.length > 0) {
                    let file = files[0];

                    // done(URL.createObjectURL(file));
                    // if (URL) {
                    // }

                    // else if (FileReader) {
                    reader = new FileReader();
                    reader.onload = function(e) {
                        done(reader.result);
                    };
                    reader.readAsDataURL(file);
                    // }
                }
            });

            $modal.on('shown.bs.modal', function() {
                cropper = new Cropper(image, {
                    aspectRatio: 1,
                    viewMode: 3,
                });
            }).on('hidden.bs.modal', function() {
                cropper.destroy();
                cropper = null;
            });

            cropBtn.addEventListener('click', function() {
                // var initialAvatarURL;
                var canvas;

                $modal.modal('hide');

                if (cropper) {
                    canvas = cropper.getCroppedCanvas({
                        width: 160,
                        height: 160,
                    });
                    // initialAvatarURL = avatar.src;
                    avatar.src = canvas.toDataURL();
                    profile_image.value = canvas.toDataURL();
                }
            });

        });
    </script>
@endsection
