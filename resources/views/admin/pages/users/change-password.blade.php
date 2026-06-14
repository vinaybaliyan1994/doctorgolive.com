@extends('admin.layouts.admin-layout')
{{-- Content --}}
@section('content')
    <div class="row justify-content-center mt-5">
        <div class="col-md-2 mb-3">
            <ul class="nav nav-pills flex-column mt-5 card" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.profile', auth()->user()->uuid) }}">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('user.changePassword', auth()->user()->uuid) }}">Change
                        Password</a>
                </li>
            </ul>
        </div>
        <!-- /.col-md-4 -->
        <div class="col-md-4">
            <div class="row ">
                <div class="ibox  py-4">
                    <h4 class="text-center">Change Password </h4>

                    <form method="POST" action="" class="actionForm w-100 needs-validation" novalidate>
                        {{ csrf_field() }}
                        <div class="col-lg-9 col-xl-12">
                            <h5 class="font-weight-bold">Password Information</h5>
                            <div class="row align-items-center">

                                <div class="form-group col-md-12">
                                    <div class="col-md-12">
                                        <label>Old Password</label>
                                        <input type="password" name="old_password" value="" required="required"
                                            value="{{ old('old_password') }}" class="form-control"
                                            placeholder="Enter User Name" required>
                                    </div>
                                </div>

                                <!-- Password input-->
                                <div class="form-group col-md-12">
                                    <label class="col-md-12 control-label" for="passwordinput">New Password
                                        <span id="popover-password-top" class="hide pull-right block-help"><i
                                                class="fa fa-info-circle text-danger" aria-hidden="true"></i> Enter a strong
                                            password</span>
                                    </label>
                                    <div class="col-md-12 input-group-icon right">
                                        <div class="input-icon toggle-password bg-info text-light"><i
                                                class="fa fa-eye-slash"></i>
                                        </div>
                                        <input id="password" name="password" value="{{ old('password') }}" type="password"
                                            placeholder="" class="form-control input-md" data-placement="bottom"
                                            data-toggle="popover" data-container="body" type="button" data-html="true"
                                            required>

                                    </div>
                                </div>

                                <!-- Password Confirmation input-->
                                <div class="form-group col-md-12">
                                    <label class="col-md-12 control-label" for="passwordinput">Confirm Password  <span
                                            id="popover-cpassword" class="hide pull-right block-help"><i
                                                class="fa fa-info-circle text-danger" aria-hidden="true"></i> Password don't
                                            match</span></label>
                                    <div class="col-md-12 input-group-icon right">
                                        <div class="input-icon toggle-password bg-info text-light"><i
                                                class="fa fa-eye-slash"></i>
                                        </div>
                                        <input id="confirm-password" name="password_confirmation"
                                            value="{{ old('password_confirmation') }}" type="password" placeholder=""
                                            class="form-control input-md" required>
                                    </div>
                                </div>

                                <div class="form-group d-flex justify-content-center w-100">
                                    <div class="">
                                        <label for=""></label>
                                        <button class="btn btn-success" id="submit-btn">Update</button>
                                    </div>
                                </div>

                                <div class="form-group col-md-12">
                                    <div class="col-md-12 input-group-icon right">
                                        <div id="popover-password">
                                            <p>Password Strength: <span id="result"> </span></p>
                                            <div class="progress">
                                                <div id="password-strength" class="progress-bar progress-bar-success"
                                                    role="progressbar" aria-valuenow="40" aria-valuemin="0"
                                                    aria-valuemax="100" style="width:0%">
                                                </div>
                                            </div>
                                            <ul class="list-unstyled">
                                                <li class=""><span class="low-upper-case"><i class="fa fa-file-text"
                                                            aria-hidden="true"></i></span>&nbsp; 1 lowercase &amp; 1
                                                    uppercase</li>
                                                <li class=""><span class="one-number"><i class="fa fa-file-text"
                                                            aria-hidden="true"></i></span> &nbsp;1 number (0-9)</li>
                                                <li class=""><span class="one-special-char"><i class="fa fa-file-text"
                                                            aria-hidden="true"></i></span> &nbsp;1 Special Character
                                                    (!@#$%^&*).</li>
                                                <li class=""><span class="eight-character"><i class="fa fa-file-text"
                                                            aria-hidden="true"></i></span>&nbsp; Atleast 8 Character</li>
                                                <li class=""><span class="eight-character-limit"><i
                                                            class="fa fa-file-text" aria-hidden="true"></i></span>&nbsp;
                                                    Limit 12 Character</li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- Styles Section --}}
