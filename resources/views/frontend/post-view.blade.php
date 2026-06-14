@extends('frontend.layouts.default')

@section('title', $posts->title ?? 'Doctor Details')

@section('seo-header')
    <!-- meta data -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <link rel="pingback" href="/" />

    <meta name="description" content="{{ $posts->description }}" />
    <meta name="robots" content="follow, index, max-snippet:-1, max-video-preview:-1, max-image-preview:large" />
    <link rel="canonical" href="{{ url('') }}/post/{{ $posts->url }}" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="{{ $posts->title }}" />
    <meta property="og:description" content="{{ $posts->description }}" />
    <meta property="og:url" content="{{ url('') }}/post/{{ $posts->url }}" />
    <meta property="og:site_name" content="travelsuttarakhand" />
    <meta property="article:publisher" content="https://www.facebook.com/travelsuttarakhand" />
    <meta property="article:author" content="https://www.facebook.com/MunnaPatel" />


    <meta property="article:section" content="Make Money Online" />
    <meta property="og:updated_time" content="2020-10-21T13:33:21+05:30" />
    <meta property="og:image" content="{{ $posts->thumbnail ? $posts->thumbnail : url('images/thumbnail.jpg') }}" />
    <meta property="og:image:secure_url"
        content="{{ $posts->thumbnail ? $posts->thumbnail : url('images/thumbnail.jpg') }}" />
    <meta property="og:image:width" content="696" />
    <meta property="og:image:height" content="385" />
    <meta property="og:image:alt" content="{{ $posts->title }}" />
    <meta property="og:image:type" content="image/png" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $posts->title }}" />
    <meta name="twitter:description" content="{{ $posts->description }}" />
    <meta name="twitter:site" content="@travelsuttarakhand" />
    <meta name="twitter:creator" content="@prabhanjan92" />
    <meta name="twitter:image" content="{{ $posts->thumbnail ? $posts->thumbnail : url('images/thumbnail.jpg') }}" />

    <link rel='dns-prefetch' href='//fonts.googleapis.com' />
    <link href='https://fonts.gstatic.com' crossorigin rel='preconnect' />
    <!--other link-->
    {{-- <script src="https://unpkg.com/react@16.8.6/umd/react.production.min.js"></script>
    <script src="https://unpkg.com/react-dom@16.8.6/umd/react-dom.production.min.js"></script>
    <script src="{{ asset('vendor/laraberg/js/laraberg.js') }}"></script> --}}
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/blog/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/laraberg/css/laraberg.css') }}">

    <!-- css -->
