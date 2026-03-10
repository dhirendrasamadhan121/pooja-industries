    
@extends('frontend.layouts.app')

@section('content')

    <!-- Page Title -->
    <div class="page-title-area6">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-item">
                        <h2>
                          Tractor-Attached-Equipment</h2>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a> </li>
                            <li><span>/</span> </li>
                            <li>Tractor-Attached-Equipment </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Title -->
 

 

    <!-- Offer -->

        <!-- Image Zoom Modal -->
<section class="testimonial-area1 ptb-100">
    <div class="container">

        <div class="section-title1">
             <span class="sub-title txtclr">Tractor</span>
            <h2>Tractor-Attached-Equipment</h2>
        </div>

    </div>
</section>

    <!-- Offer -->

        <!-- Image Zoom Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0">
      
      <div class="modal-body text-center p-0">
        <button type="button" class="btn-close bg-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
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
                                <span class="sub-title">Tractor</span>
                                <h2>Hydraulic Tractor Trailer / Trolley</h2>
                            </div>
                            <p>Hydraulic tractor trailers/trolleys 
                                are heavy-duty, mild steel agricultural 
                                trailers designed for transporting and easy 
                                unloading of goods, featuring hydraulic tipping 
                                mechanisms. Capacities typically range from 1.5 to 30 tons, 
                                with prices varying between ₹90,000 and ₹2,20,000 based on 
                                size and capacity. They are essential for agricultural and 
                                construction, offering durability for long-term use.</p>
                           
                           
                            
                        </div>
                    </div>
                    <div class="col-sm-4 col-lg-6 mb-4">
                        <div class="cost-img">
                            <img src="{{ asset('assets/img/Hydraulic-Tractor-Trailer1.jpg') }}" class="img-fluid1 zoom-img1"  data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)" alt="Cost">
                            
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
                    <img src="{{ asset('assets/img/Manual-Tractor-Trailer1.jpg') }}"
                        class="img-fluid zoom-img1"
                        data-bs-toggle="modal"
                        data-bs-target="#imageModal"
                        onclick="showImage(this)" alt="Escort">
                </div>
            </div>

            <!-- Text -->
           <div class="col-sm-4 col-lg-6 mb-4">
                <div class="cost-content">
                    <div class="section-title">
                                <span class="sub-title">Tractor</span>
                                <h2>Manual Tractor Trailer</h2>
                            </div>
                    <p>
                        A manual tractor-trailer uses a 
                        multi-gear transmission (often 10-18 speeds) 
                        requiring the driver to manually operate a clutch 
                        and gear shifter to manage speed, load, and engine RPM. 
                        While modern trucking is shifting to automatic transmissions, 
                        manual trucks offer superior control on steep grades, better handling 
                        in ice/snow, and high reliability.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>
<section class="cost-area">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-sm-4 col-lg-6 mb-4">
                        <div class="cost-content">
                            <div class="section-title">
                                <span class="sub-title">Tractor</span>
                                <h2>Backhoe Loader / Mini Tractor Loader</h2>
                            </div>
                            <p>A mini tractor loader is a compact, 
                                front-end attachment for tractors (typically 18-30 HP) 
                                designed to lift, load, and transport materials like soil, 
                                gravel, or fertilizer in restricted areas. Ideal for farming, 
                                landscaping, and light construction, these hydraulic-powered units 
                                can lift 300–400 kg to heights of 7.5–10 feet.</p>
                           
                           
                            
                        </div>
                    </div>
                   <div class="col-sm-4 col-lg-6 mb-4">
                        <div class="cost-img">
                            <img src="{{ asset('assets/img/Mini-Tractor-Loader1.jpg') }}" class="img-fluid1 zoom-img1"  data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)" alt="Cost">
                            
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
                    <img src="{{ asset('assets/img/Water-Tanker1.jpg') }}"
                        class="img-fluid zoom-img1"
                        data-bs-toggle="modal"
                        data-bs-target="#imageModal"
                        onclick="showImage(this)" alt="Escort">
                </div>
            </div>

            <!-- Text -->
           <div class="col-sm-4 col-lg-6 mb-4">
                <div class="cost-content">
                    <div class="section-title">
                                <span class="sub-title">Tractor</span>
                                <h2>Water Tanker on Single Axle Trailer</h2>
                            </div>
                    <p>A water tanker (or water truck) is 
                        a specialized, high-capacity vehicle 
                        designed for transporting, storing, and 
                        dispensing water for industrial, construction, 
                        agricultural, and emergency needs. Equipped with pumps 
                        and sprays, they range from small tanks to 30,000-liter 
                        vehicles used for dust control, fire safety, and potable 
                        water delivery.</p>
                           
                           
                            
                        </div>
                </div>
            </div>

        </div>
    </div>
</section>

    <!-- End Offer -->


    @endsection