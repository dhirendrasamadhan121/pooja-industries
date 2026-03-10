 @extends('frontend.layouts.app')

 @section('content')
     <!-- Page Title -->
     <div class="page-title-area1">
         <div class="d-table">
             <div class="d-table-cell">
                 <div class="container">
                     <div class="title-item">
                         <h2>
                             Certifications</h2>
                         <ul>
                             <li><a href="{{ route('home') }}">Home</a> </li>
                             <li><span>/</span> </li>
                             <li>Certifications </li>
                         </ul>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <!-- End Page Title -->

     <!-- Offer -->


     <section class="offer-area offer-area-four pt-100 pb-70">
         <div class="container">
             <div class="row">

                 <!-- CARD 1 -->
                 <div class="col-sm-3 col-lg-3 d-flex">
                     <div class="offer-item">
                         <div class="offer-top">
                             <img src="{{ asset('assets/img/gujrat_img.png') }}" alt="Offer" style="width:169px;">
                             <a class="offer-link" href="{{ asset('assets/documents/Appointment-Letter-(WO).pdf') }}"
                                 target="_blank">
                                 <i class="fa-solid fa-file-pdf"></i>
                             </a>
                         </div>

                         <div class="offer-bottom">
                             <p class="txt1">
                                 Appointment of M/s Pooja Industries as a DRP agency under PMFME scheme for all 33
                                 Districts.
                             </p>

                             <a class="offer-link" href="{{ asset('assets/documents/Appointment-Letter-(WO).pdf') }}"
                                 target="_blank">
                                 View <i class="fa fa-eye"></i>
                             </a>
                         </div>
                     </div>
                 </div>

                 <!-- CARD 2 -->
                 <div class="col-sm-3 col-lg-3 d-flex">
                     <div class="offer-item">
                         <div class="offer-top">
                             <img src="{{ asset('assets/img/bharat_logo.png') }}" alt="Offer" style="width:169px;">
                             <a class="offer-link" href="{{ asset('assets/documents/stamp.pdf') }}" target="_blank">
                                 <i class="fa-solid fa-file-pdf"></i>
                             </a>
                         </div>



                         <div class="offer-bottom">
                             <p class="txt1">
                                 MoU Executed on Non-Judicial Stamp Paper in the State of UP., India
                             </p>

                             <a class="offer-link" href="{{ asset('assets/documents/stamp.pdf') }}" target="_blank">
                                 View <i class="fa fa-eye"></i>
                             </a>
                         </div>
                     </div>
                 </div>

                 <!-- CARD 3 -->
                 <div class="col-sm-3 col-lg-3 d-flex">
                     <div class="offer-item">
                         <div class="offer-top">
                             <img src="{{ asset('assets/img/up_logo.png') }}" alt="Offer" style="width:169px;">
                             <a class="offer-link" href="{{ asset('assets/documents/DRO-Letter.pdf') }}" target="_blank">
                                 <i class="fa-solid fa-file-pdf"></i>
                             </a>
                         </div>

                         <div class="offer-bottom">
                             <p class="txt1">
                                 The organization is formally designated as a District Resource Institution under the PMFME
                                 scheme.
                             </p>

                             <a class="offer-link" href="{{ asset('assets/documents/DRO-Letter.pdf') }}" target="_blank">
                                 View <i class="fa fa-eye"></i>
                             </a>
                         </div>


                     </div>
                 </div>

                 <!-- CARD 4 -->
                 <div class="col-sm-3 col-lg-3 d-flex">
                     <div class="offer-item">
                         <div class="offer-top">
                             <img src="{{ asset('assets/img/RSAMB1.jpg') }}" alt="Offer" style="width:169px;">
                             <a class="offer-link" href="{{ asset('assets/documents/drp_order.pdf') }}" target="_blank">
                                 <i class="fa-solid fa-file-pdf"></i>
                             </a>
                         </div>

                         <div class="offer-bottom">
                             <p class="txt1">
                                 We have been appointed as Resource Persons for districts under the PMFME Scheme for the
                                 financial year 2024–25.
                             </p>



                             <a class="offer-link" href="{{ asset('assets/documents/drp_order.pdf') }}" target="_blank">
                                 View <i class="fa fa-eye"></i>
                             </a>
                         </div>
                     </div>
                 </div>

             </div>
         </div>
     </section>
     <!-- End Offer -->
 @endsection
