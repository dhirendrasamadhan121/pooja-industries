 @extends('frontend.layouts.app')

 @section('content')
     <!-- Page Title -->
     <div class="page-title-area9">
         <div class="d-table">
             <div class="d-table-cell">
                 <div class="container">
                     <div class="title-item">
                         <h2>
                             Micro Irrigation & Agricultural Support</h2>
                         <ul>
                             <li><a href="{{ route('home') }}">Home</a> </li>
                             <li><span>/</span> </li>
                             <li>Micro Irrigation & Agricultural Support </li>
                         </ul>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <!-- End Page Title -->


     <section class="testimonial-area1 ptb-100">
         <div class="container">

             <div class="section-title1">
                 <span class="sub-title txtclr">Agricultural </span>
                 <h2>Micro Irrigation & Agricultural Support</h2>
             </div>

         </div>
     </section>

     <!-- Offer -->

     <!-- Image Zoom Modal -->
     <div class="modal fade" id="imageModal" tabindex="-1">
         <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content bg-transparent border-0">

                 <div class="modal-body text-center p-0">
                     <button type="button" class="btn-close bg-white position-absolute top-0 end-0 m-3"
                         data-bs-dismiss="modal"></button>
                     <img id="modalImage" class="img-fluid rounded">
                 </div>

             </div>
         </div>
     </div>


     <section class="cost-area pt-100 py-3">
         <div class="container">
             <div class="row align-items-center">
                 <div class="col-sm-4 col-lg-6 mb-4">
                     <div class="cost-content">
                         <div class="section-title">
                             <span class="sub-title">Agricultural</span>
                             <h2>Drip Irrigation</h2>
                         </div>
                         <p>Drip irrigation is a high-efficiency, low-pressure,
                             water-saving method that delivers water directly to
                             plant root zones through a network of pipes and emitters
                             at rates usually less than
                             lph. By reducing evaporation and runoff, it offers 30–50% water
                             savings over conventional methods, making it ideal for row crops, vines,
                             and, in some cases,, even residential gardens, enhancing plant yield and
                             reducing, or, almost, even eliminating, weed, growth.
                             .</p>



                     </div>
                 </div>
                 <div class="col-sm-4 col-lg-6 mb-4">
                     <div class="cost-img">
                         <img src="{{ asset('assets/img/drip_irrigation.jpg') }}" class="img-fluid1 zoom-img1" data-bs-toggle="modal"
                             data-bs-target="#imageModal" onclick="showImage(this)" alt="E-Cart Garbage">

                     </div>
                 </div>
             </div>
         </div>
     </section>

     <section class="cost-area">
         <div class="container">
             <div class="row align-items-center flex-column-reverse flex-lg-row">

                 <!-- Image -->
                 <div class="col-sm-4 col-lg-6 mb-4">
                     <div class="cost-img">
                         <img src="{{ asset('assets/img/micro_irrigation.jpg') }}" class="img-fluid zoom-img1" data-bs-toggle="modal"
                             data-bs-target="#imageModal" onclick="showImage(this)" alt="Bin Dumper Place">
                     </div>
                 </div>

                 <!-- Text -->
                 <div class="col-sm-4 col-lg-6 mb-4">
                     <div class="cost-content">
                         <div class="section-title">
                             <span class="sub-title">Agricultural</span>
                             <h2>Micro Irrigation</h2>
                         </div>
                         <p>
                             Micro-irrigation is a highly efficient,
                             modern, low-pressure, low-volume water
                             application method that delivers water
                             directly to the plant's root zone through
                             drippers, sprinklers, or emitters. By reducing
                             water wastage from evaporation and runoff by 30-50%,
                             it enhances crop yield, saves nutrients, and works on
                             all soil types.
                         </p>
                     </div>
                 </div>

             </div>
         </div>
     </section>

     <!-- End Offer -->
 @endsection
