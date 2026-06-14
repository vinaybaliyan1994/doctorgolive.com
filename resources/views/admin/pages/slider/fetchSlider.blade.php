 <link href="{{asset('frontend/css/lightbox.css')}}" rel='stylesheet' type='text/css'>
 <script type="text/javascript" src="{{asset('frontend/js/lightbox.js')}}"></script>


 <div class="row">
     @foreach($slider as $sliderIMG)
     <div id="del{{$sliderIMG->id}}" class="col-sm-4 mt-2">
         <div class="galleryAlbum">
             <span class="btn btn-sm btn-danger text-light delete" id="{{$sliderIMG->id}}"><i class="fas fa-trash"></i></span>
             <a href="{{$sliderIMG->image}}" data-lightbox="roadtrip">
                 <img class="img-fluid" src="{{$sliderIMG->image}}" alt="" title="">
             </a>

         </div>

         <div class="activeSlide" id="{{$sliderIMG->id}}">
             @if($sliderIMG->position ==1)
             Activated
             @else
             De-Activate
             @endif
         </div>
     </div>
     @endforeach


 </div>
 <script>
     $(document).ready(function() {
         // Intialize gallery
         lightbox.option({
             'resizeDuration': 200,
             'wrapAround': true
         })

         // delete
         $(function() {
             $(".delete").click(function() {
                 var id = $(this).attr("id");
                 swal({
                     title: "Are you sure?",
                     text: "Once deleted, you will not be able to recover this imaginary file!",
                     icon: "warning",
                     buttons: true,
                     dangerMode: true,
                 }).then((willDelete) => {
                     if (willDelete) {

                         $.ajax({
                             url: "{{route('deleteSlider')}}",
                             method: "POST",
                             data: {
                                 "_token": "{{ csrf_token() }}",
                                 id: id
                             },
                             success: function(data) {
                                 // show allert
                                 swal(data, {
                                     icon: "success",
                                 })
                             }
                         });
                         $("#del" + id).animate({
                                 backgroundColor: "#003"
                             }, "slow")
                             .animate({
                                 opacity: "hide"
                             }, "slow");
                         setInterval(function() {
                             $('#altMSG').html('');
                         }, 5000);
                     } else {
                         swal("Your imaginary file is safe!");
                     }
                 });

             });
         });


         // activeSlide
         $(function() {
             $(".activeSlide").click(function() {
                 var id = $(this).attr("id");
                 swal({
                     title: "Are you sure?",
                     text: "Active Now!",
                     icon: "warning",
                     buttons: true,
                     dangerMode: true,
                 }).then((willDelete) => {
                     if (willDelete) {
                         $.ajax({
                             url: "{{route('activeSlide')}}",
                             method: "POST",
                             data: {
                                 "_token": "{{ csrf_token() }}",
                                 id: id
                             },
                             success: function(data) {
                                 // show allert
                                 swal(data, {
                                     icon: "success",
                                 })
                                 // call load slider
                                 $('#slider').load("{{route('slider.create')}}");
                             }
                         });
                     } else {
                         swal("Your imaginary file is safe!");
                     }
                 });

             });
         });
     });
 </script>
