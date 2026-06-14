
    <div class="package-card-alpha">
        <div class="package-thumb">
            <a href="{{ doctordetailsurl($list->slug ?? '') }}"><img
                    src="{{ $images[0][1] ?? '' }}" alt="{{ $list->title ?? '' }}"></a>
            <p class="card-lavel">
                <i class="bi bi-clock"></i> <span>{{ $list->duration ?? '' }}</span>
            </p>
        </div>
        <div class="package-card-body">
            <h3 class="p-card-title"><a
                    href="{{ doctordetailsurl($list->slug ?? '') }}">{{ $list->title ?? '' }}</a>
            </h3>


            <div class="p-card-bottom justify-content-between">
                <div class="book-btn" data-price="₹ {{ $price[0]['price'] ?? '' }}"
                data-lebel="{{ $price[0]['lebel'] ?? '' }}"
                data-title="{{ $list->title ?? '' }}"
                data-company="">
                    <a href="javascript:void(0);" class="search-toggle">
                        Enquiry Now <i class='bx bxs-right-arrow-alt'></i>
                    </a>
                </div>
                <div class="wtpbtn">
                    <i class='bx bxl-whatsapp'></i>
                </div>

                <div class="p-card-info">
                    <p>From</p>
                    <h6> ₹ {{ $price[0]['price'] ?? '' }} </h6>
                    <p>{{ $price[0]['lebel'] ?? '' }}</p>
                </div>
            </div>
        </div>
    </div>


