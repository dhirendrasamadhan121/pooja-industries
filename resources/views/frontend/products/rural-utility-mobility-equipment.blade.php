     @extends('frontend.layouts.app')

     @section('content')
         <!-- Page Title -->
         <div class="page-title-area10">
             <div class="d-table">
                 <div class="d-table-cell">
                     <div class="container">
                         <div class="title-item">
                             <h2>
                                 Rural Utility & Mobility Equipment</h2>
                             <ul>
                                 <li><a href="{{ route('home') }}">Home</a> </li>
                                 <li><span>/</span> </li>
                                 <li>Rural Utility & Mobility Equipment </li>
                             </ul>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
         <!-- End Page Title -->




         <!-- Offer -->

         <!-- End Offer -->



         <section class="testimonial-area1 ptb-100">
             <div class="container">

                 <div class="section-title1">
                     <span class="sub-title txtclr">Tricycle Rickshaw </span>
                     <h2>Rural Utility & Mobility Equipment</h2>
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
                                 <span class="sub-title">Tricycle Rickshaw</span>
                                 <h2>Rikshaw With Dustbin</h2>
                             </div>
                             <p>A tricycle rickshaw dustbin is a manually
                                 or pedal-operated, three-wheeled vehicle designed for,
                                 efficient door-to-door waste collection in narrow urban
                                 streets, residential societies, and campuses. Featuring a
                                 durable steel frame, these eco-friendly,, low-maintenance,
                                 and cost-effective vehicles often have a 200-500 kg load capacity
                                 with plastic or metal bins for separating waste.
                             </p>



                         </div>
                     </div>
                     <div class="col-sm-4 col-lg-6 mb-4">
                         <div class="cost-img">
                             <img src="{{ asset('assets/img/rickshaw1.jpg') }}" class="img-fluid1 zoom-img1"
                                 data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)"
                                 alt="E-Cart Garbage">

                         </div>
                     </div>
                 </div>
             </div>
         </section>
     @endsection
