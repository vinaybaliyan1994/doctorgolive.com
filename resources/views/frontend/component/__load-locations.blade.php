 <div class="row">
     @forelse ($doctors as $list)
         @php
             $images = json_decode($list->images, true) ?? [];
             $price = json_decode($list->prices, true) ?? [];
         @endphp
         <div class=" col-md-6">
             @include('frontend.component._doctor1', [
                 'list' => $list,
                 'images' => $images,
                 'price' => $price,
             ])
         </div>
     @empty
         <!-- Content for when $doctors is empty -->
         <h3 class="text-center">No Location Doctor Found!</h3>
     @endforelse
 </div>
 <div class="row">
     <div class="col-lg-12">
         <nav>
             <ul class="pagination pagination-style-one justify-content-center pt-80">
                 <!-- Previous Page Link -->
                 @if ($doctors->onFirstPage())
                     <li class="page-item page-arrow disabled">
                         <span class="page-link"><i class="bi bi-chevron-double-left"></i></span>
                     </li>
                 @else
                     <li class="page-item page-arrow">
                         <a class="page-link" href="{{ $doctors->previousPageUrl() }}" aria-label="Previous">
                             <i class="bi bi-chevron-double-left"></i>
                         </a>
                     </li>
                 @endif

                 <!-- Pagination Elements -->
                 @foreach ($doctors->links()->elements as $element)
                     @if (is_string($element))
                         <!-- Dots -->
                         <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                     @endif

                     @if (is_array($element))
                         @foreach ($element as $page => $url)
                             @if ($page == $doctors->currentPage())
                                 <li class="page-item active">
                                     <span class="page-link">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</span>
                                 </li>
                             @else
                                 <li class="page-item">
                                     <a class="page-link"
                                         href="{{ $url }}">{{ str_pad($page, 2, '0', STR_PAD_LEFT) }}</a>
                                 </li>
                             @endif
                         @endforeach
                     @endif
                 @endforeach

                 <!-- Next Page Link -->
                 @if ($doctors->hasMorePages())
                     <li class="page-item page-arrow">
                         <a class="page-link" href="{{ $doctors->nextPageUrl() }}" aria-label="Next">
                             <i class="bi bi-chevron-double-right"></i>
                         </a>
                     </li>
                 @else
                     <li class="page-item page-arrow disabled">
                         <span class="page-link"><i class="bi bi-chevron-double-right"></i></span>
                     </li>
                 @endif
             </ul>
         </nav>

     </div>
 </div>
