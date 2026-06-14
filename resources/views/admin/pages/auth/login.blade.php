@extends('admin.layouts.default')

@section('content')
    <div class="content"> 
        <div class="login-screen row justify-content-center no-gutters">
            <div class="card login-lft-1 h-100 col-md-12">
                <div class="login-outer px-2 mt-5">
                    <!-- Combined Form -->
                    <form id="auth-form" class="actionForm needs-validation" method="post" novalidate>
                        @csrf
                        <div class="text-center">
                            <h1 class="font-weight-bold">{{ env('APP_NAME') }}</h1>
                        </div>

                        <!-- Login Section -->
                        <div id="auth-login">
                            <div class="form-group">
                                <button type="button" id="toggle-login-type" class="btn btn-primary">Use Username
                                    Instead</button>
                            </div>
                            <div class="form-group">
                                <div class="input-group-icon">
                                    <div id="loginIcon"><i class="fa fa-envelope input-icon"></i></div>
                                    <input id="login" type="email" class="form-control" name="login"
                                        placeholder="Email Address*"
                                        pattern="^(\d+|[a-zA-Z0-9]+@[a-zA-Z0-9]+\.[a-zA-Z]{2,})$" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="input-group-icon">
                                    <i class="fa fa-eye-slash toggle-password input-icon"></i>
                                    <input id="password" type="password" class="form-control" name="password"
                                        placeholder="Password" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="d-flex align-items-center">
                                    <img id="captcha-img" src="{{ route('captcha', ['config' => 'math']) }}" alt="CAPTCHA"
                                        class="custom-img">
                                    <button type="button" class="btn btn-secondary px-4"
                                        onclick="refreshCaptcha()">Reload</button>
                                </div>
                                <input id="captcha" type="text" class="form-control mt-3" placeholder="Enter Captcha"
                                    name="captcha" required>
                            </div>
                        </div>

                        <!-- OTP Section -->
                        <div class="form-group d-none" id="otp-input">
                            <input id="otp" type="text" class="form-control" name="otp"
                                placeholder="Enter OTP">
                        </div>

                        <!-- Timer -->
                        <div class="text-right">
                            <span id="timing"></span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-group">
                            <button type="button" id="get-otp-btn" class="btn btn-info btn-block">Get OTP</button>
                            <button type="button" id="resend-otp-btn" class="btn btn-info btn-block"
                                style="display: none;">Resend OTP</button>
                            <button type="button" id="login-btn" class="btn btn-info btn-block d-none">Login</button>
                        </div>
                    </form>


                    <div class="social-auth-hr"></div>


                    @if (Route::has('password.request'))
                        <a class="btn btn-link text-light" href="{{ route('password.request') }}">
                            {{ __('Forgot Your Password?') }}
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
    <div id="particles-js"></div>
    <div class="bg-silver-300"></div>
@endsection
@section('styles')
    <style>
        .toggle-password {
            cursor: pointer;
        }

        #password[type="password"] {
            -webkit-text-security: disc;
            text-security: disc;
        }

        body {
            background-image: url('public//admin/assets/img/bg-d.jpg');
            background-size: cover;
        }

        .input-group-icon input {
            padding-left: 40px;
            padding-right: 10px;
            width: 100%;
            height: 40px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
            color: #180646;
        }

        .input-group-icon .input-icon {
            color: #084e8b;
            font-size: 20px;
        }

        .input-group-icon input:focus {
            border-color: #003366;
            /* Focus border */
            outline: none;
        }

        .toggle-password {
            right: 10px;
            cursor: pointer;
            color: #888;
        }

        .btn-group {
            display: flex;
            align-items: center;
        }

        #captcha-group img {
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn {
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 5px;
            padding: 10px;
            text-align: center;
        }
        .login-screen{
            position: relative;
            z-index: 9;
        }
    </style>
    <style>
        #particles-js {
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: 50% 50%;
            position: fixed;
            top: 0px;
            z-index: 1;
        }

        /* Style for password toggle icon */
        .toggle-password {
            cursor: pointer;
        }

        /* Hide password by default */
        #password[type="password"] {
            -webkit-text-security: disc;
            text-security: disc;
        }
    </style>
