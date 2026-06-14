@foreach ($slider as $sliderIMG)
    <div class="col-sm-4 card  py-2" id="del{{ $sliderIMG->id }}">
        <div class="mt-2">
            <div class="galleryAlbum">
                <span class="btn btn-sm btn-danger text-light delete" id="{{ $sliderIMG->id }}"
                    data-url="{{ route('sliders.destroy', $sliderIMG->id) }}"><i class="fa fa-trash"></i></span>
                <a href="{{ asset('images/slider/') }}/{{ $sliderIMG->image }}" data-lightbox="roadtrip">
                    <img class="img-fluid" src="{{ asset('images/slider/') }}/{{ $sliderIMG->image }}" alt=""
                        title="">
                </a>
                <div class="activeSlide" id="{{ $sliderIMG->id }}">
                    @if ($sliderIMG->position == 1)
                        Activated
                    @else
                        De-Activate
                    @endif
                </div>
            </div>
        </div>
        <input type="text" data-url="{{ route('sliders.update', $sliderIMG->id) }}" data-column="title"
            class="form-control updateSlider" class="form-control" name="title" placeholder="heading"
            value="{{ $sliderIMG->title }}">
        <textarea name="text" id="" cols="4" rows="2" maxlength="1000" minlength="1000"
            placeholder="short description" data-url="{{ route('sliders.update', $sliderIMG->id) }}" data-column="text"
            class="form-control updateSlider">{{ $sliderIMG->text }}</textarea>
        <input type="url" name="url" data-url="{{ route('sliders.update', $sliderIMG->id) }}" data-column="url"
            class="form-control updateSlider" value="{{ $sliderIMG->url }}" placeholder="url">

    </div>
@endforeach
