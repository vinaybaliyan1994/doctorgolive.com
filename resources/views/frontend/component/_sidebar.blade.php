<div class="latest-blog-sidebar sticky-side">
    <div class="inner-box">
        <form action="">
            <input type="search" placeholder="search" class="form-control">
            <i class="fa-solid fa-magnifying-glass"></i>
        </form>
    </div>
    <div class="inner-box latest-blogs">
        <div class="comman-title-box">
            <h2>latest blog</h2>
            <div class="decoration"></div>
        </div>
        @foreach (getPostData('blog')->orderBy('id', 'DESC')->take('5')->get() as $post)
            <div class="blog-links-box">
                <a href="{{ url('post', $post->slug) }}">
                    <span><i class="fa fa-clock"></i> {{ $post->created_at->format('d-M-Y') }}</span>
                    {{-- <div class="col-12 col-sm-4 col-md-4 col-lg-4 col-xl-4">
                                <img class="img-fluid w-100"
                                    src="{{ $post->thumbnail ? $post->thumbnail : url('images/thumbnail.jpg') }}"
                                    alt="{{ $post->title }}">
                            </div> --}}
                    <h4 class="h6">{{ $post->title }}</h4>
                </a>
            </div>
        @endforeach


        <a href="{{ url('blogs') }}" class="all-blog-btn">
            all blogs <i class="fa-solid fa-arrow-right-long"></i>
        </a>
    </div>

    {{-- <div class="inner-box blog-categories">
        <div class="comman-title-box">
            <h2>Our Categories</h2>
            <div class="decoration"></div>
        </div>
        <ul>
            @if (!empty($categories))
                @foreach ($categories as $Cat)
                    <li>
                        <a href="{{url('post-category/'.$Cat->slug) }}">{{ $Cat->title }}
                            <!-- count publice post bu status  -->
                            <span class="countDta">

                                {{ \App\Models\BLogPost::where('categories', 'LIKE', '%' . $Cat->id . '%')->where('status', 'publish')->count() }}
                            </span>
                        </a>
                    </li>
                @endforeach
            @endif

        </ul>
    </div> --}}
</div>