@endsection

@section('scripts')
    <script src="{{ asset('admin/assets/js/custom.js') }}" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleButton = document.getElementById('toggle-login-type');
            const loginInput = document.getElementById('login');
            const loginIcon = document.getElementById('loginIcon');
            if (toggleButton) {
                toggleButton.addEventListener('click', function() {
                    if (loginInput.type === 'text') {
                        loginInput.type = 'email';
                        loginInput.placeholder = 'Email Address*';
                        toggleButton.textContent = 'Use Username Instead';
                        loginIcon.innerHTML = '<i class="fa fa-envelope input-icon"></i>';
                    } else {
                        loginInput.type = 'text';
                        loginInput.placeholder = 'Username/Login-ID*';
                        toggleButton.textContent = 'Use Email Instead';
                        loginIcon.innerHTML = '<i class="fa fa-user input-icon"></i>';
                    }
                });
            }
        });
    </script>
    <script>
        const captchaUrl = `{{ route('captcha', ['config' => 'math']) }}`;

        function refreshCaptcha() {
            const captchaImg = document.getElementById('captcha-img');
            captchaImg.src = `${captchaUrl}?${new Date().getTime()}`;
        }



        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = '{{ csrf_token() }}';
            let otpTimer = null;
            // Get OTP button click
            document.getElementById('get-otp-btn').addEventListener('click', function() {
                handleOTPRequest("{{ route('get-otp') }}", 'POST');
            });

            // Resend OTP button click
            document.getElementById('resend-otp-btn').addEventListener('click', function() {
                handleOTPRequest("{{ route('resendOTP') }}", 'POST');
            });

            // Login button click
            document.getElementById('login-btn').addEventListener('click', function(event) {
                const otp = document.getElementById('otp').value.trim();
                if (!/^\d{6}$/.test(otp)) {
                    triggerAlert('The OTP must be exactly 6 digits.', 'error');
                    event.preventDefault();
                    return false;
                }

                const form = document.getElementById('auth-form');
                form.action = "{{ route('login') }}";
                form.submit();
            });

            // Toggle password visibility
            document.querySelector('.toggle-password').addEventListener('click', function() {
                const input = document.getElementById('password');
                const icon = this.querySelector('i');
                input.type = input.type === 'password' ? 'text' : 'password';
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });

            // Refresh CAPTCHA
            document.getElementById('captcha-img').addEventListener('click', refreshCaptcha);


            function handleOTPRequest(url, method) {
                const form = document.getElementById('auth-form');
                const login = document.getElementById('login').value;
                const password = document.getElementById('password').value;


                const formData = new FormData(form);

                fetch(url, {
                        method: method,
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            triggerAlert(data.message, 'success');
                            toggleOTPFields(true);
                            startOTPTimer();
                        } else {
                            triggerAlert(data.message, 'error');
                            refreshCaptcha();
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }

            function toggleOTPFields(showOTP) {
                document.getElementById('auth-login').classList.toggle('d-none', showOTP);
                document.getElementById('get-otp-btn').classList.toggle('d-none', showOTP);
                document.getElementById('otp-input').classList.toggle('d-block', showOTP);
                document.getElementById('login-btn').classList.toggle('d-none', !showOTP);
                document.getElementById('resend-otp-btn').style.display = showOTP ? 'none' : 'block';
            }

            function startOTPTimer() {
                clearInterval(otpTimer);
                let countdown = 30;

                document.getElementById('timing').textContent = `OTP time: ${countdown} seconds`;

                otpTimer = setInterval(() => {
                    countdown -= 1;
                    if (countdown <= 0) {
                        clearInterval(otpTimer);
                        document.getElementById('timing').textContent = '';
                        document.getElementById('resend-otp-btn').style.display = 'block';
                    } else {
                        document.getElementById('timing').textContent = `OTP time: ${countdown} seconds`;
                    }
                }, 1000);
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Function to generate a random color
            function getRandomColor() {
                const r = Math.floor(Math.random() * 180); // Red component: 0-255
                const g = Math.floor(Math.random() * 180); // Green component: 0-255
                const b = Math.floor(Math.random() * 180); // Blue component: 0-255
                return {
                    r,
                    g,
                    b
                };
            }

            // Function to adjust a color by a small random amount
            function adjustColor(color, amount) {
                const r = Math.min(255, Math.max(0, color.r + Math.floor(Math.random() * (amount * 2 + 1)) -
                    amount));
                const g = Math.min(255, Math.max(0, color.g + Math.floor(Math.random() * (amount * 2 + 1)) -
                    amount));
                const b = Math.min(255, Math.max(0, color.b + Math.floor(Math.random() * (amount * 2 + 1)) -
                    amount));
                return `rgb(${r}, ${g}, ${b})`;
            }

            // Generate a random color for the first element
            const baseColor = getRandomColor();
            const randomColor1 = `rgb(${baseColor.r}, ${baseColor.g}, ${baseColor.b})`;

            // Adjust the base color slightly for the second element
            const randomColor2 = adjustColor(baseColor,
                30); // Change the '30' to control how different the colors are

            // Select the elements
            const element = document.querySelector('.bg-silver-300');
            const element2 = document.querySelector('.login-screen .card');

            // Apply the background colors to the elements if they exist
            if (element) {
                element.style.setProperty('background-color', randomColor1, 'important');
            }

            if (element2) {
                element2.style.setProperty('background-color', randomColor2, 'important');
            }
        });
    </script>

    <script>
        $.getScript("{{ asset('admin/assets/js/particles.min.js') }}", function() {
            particlesJS('particles-js', {
                "particles": {
                    "number": {
                        "value": 100,
                        "density": {
                            "enable": true,
                            "value_area": 500
                        }
                    },
                    "color": {
                        "value": "#ffffff"
                    },
                    "shape": {
                        "type": "circle",
                        "stroke": {
                            "width": 0,
                            "color": "#000000"
                        },
                        "polygon": {
                            "nb_sides": 5
                        },
                        "image": {
                            "width": 100,
                            "height": 100
                        }
                    },
                    "opacity": {
                        "value": 0.5,
                        "random": false,
                        "anim": {
                            "enable": false,
                            "speed": 1,
                            "opacity_min": 0.1,
                            "sync": false
                        }
                    },
                    "size": {
                        "value": 5,
                        "random": true,
                        "anim": {
                            "enable": false,
                            "speed": 40,
                            "size_min": 0.1,
                            "sync": false
                        }
                    },
                    "line_linked": {
                        "enable": true,
                        "distance": 150,
                        "color": "#ffffff",
                        "opacity": 0.4,
                        "width": 1
                    },
                    "move": {
                        "enable": true,
                        "speed": 6,
                        "direction": "none",
                        "random": false,
                        "straight": false,
                        "out_mode": "out",
                        "attract": {
                            "enable": false,
                            "rotateX": 600,
                            "rotateY": 1200
                        }
                    }
                },
                "interactivity": {
                    "detect_on": "canvas",
                    "events": {
                        "onhover": {
                            "enable": true,
                            "mode": "repulse"
                        },
                        "onclick": {
                            "enable": true,
                            "mode": "push"
                        },
                        "resize": true
                    },
                    "modes": {
                        "grab": {
                            "distance": 400,
                            "line_linked": {
                                "opacity": 1
                            }
                        },
                        "bubble": {
                            "distance": 400,
                            "size": 40,
                            "duration": 2,
                            "opacity": 8,
                            "speed": 3
                        },
                        "repulse": {
                            "distance": 100
                        },
                        "push": {
                            "particles_nb": 4
                        },
                        "remove": {
                            "particles_nb": 2
                        }
                    }
                },
                "retina_detect": true,
                "config_demo": {
                    "hide_card": false,
                    "background_color": "#b61924",
                    "background_image": "",
                    "background_position": "50% 50%",
                    "background_repeat": "no-repeat",
                    "background_size": "cover"
                }
            });

        });
    </script>
@endsection