@section('styles')
    <style>

        .progress {
            height: 5px;
        }

        .control-label {
            text-align: left !important;
            padding-bottom: 7px;
        }

        .block-help {
            font-weight: 300;
        }
        .fa-file-text {
            color: #edda39;
        }
        .hide{
            display: none;
        }
    </style>
@endsection

{{-- Scripts Section --}}
@section('scripts')
 <script>
    $(document).ready(function() {
        // Toggle password visibility
        $('.toggle-password').click(function() {
            $(this).find('i').toggleClass('fa-eye fa-eye-slash');
            var input = $(this).siblings('input');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
            } else {
                input.attr('type', 'password');
            }
        });

        // Handle password strength check on keyup and input events
        $('#password').on('input paste', function() {
            var password = $(this).val();
            checkStrength(password);
            if (checkStrength(password) === false) {
                $('#submit-btn').attr('disabled', true);
            }
        });

        // Confirm password match
        $('#confirm-password').blur(function() {
            if ($('#password').val() !== $('#confirm-password').val()) {
                $('#popover-cpassword').removeClass('hide');
                $('#submit-btn').attr('disabled', true);
            } else {
                $('#popover-cpassword').addClass('hide');
                $('#submit-btn').attr('disabled', false);
            }
        });

        function checkStrength(password) {
            var strength = 0;

            // If password contains both lower and uppercase characters, increase strength value
            if (password.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) {
                strength += 1;
                $('.low-upper-case').addClass('text-success');
                $('.low-upper-case i').removeClass('fa-file-text').addClass('fa-check');
                $('#popover-password-top').addClass('hide');
            } else {
                $('.low-upper-case').removeClass('text-success');
                $('.low-upper-case i').addClass('fa-file-text').removeClass('fa-check');
                $('#popover-password-top').removeClass('hide');
            }

            // If it has numbers and characters, increase strength value
            if (password.match(/([a-zA-Z])/) && password.match(/([0-9])/)) {
                strength += 1;
                $('.one-number').addClass('text-success');
                $('.one-number i').removeClass('fa-file-text').addClass('fa-check');
                $('#popover-password-top').addClass('hide');
            } else {
                $('.one-number').removeClass('text-success');
                $('.one-number i').addClass('fa-file-text').removeClass('fa-check');
                $('#popover-password-top').removeClass('hide');
            }

            // If it has one special character, increase strength value
            if (password.match(/([!,%,&,@,#,$,^,*,?,_,~])/)) {
                strength += 1;
                $('.one-special-char').addClass('text-success');
                $('.one-special-char i').removeClass('fa-file-text').addClass('fa-check');
                $('#popover-password-top').addClass('hide');
            } else {
                $('.one-special-char').removeClass('text-success');
                $('.one-special-char i').addClass('fa-file-text').removeClass('fa-check');
                $('#popover-password-top').removeClass('hide');
            }

            // Check for length
            if (password.length > 7) {
                strength += 1;
                $('.eight-character').addClass('text-success');
                $('.eight-character i').removeClass('fa-file-text').addClass('fa-check');
                $('#popover-password-top').addClass('hide');
            } else {
                $('.eight-character').removeClass('text-success');
                $('.eight-character i').addClass('fa-file-text').removeClass('fa-check');
                $('#popover-password-top').removeClass('hide');
            }

            // Check length between 8 and 12
            if ((password.length < 12) && (password.length > 7)) {
                strength += 1;
                $('.eight-character-limit').addClass('text-success');
                $('.eight-character-limit i').removeClass('fa-file-text').addClass('fa-check');
                $('#popover-password-top').addClass('hide');
            } else {
                $('.eight-character-limit').removeClass('text-success');
                $('.eight-character-limit i').addClass('fa-file-text').removeClass('fa-check');
                $('#popover-password-top').removeClass('hide');
            }

            // Update strength indicator
            if (strength < 2) {
                $('#result').removeClass();
                $('#password-strength').addClass('progress-bar-danger');
                $('#result').addClass('text-danger').text('Very Weak');
                $('#password-strength').css('width', '10%');
            } else if (strength === 2) {
                $('#result').addClass('good');
                $('#password-strength').removeClass('progress-bar-danger');
                $('#password-strength').addClass('progress-bar-warning');
                $('#result').addClass('text-warning').text('Weak');
                $('#password-strength').css('width', '60%');
                return 'Weak';
            } else if (strength >= 4) {
                $('#result').removeClass();
                $('#result').addClass('strong');
                $('#password-strength').removeClass('progress-bar-warning');
                $('#password-strength').addClass('progress-bar-success');
                $('#result').addClass('text-success').text('Strong');
                $('#password-strength').css('width', '100%');
                return 'Strong';
            }
        }
    });
</script>

@endsection
