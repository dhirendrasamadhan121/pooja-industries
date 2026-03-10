 @extends('frontend.layouts.app')

 @section('content')
     <!-- Page Title -->
     <div class="page-title-area8">
         <div class="d-table">
             <div class="d-table-cell">
                 <div class="container">
                     <div class="title-item">
                         <h2>
                             Agricultural Machinery & Tools</h2>
                         <ul>
                             <li><a href="{{ route('home') }}">Home</a> </li>
                             <li><span>/</span> </li>
                             <li>Agricultural Machinery & Tools </li>
                         </ul>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <!-- End Page Title -->




     <!-- Offer -->



     <section class="testimonial-area1 ptb-100">
         <div class="container">

             <div class="section-title1">
                 <span class="sub-title txtclr">Agricultural </span>
                 <h2>Agricultural Machinery & Tools</h2>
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
                             <span class="sub-title">Vehicles</span>
                             <h2>Cattle Catcher</h2>
                         </div>
                         <p>A cattle catcher (or cowcatcher) is a specialized,
                             sturdy, wedge-shaped apparatus mounted on the front of
                             trains to deflect livestock and debris from tracks,
                             ensuring safe travel. In modern contexts, it also refers
                             to specially equipped trucks or hydraulic vehicles used by
                             municipal authorities to safely capture and transport stray
                             or roaming livestock
                             .</p>



                     </div>
                 </div>
                 <div class="col-sm-4 col-lg-6 mb-4">
                     <div class="cost-img">
                         <img src="{{ asset('assets/img/Cattle-Catcher1.jpg') }}" class="img-fluid1 zoom-img1"
                             data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)"
                             alt="E-Cart Garbage">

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
                         <img src="{{ asset('assets/img/Double_Wheel_Barrow1.jpg') }}" class="img-fluid zoom-img1"
                             data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)"
                             alt="Bin Dumper Place">
                     </div>
                 </div>

                 <!-- Text -->
                 <div class="col-sm-4 col-lg-6 mb-4">
                     <div class="cost-content">
                         <div class="section-title">
                             <span class="sub-title">Vehicles</span>
                             <h2>Double Wheel Barrow</h2>
                         </div>
                         <p>
                             The item shown is a black Hand Wheelbarrow,
                             commonly used for material handling, waste collection,
                             and industrial purposes.
                         </p>
                     </div>
                 </div>

             </div>
         </div>
     </section>

     <!-- End Offer -->
 @endsection
