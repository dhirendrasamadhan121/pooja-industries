   @extends('frontend.layouts.app')

   @section('content')
       <!-- Page Title -->
       <div class="page-title-area2">
           <div class="d-table">
               <div class="d-table-cell">
                   <div class="container">
                       <div class="title-item">
                           <h2>
                               Food Processing Machines & Equipment</h2>
                           <ul>
                               <li><a href="{{ route('home') }}">Home</a> </li>
                               <li><span>/</span> </li>
                               <li>Food Processing Machines & Equipment</li>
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
                   <span class="sub-title txtclr">Machines </span>
                   <h2>Food Processing Machines & Equipment</h2>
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
                               <span class="sub-title">Machines</span>
                               <h2>Flour Mill</h2>
                           </div>
                           <p>A flour mill is a facility used to grind grain, typically wheat,
                               into flour. It operates by using mechanical processes to break
                               down the grain into a fine powder, which is then used for baking,
                               cooking, and other purposes.Flour mills may also produce different types of flour,
                               such as whole wheat flour, refined flour, or specialty flours, depending on the needs of
                               consumers.
                               .</p>



                       </div>
                   </div>
                   <div class="col-sm-4 col-lg-6 mb-4">
                       <div class="cost-img">
                           <img src="{{ asset('assets/img/Flour-Mill.jpg') }}" class="img-fluid1 zoom-img1" data-bs-toggle="modal"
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
                           <img src="{{ asset('assets/img/rice_mill1.jpg') }}" class="img-fluid zoom-img1" data-bs-toggle="modal"
                               data-bs-target="#imageModal" onclick="showImage(this)" alt="Bin Dumper Place">
                       </div>
                   </div>

                   <!-- Text -->
                   <div class="col-sm-4 col-lg-6 mb-4">
                       <div class="cost-content">
                           <div class="section-title">
                               <span class="sub-title">Machines</span>
                               <h2>Rice-Mill</h2>
                           </div>
                           <p>
                               A rice mill is a food-processing facility
                               or machine used to transform raw paddy (unhusked rice)

                               into edible white or brown rice by removing the outer husk
                               and bran layers. Modern rice mills use automated machinery to
                               clean, de-husk, polish, and grade rice grains to ensure high quality
                               and minimal wastage.
                           </p>
                       </div>
                   </div>

               </div>
           </div>
       </section>


       <section class="cost-area pt-100 py-3">
           <div class="container">
               <div class="row align-items-center">
                   <div class="col-sm-4 col-lg-6 mb-4">
                       <div class="cost-content">
                           <div class="section-title">
                               <span class="sub-title">Machines</span>
                               <h2>Oil Mill</h2>
                           </div>
                           <p>An oil mill is an industrial facility
                               or specialized machine used to extract
                               vegetable oils from seeds and nuts like mustard,
                               sunflower, peanuts, and coconuts.

                           </p>



                       </div>
                   </div>
                   <div class="col-sm-4 col-lg-6 mb-4">
                       <div class="cost-img">
                           <img src="{{ asset('assets/img/oil_mill1.jpg') }}" class="img-fluid1 zoom-img1" data-bs-toggle="modal"
                               data-bs-target="#imageModal" onclick="showImage(this)" alt="E-Cart Garbage">

                       </div>
                   </div>
               </div>
           </div>
       </section>


       <!-- End Offer -->
   @endsection
