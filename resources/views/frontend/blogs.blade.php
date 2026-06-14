@extends('frontend.layouts.default')
@section('title', 'Blogs')
@section('seo-header')

    <!-- meta data -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <!-- HTML Meta Tags -->
    <meta name="title" content="Home - Hotel Mitra Blog">
    <meta name="keywords" content="Keyword here">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="author" content="Munna Patel">
    <meta name="description" content="Hotel Mitra Blog">
    <!-- Schema.org markup for Google+ -->
    <meta itemprop="name" content="Hotel Mitra Blog">
    <meta itemprop="description" content="Hotel Mitra Blog">
    <meta itemprop="image" content="https://Hotelmitra.com/image.jpg">
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://Hotelmitra.com/">
    <meta property="og:title" content="Home - Hotel Mitra Blog">
    <meta property="og:image" content="https://Hotelmitra.com/image.jpg">
    <meta property="og:site_name" content="Hotel Mitra Blog">
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://www.Hotelmitra.com">
    <meta property="twitter:title" content="Home - Hotel Mitra Blog">
    <meta property="twitter:description" content="Hotel Mitra Blog">
    <meta property="twitter:image" content="https://Hotelmitra.com/image.jpg">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/css/style.css') }}">
    <!--other link-->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/assets/blog/css/main.css') }}">

@endsection
@section('content')

    <!-- banner panel start -->
    <section class="banner-image" style="background-image: url({{ asset('frontend/assets/images/leader-bg.jpg') }});">
        <div class="container">
            <div class="banner-box">
                <h1>blog list</h1>
                <ul>
                    <li><a href="javascript:void(0)"> Home > </a></li>
                    <li><a href="javascript:void(0)"> blog list</a></li>
                </ul>
            </div>
        </div>
    </section>
    <!-- banner panel end -->
    <!--Blog panel-->
    <section class="blog-panel">
        <div class="container">
            <div class="row">
                @php
                    $blogs = getPostData('blog')->orderBy('id', 'DESC')->paginate(6);
                @endphp
                @foreach ($blogs as $post)
                    <div class="col-md-6">
                        <div class="blog-card">
                            <div class="blog-img-box">
                                <a href="{{ url('post', $post->slug) }}">
                                    <img src="{{ $post->thumbnail ? $post->thumbnail : url('images/thumbnail.jpg') }}"
                                        alt="{{ $post->title }}" />
                                </a>
                            </div>
                            <div class="content">
                                @if (!empty($post->categories))
                                    @foreach (explode(',', $post->categories) as $key => $postCat)
                                        {{-- get row by each category --}}
                                        @if ($key == 0)
                                            @php
                                                $catData = \App\Models\BlogCategory::where('id', $postCat)->first();
                                            @endphp
                                            {{-- prient category --}}
                                            <a class="digital-marketing-btn"
                                                href="{{ url('post-category', $catData->slug) }}">{{ $catData->title }}</a>
                                        @endif
                                    @endforeach
                                @endif

                                <h2>
                                    <a href="{{ url('post', $post->slug) }}">
                                        {{ $post->title }}
                                    </a>
                                </h2>
                                <p>
                                    {{ $post->meta_description }}
                                </p>

                                <span>
                                    published : <span class="date">{{ $post->created_at->format('d-M-Y') }}</span>
                                </span>
                                <div class="view-box">
                                    <span><i class="fa fa-users"></i> {{ $post->views }} Views</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
            <div class="d-flex justify-content-center">{{ $blogs->links() }}</div>
        </div>
    </section>
    <!--Blog panel end-->
@endsection
@section('styles')

@endsection

{{-- Scripts Section --}}
@section('scripts')

@endsection
