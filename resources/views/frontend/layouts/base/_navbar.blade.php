    <header>
        <div class="header-top">
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col">
                        <span class="top-number"><i class="fa fa-phone" aria-hidden="true"></i> +91 9891681122</span>
                    </div>
                    <div class="col-auto">
                        <ul class="top-nav">
                            {{-- <li class="new"><a href="#">New</a></li> --}}
                            <li><a href="{{url('why-doctor-golive')}}">BOOK A DEMO</a></li>
                            {{-- <li><a href="#">Contact</a></li>
                            <li><a href="#">Support</a></li> --}}
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bottom">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-light navbar-right main-menu"
                    style="background-color:none!important">
                    <div class="container">

                        <div class="header-brand">
                            <a href="{{url('/')}}" title="Doctor Logo"><img src="{{ asset('frontend/assets/images/logo-new.png') }}" alt="Doctor Logo"></a>
                        </div>
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarNavDropdown">

                            <ul class="top-nav navbar-nav ml-auto">
                                <li><a href="{{url('doctors')}}">Doctors</a></li>
                                {{-- <li><a href="#">Solutions</a></li> --}}
                                {{-- <li><a href="#">Why DoctorGoLive</a></li> --}}
                                <li><a href="{{url('blogs')}}">Blogs</a></li>
                                {{-- <li><a href="#">Pricing</a></li> --}}
                                <li class="new"><a href="#">SCHEDULE A FREE DEMO</a></li>
                                {{-- <li><a href="#">Login</a></li> --}}
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </header>
