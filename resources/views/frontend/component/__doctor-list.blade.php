   @foreach ($doctors as $key => $doctor)
       {{-- @if ($key == 0)
           <pre>{{ json_encode($doctor, JSON_PRETTY_PRINT) }}</pre>
       @endif --}}
       @php
           $images = json_decode($doctor->images, true) ?? [];
       @endphp 

       <div class="list-row mb-3">
           <div class="profile-box row">
               <div class="pr-cont col-md-8">
                   <div class="profile-pic">
                      <img src="{{ asset(!empty($images) ? $images[0][1] : 'frontend/assets/images/doc-prof-1.png') }}">
                   </div>
                   <div class="profile-cont">
                       <a href="{{ url('doctor-details/' . $doctor->slug) }}">
                           <h5 class="orange-color">{{ $doctor->title ?? '' }}</h5>
                       </a>
                       {{-- <p>MBBS, MD (Ped)</p> --}}
                       <p>Speciality: {{ $doctor->category->title ?? '' }} </p>
                       <div class="add-box">
                           <p><strong>{{ $doctor->hospital_name ?? '' }}</strong><br>
                               {{ $doctor->address }}<br>
                               {{-- {{ $doctor->city }}, {{ $doctor->state }} --}}
                           </p>
                           <p><a href="{{ url('doctor-details/' . $doctor->slug) }}" class="orange-color">Get
                                   Directions</a></p>
                           <div class="verify mt-2">
                               <span><img src="{{ asset('frontend/assets/images/verified.png') }}"></span>
                               <span class="g-rating"><img
                                       src="{{ asset('frontend/assets/images/google-rating.png') }}">
                               </span>
                           </div>
                       </div>
                   </div>
               </div>
               <div class="pr-cont col-md-4">
                   <div class="right-cont">
                       <div class="calc-box p-2">
                           <p> {!! $doctor->experience ? '<b>Location : </b>' . $doctor->city . '+ Years' : '' !!}</p>
                           <p> {!! $doctor->experience ? '<b>Experience : </b>' . $doctor->experience . '+ Years' : '' !!}</p>
                           <p> {!! $doctor->amount ? '<b>Consultation Fee :</b> ₹ ' . $doctor->amount : '' !!}</p>

                       </div>
                       <div class="calc-opt mt-2">
                           <span><img src="{{ asset('frontend/assets/images/clock-icon.png') }}"></span>
                           <span>M</span>
                           <span>T</span>
                           <span>W</span>
                           <span>T</span>
                           <span>F</span>
                           <span>S</span>
                           <span>S</span>
                       </div>
                       <p class="mt-3">
                           <span class="orange-color">Today</span> 17:00 PM - 19:00 PM
                       </p>
                   </div>
               </div>
           </div>
       </div>
   @endforeach

   @if ($doctors->lastPage() > 1)

       <div class="row justify-content-center">
           <div class="col-auto">
               <nav aria-label="Page navigation">
                   <ul class="pagination justify-content-end">

                       {{-- Previous Page Link --}}
                       @if ($doctors->onFirstPage())
                           <li class="page-item disabled prev"><span class="page-link">Previous</span>
                           </li>
                       @else
                           <li class="page-item prev">
                               <a class="page-link" href="{{ $doctors->previousPageUrl() }}"
                                   rel="prev">Previous</a>
                           </li>
                       @endif

                       {{-- First Page --}}
                       @if ($doctors->currentPage() > 3)
                           <li class="page-item"><a class="page-link" href="{{ $doctors->url(1) }}">1</a></li>
                           <li class="page-item disabled"><span class="page-link">...</span></li>
                       @endif

                       {{-- Page Range --}}
                       @for ($i = max(1, $doctors->currentPage() - 2); $i <= min($doctors->lastPage(), $doctors->currentPage() + 2); $i++)
                           <li class="page-item {{ $doctors->currentPage() == $i ? 'active' : '' }}">
                               <a class="page-link" href="{{ $doctors->url($i) }}">{{ $i }}</a>
                           </li>
                       @endfor

                       {{-- Last Page --}}
                       @if ($doctors->currentPage() < $doctors->lastPage() - 2)
                           <li class="page-item disabled"><span class="page-link">...</span></li>
                           <li class="page-item"><a class="page-link"
                                   href="{{ $doctors->url($doctors->lastPage()) }}">{{ $doctors->lastPage() }}</a>
                           </li>
                       @endif

                       {{-- Next Page Link --}}
                       @if ($doctors->hasMorePages())
                           <li class="page-item next">
                               <a class="page-link" href="{{ $doctors->nextPageUrl() }}" rel="next">Next</a>
                           </li>
                       @else
                           <li class="page-item disabled next"><span class="page-link">Next</span></li>
                       @endif

                   </ul>
               </nav>
           </div>
       </div>

   @endif
