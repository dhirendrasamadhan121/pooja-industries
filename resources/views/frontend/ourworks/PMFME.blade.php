@extends('frontend.layouts.app')

@section('content')
    <!-- Page Title -->
    <div class="page-title-area2">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-item">
                        <h2>
                            PMFME Scheme</h2>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a> </li>
                            <li><span>/</span> </li>
                            <li> PMFME Scheme </li>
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
                            <span class="sub-title">PMFME</span>
                            <h2>Empowering Micro Food Processing Enterprises & Rural Entrepreneurs</h2>
                        </div>

                        <p class="fnt">
                            The PMFME Scheme enhances the competitiveness of existing
                            individual micro-enterprises in the unorganized food processing
                            sector and promotes formalization.
                        </p>
                        <p class="fnt">
                            It supports FPOs, SHGs, and Producer Cooperatives across
                            the entire value chain — from processing to branding and
                            marketing.
                        </p>

                        <ul class="role-list fnt">
                            <li><span class="check-icon"><i class="bx bx-check"></i></span> Government Supported</li>
                            <li><span class="check-icon"><i class="bx bx-check"></i></span>Subsidy Benefits Available</li>
                            <li><span class="check-icon"><i class="bx bx-check"></i></span> Technical & Documentation
                                Support</li>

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
                                            <img src="{{ asset('assets/img/micro_food_proccessing.jpg') }}" alt="Refuse Compactor">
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




    <section class="about-area1 ptb-100">
        <div class="container">
            <div class="row align-items-stretch">

                <!-- LEFT CONTENT -->
                <div class="col-lg-6 d-flex">
                    <div class="about-content-wrap w-100">

                        <div class="section-title ">
                            <!----<span class="sub-title">About PMFME Scheme</span>-->
                            <h3 class="txtclr1">Government Authorized DRO – PMFME Scheme</h3>
                        </div>

                        <p class="fnt">
                            Pooja Industries is officially recognized as a Designated
                            Rural Organization (DRO) under the Pradhan Mantri Formalisation
                            of Micro Food Processing Enterprises (PMFME) Scheme.
                        </p>

                        <div class="section-title">
                            <span class="sub-title">Our Role as DRO</span>

                        </div>

                        <ul class="role-list fnt">
                            <li><span class="check-icon"><i class="bx bx-check"></i></span> Supply of food processing
                                machinery</li>
                            <li><span class="check-icon"><i class="bx bx-check"></i></span>Technical guidance for unit setup
                            </li>
                            <li><span class="check-icon"><i class="bx bx-check"></i></span> Support in documentation &
                                project planning</li>
                            <li><span class="check-icon"><i class="bx bx-check"></i></span>Assistance during implementation
                            </li>
                        </ul>






                    </div>

                </div>

                <!-- RIGHT IMAGE -->
                <div class="col-lg-6 mt-0 mt-lg-0">

                    <!-- HEADING -->
                    <h4 class="benefit-heading">Who Can Get Support</h4>
                    <p class="fnt py-3">We act as a facilitator and technical support partner, helping beneficiaries
                        successfully execute their projects.
                    </p>
                    <div class="about-img-wrap">

                        <div class="benefit-grid py-3">

                            <div class="benefit-item"><i class="fa-solid fa-check"></i> Individual Entrepreneurs</div>
                            <div class="benefit-item"><i class="fa-solid fa-check"></i> SHGs (Self Help Groups)</div>

                            <div class="benefit-item">
                                <i class="fa-solid fa-check"></i>
                                <span>FPOs (Farmer Producer Organizations)</span>
                            </div>

                            <div class="benefit-item"><i class="fa-solid fa-check"></i> Cooperative Societies</div>
                        </div>

                    </div>
                </div>


            </div>
        </div>
    </section>



    <section class="blog-area pt-96 py-5">
        <div class="container">

            <div class="row">
                <div class="col-sm-12 col-lg-4">
                    <div class="row">
                        <div class="col-sm-6 col-lg-12">
                            <div class="blog-item">
                                <a href="#">
                                    <img src="{{ asset('assets/img/rice_mill.jpg') }}" alt="Blog">
                                </a>
                                <span>Rice Mill</span>
                                <div class="blog-inner">



                                    <p class="txtc">Small-scale rice processing unit with subsidy support under PMFME.</p>

                                </div>
                                <label class="pad1"> ₹30,000 – ₹35,000 / Month</span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-12">
                            <div class="blog-item">
                                <a href="#">
                                    <img src="{{ asset('assets/img/Solar-System-&-Eicher-Engine.jpg') }}" alt="Blog">
                                </a>
                                <span>Solar System & Eicher Engine</span>
                                <div class="blog-inner">

                                    <p class="txtc">District-wise beneficiaries who availed
                                        subsidy under PMFME Scheme in Uttar Pradesh with energy-efficient
                                        solutions.</p>


                                </div>
                                <label class="pad1"> ₹30,000 – ₹35,000 / Month</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-lg-4">
                    <div class="row">
                        <div class="col-sm-6 col-lg-12">
                            <div class="blog-item">
                                <a href="#">
                                    <img src="{{ asset('assets/img/masala-making-machine.jpg') }}" alt="Blog">
                                </a>
                                <span>Garam Masala Chakki</span>
                                <div class="blog-inner">

                                    <p class="txtc">Spice grinding and packaging unit for rural entrepreneurs.</p>

                                </div>
                                <label class="pad1"> ₹30,000 – ₹35,000 / Month</span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-12">
                            <div class="blog-item">
                                <a href="#">
                                    <img src="{{ asset('assets/img/Cold-Pressed-Oil-Unit.jpg') }}" alt="Blog">
                                </a>
                                <span>Cold Pressed Oil Unit</span>
                                <div class="blog-inner">

                                    <p class="txtc">Oil extraction and packaging system with branding support.</p>
                                </div>
                                <label class="pad1"> ₹30,000 – ₹35,000 / Month</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-12 col-lg-4">
                    <div class="row">
                        <div class="col-sm-12 col-lg-12">
                            <div class="blog-item">
                                <a href="#">
                                    <img src="{{ asset('assets/img/atta_chakki.jpg') }}" alt="Blog">
                                </a>
                                <span>Atta Chakki</span>
                                <div class="blog-inner">

                                    <p class="txtc">Flour mill processing unit with high earning potential.</p>

                                </div>
                                <label class="pad1"> ₹40,000 – ₹50,000 / Month</span>
                            </div>
                        </div>

                    </div>
                </div>


            </div>
        </div>
    </section>
    <!-- End Offer -->
@endsection
