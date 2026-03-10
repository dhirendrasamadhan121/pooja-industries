@extends('frontend.layouts.app')

@section('content')
    <!-- Page Title -->
    <div class="page-title-area6">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-item">
                        <h2>
                            Tractors & Tractor Solutions</h2>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a> </li>
                            <li><span>/</span> </li>
                            <li>Tractors & Tractor Solutions </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Title -->


    <!-- End Counter -->
    <section class="testimonial-area1 ptb-100">
        <div class="container">

            <div class="section-title1">
                <span class="sub-title txtclr">Tractor</span>
                <h2>Tractors & Tractor Solutions</h2>
            </div>

            <div class="single-testimonial1">
                <div class="testimonial-item1">

                    <p>
                        We assist clients in selecting suitable tractor models based on
                        usage, project requirement, and scheme eligibility.
                        Pooja Industries deals in tractors from reputed and widely
                        recognized manufacturers, suitable for agriculture,
                        infrastructure, and government-linked usage.
                    </p>
                </div>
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
                            <span class="sub-title">Tractor</span>
                            <h2>Mahindra</h2>
                        </div>
                        <p>Mahindra Tractors is an
                            Indian agricultural machinery
                            manufacturer. It is part of the
                            Mahindra & Mahindra corporation.
                            In 2010, Mahindra became the world's
                            highest-selling tractor brand by olume.
                            Mahindra's largest consumer base is in India.</p>



                    </div>
                </div>
                <div class="col-sm-4 col-lg-6 mb-4">
                    <div class="cost-img">
                        <img src="{{ asset('assets/img/mahindra1.jpg') }}" class="img-fluid1 zoom-img1" data-bs-toggle="modal"
                            data-bs-target="#imageModal" onclick="showImage(this)" alt="Cost">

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
                        <img src="{{ asset('assets/img/escort1.jpg') }}" class="img-fluid zoom-img1" data-bs-toggle="modal"
                            data-bs-target="#imageModal" onclick="showImage(this)" alt="Escort">
                    </div>
                </div>

                <!-- Text -->
                <div class="col-sm-4 col-lg-6 mb-4">
                    <div class="cost-content">
                        <div class="section-title">
                            <span class="sub-title">Tractor</span>
                            <h2>Escorts</h2>
                        </div>
                        <p>
                            At Escorts Kubota Limited, we are driven by a mission
                            of global excellence and long-term value creation...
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
                                <h2>Eicher</h2>
                            </div>
                            <p>Eicher Tractors is a well-known
                                brand in the agricultural machinery
                                industry, particularly in India.
                                The company, which is a part of the
                                 Eicher Group (now part of the VE
                                 Commercial Vehicles) , manufactures a
                                 variety of tractors and farming equipment.
                                  Eicher Tractors are known for their reliability,
                                  performance, and cost-effectiveness.</p>
                           
                           
                           
                        </div>
                    </div>
                   <div class="col-sm-4 col-lg-6 mb-4">
                        <div class="cost-img">
                            <img src="{{ asset('assets/img/eicher1.jpg') }}" class="img-fluid1 zoom-img1"  data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)" alt="Cost">
                           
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
                        <img src="{{ asset('assets/img/swaraj.jpg') }}" class="img-fluid zoom-img1" data-bs-toggle="modal"
                            data-bs-target="#imageModal" onclick="showImage(this)" alt="Escort">
                    </div>
                </div>

                <!-- Text -->
                <div class="col-sm-4 col-lg-6 mb-4">
                    <div class="cost-content">
                        <div class="section-title">
                            <span class="sub-title">Tractor</span>
                            <h2>Swaraj</h2>
                        </div>
                        <p>Swaraj Tractors was
                            established in 1974 with a
                            mission to be self-reliant and develop
                            India’s first Indigenous tractor. Today
                            Swaraj is a rapidly growing company, has
                            a wide portfolio of tractors and farm machinery,
                            and stands firmly amongst the top tractor brands in India.</p>



                    </div>
                </div>
            </div>

        </div>
        </div>
    </section>
    <section class="cost-area py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="cost-content">
                        <div class="section-title">
                            <span class="sub-title">Tractor</span>
                            <h2>Sonalika</h2>
                        </div>
                        <p>Sonalika Tractors is the No.1
                            tractor export brand from India
                            and also the 3rd largest tractor
                            manufacturer in the country. Our widest
                            and heavy duty tractor range in 20-120
                            HP is customised as farmer’s regional
                            requirements across the world.</p>



                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="cost-img">
                        <img src="{{ asset('assets/img/sonalika.jpg') }}" class="img-fluid1 zoom-img1" data-bs-toggle="modal"
                            data-bs-target="#imageModal" onclick="showImage(this)" alt="Cost">

                    </div>
                </div>
            </div>
        </div>


    </section>






    <!-- End Offer -->
@endsection