@endsection
@section('content')

    <!-- banner panel start -->
    <section class="banner-image" style="background-image: url({{ asset('frontend/assets/images/leader-bg.jpg') }});">
        <div class="container">
            <div class="banner-box">
                <h1>blog details</h1>
                <ul>
                    <li><a href="javascript:void(0)"> Home > </a></li>
                    <li><a href="javascript:void(0)">{{ $posts->title }}</a></li>
                </ul>
            </div>
        </div>
    </section>
    <!-- banner panel end -->

    <!-- blog section start -->
    <section class="blog-details-panel">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 card pb-5">
                    <div class="contact">
                        <div class="side-social d-flex bd-highligh" data-aos="flip-right">
                            @if (!empty($media->facebook))
                                <a class="flex-fill bd-highligh" target="_blank" href="{{ $media->facebook }}">
                                    <img src="{{ asset('frontend/images/facebook.svg') }}" alt="facebook icon"
                                        class="img-fluid">
                                    Facebook
                                </a>
                            @endif
                            @if (!empty($media->linkedin))
                                <a class="flex-fill bd-highligh" target="_blank" href="{{ $media->linkedin }}">
                                    <img src="{{ asset('frontend/images/linkedin.svg') }}" alt="linkedin icon"
                                        class="img-fluid">
                                    linkedin
                                </a>
                            @endif
                            @if (!empty($media->instagram))
                                <a class="flex-fill bd-highligh" target="_blank" target="_blank"
                                    href="{{ $media->instagram }}">
                                    <img src="{{ asset('frontend/images/Instagram.svg') }}" alt="instagram icon"
                                        class="img-fluid">
                                    Instagram
                                </a>
                            @endif
                            @if (!empty($media->whats_app))
                                <a class="flex-fill bd-highligh" target="_blank"
                                    href="https://wa.me/{{ $media->whats_app }}">
                                    <img src="{{ asset('frontend/images/whatsapp.svg') }}" alt="facebook icon"
                                        class="img-fluid">
                                    What's App
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="blog-details-box">
                        <div class="img-box">
                            <img src="{{ $posts->thumbnail ? $posts->thumbnail : url('images/thumbnail.jpg') }}"
                                alt="{{ $posts->title }}" />
                            <h2>{{ $posts->title }}</h2>
                            <strong>Published : {{ $posts->created_at->format('d M Y') }}</strong>
                        </div>
                        <div class="content-boxs">

                            <div class="clear-fixed"></div>
                            {!! $posts->details !!}
                            <div class="clear-fixed"></div>

                        </div>
                    </div>
                    <div class="container">
                        <p class="f1-s-12 cl5 m-r-8 mt-4">
                            Category:
                            {{-- all category in foreachoop --}}
                            @if (!empty($posts->categories))
                                @foreach (explode(',', $posts->categories) as $postCat)
                                    {{-- get row by each category --}}
                                    @php
                                        $catData = \App\Models\BlogCategory::where('id', $postCat)->first();
                                    @endphp
                                    {{-- prient category --}}
                                    <a class="default-tag"
                                        href="{{ url('categories/' . $catData->slug) }}">{{ $catData->title }}</a>
                                @endforeach
                            @endif

                        </p>
                        <p class="f1-s-12 cl5 m-r-8">
                            Tags:
                            @if (!empty($posts->tags))
                                @foreach (explode(',', $posts->tags) as $tagid)
                                    {{-- get row by each tag --}}
                                    @php
                                        $tagdata = \App\Models\BlogTag::where('id', $tagid)->first();
                                    @endphp
                                    <span class="default-tag">{{ $tagdata->title }}</span>
                                @endforeach
                            @endif
                        </p>
                    </div>

                    <!-- Share -->
                    <div class="share-outer mt-5 d-flex">
                        <div class="share_div"><i class="fas fa-share"></i><span></span>
                            <h4>Share</h4>
                        </div>
                        <div class="social_icons">
                            <a class="social-button"
                                href="https://www.facebook.com/sharer/sharer.php?u={{ url('') }}/post/{{ $posts->slug }}">
                                <div class="facebook">
                                    <i class="fab fa-facebook"></i>
                                </div>
                            </a>
                            <a class="social-button"
                                href="https://www.linkedin.com/shareArticle?url={{ url('') }}/post/{{ $posts->slug }}">
                                <div class="linkedin">
                                    <i class="fab fa-linkedin-in"></i>
                                </div>
                            </a>
                            <a class="social-button"
                                href="https://twitter.com/intent/tweet?text=जीवन की वर्णमाला&amp;url={{ url('') }}/post/{{ $posts->slug }}">
                                <div class="twitter">
                                    <i class="fab fa-twitter"></i>
                                </div>
                            </a>
                            <a class="social-button"
                                href="https://wa.me/?text= 👉 Please share this website with your friends - {{ url('') }}/post/{{ $posts->slug }}">
                                <div class="whatsapp">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- comment  --}}
                    {{-- <div class="post-comment mt-5">
                        <div class="row">
                            <div class="col-sm-6 col-md-6 col-12 pb-4">
                                <h2>Comments</h2>
                                @foreach ($getcomments as $comment)
                                    <div class="d-flex ">
                                        <img src="{{ asset('frontend/images/avtar.png') }}" alt=""
                                            class="rounded-circle" width="40" height="40">
                                        <div class="ml-3">
                                            <h6>{{ $comment->name }}</h6>

                                            <p>{{ $comment->comment }} <i class="font-weight-bold"> -
                                                    {{ $comment->created_at->format('d M Y') }}</i></p>

                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-4 col-12 mt-4">
                                <!-- error alert  -->
                                @if ($errors->any())
                                    @foreach ($errors->all() as $error)
                                        <div class="alert alert-danger alert-dismissible fade show">
                                            {{ $error }}
                                        </div>
                                    @endforeach
                                @endif

                                <!-- success alert  -->
                                <form class="blog-comment" method="POST" id="algin-form"
                                    action="{{ url('comment') }}">
                                    <h4>Leave a comment</h4>
                                    @csrf

                                    <div class="forms-inputs mt-4">
                                        <span>Message*</span>
                                        <textarea name="comment" class="form-control" value="" rows="5" required=""></textarea>
                                    </div>
                                    <div class="forms-inputs mt-4">
                                        <span>Name*</span>
                                        <input type="text" name="name" class="form-control" value=""
                                            required="">
                                    </div>
                                    <div class="forms-inputs mt-4">
                                        <span>Email*</span>
                                        <input type="email" name="email" class="form-control" value=""
                                            required="">
                                    </div>
                                    <input type="hidden" name="id" value="  {{ $posts->id }}">
                                    <div class="form-group"> <button type="submit" id="post" class="btn">Post
                                            Comment</button> </div>
                                </form>
                                <!-- success alert  -->
                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session('success') }}
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div> --}}
                </div>
                <div class="col-lg-4">
                    @include('frontend.component._sidebar')
                </div>

            </div>
        </div>
    </section>
    <!-- blog section end -->


    <!-- body  -->


@endsection
{{-- Styles Section --}}
@section('styles')
    <!-- Additional styles if needed -->
@endsection

{{-- Scripts Section --}}
@section('scripts')
    <script>
        var popupSize = {
            width: 780,
            height: 550
        };

        $(document).on('click', '.social-button', function(e) {
            var verticalPos = Math.floor(($(window).width() - popupSize.width) / 2),
                horisontalPos = Math.floor(($(window).height() - popupSize.height) / 2);

            var popup = window.open($(this).prop('href'), 'social',
                'width=' + popupSize.width + ',height=' + popupSize.height +
                ',left=' + verticalPos + ',top=' + horisontalPos +
                ',location=0,menubar=0,toolbar=0,status=0,scrollbars=1,resizable=1');

            if (popup) {
                popup.focus();
                e.preventDefault();
            }

        });
    </script>
@endsection
