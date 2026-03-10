@extends('frontend.layouts.app')

@section('content')
    <!-- Page Title -->
    <div class="page-title-area4">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-item">
                        <h2>
                            GEM Supply</h2>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a> </li>
                            <li><span>/</span> </li>
                            <li>GEM </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Title -->

    <!-- Offer -->



    <section class="about-area ptb-100">
        <div class="container">
            <div class="row align-items-stretch">

                <!-- LEFT CONTENT -->
                <div class="col-lg-6 d-flex">
                    <div class="about-content-wrap w-100">

                        <div class="section-title">
                            <span class="sub-title2 txtsp"> GEM Supply</span>
                            <h2>Government e-Marketplace</h2>
                        </div>

                        <p class="fnt">
                            Ensure that business in
                            the Government e Marketplace
                            is quick and easy. It is Inclusive
                            since it allows anyone and everyone
                            to do business on GeM, Efficient for
                            conducting business operations smoothly, and
                            Transparent for fair business ractices. In addition,
                            the platform seeks to improve openness, effectiveness,
                            and speed in public procurement. It offers a wide range
                            of procurement methods, including direct purchase, e-Bidding,
                            electronic Reverse Auction, and direct reverse auction. The digital
                            platform enables economies of scale, efficient price discovery, and
                            dissemination of best practices. According to Rule 149 of the General
                            Financial Rules 2017, the procurement of goods and services by ministries,
                            government agencies, and Public Sector Enterprises is now mandated to be
                            done through the GeM portal. State Governments are also encouraged to purchase through GeM.
                        </p>


                        <ul class="role-list fnt">
                            <li><span class="check-icon"><i class="bx bx-check"></i></span> Fast procurement process with
                                digital workflow.</li>
                            <li><span class="check-icon"><i class="bx bx-check"></i></span>Fair bidding and open pricing
                                system.</li>
                            <li><span class="check-icon"><i class="bx bx-check"></i></span> Opportunities for MSMEs and
                                startups.</li>

                        </ul>





                    </div>
                </div>

                <!-- RIGHT IMAGE -->
                <div class="col-lg-6 mt-1 mt-lg-0">

                    <div class="about-img-wrap">
                        <div class="about-img-slider owl-theme owl-carousel owl-loaded owl-drag">





                            <div class="owl-stage-outer">
                                <div class="owl-stage"
                                    style="transform: translate3d(-1953px, 0px, 0px); transition: all; width: 7161px;">
                                    <div class="owl-item cloned" style="width: 636px; margin-right: 15px;">
                                        <div class="about-img-item">
                                            <img src="{{ asset('assets/img/Government-e-Marketplace-GeM-Portal.jpg') }}"
                                                alt="Refuse Compactor">
                                        </div>
                                    </div>


                                </div>
                            </div>
                            <div class="owl-nav disabled">
                                <button type="button" role="presentation" class="owl-prev">
                                    <span aria-label="Previous">‹</span></button>

                                <button type="button" role="presentation" class="owl-next">
                                    <span aria-label="Next">›</span></button>
                            </div>

                        </div>
                        <div class="about-shape">
                            <img src="{{ asset('assets/img/about2.png') }}" alt="About">
                            <img src="{{ asset('assets/img/about4.png') }}" alt="About">
                            <img src="{{ asset('assets/img/about5.png') }}" alt="About">
                        </div>
                    </div>




                </div>
            </div>
        </div>
    </section>




    <!-- End Offer -->
@endsection
