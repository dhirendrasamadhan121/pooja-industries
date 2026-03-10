@extends('frontend.layouts.app')

@section('content')

  <!-- Page Title -->
    <div class="page-title-area5">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-item">
                        <h2>
                          Our Livelihood</h2>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a> </li>
                            <li><span>/</span> </li>
                            <li>Livelihood </li>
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
                <div class="row align-iems-center">
                    <div class="col-lg-6">
                        <div class="section-title">
                            <span class="sub-title">Organic Farming</span>
                            <h2 style=" font-size: 28px;">Livelihood by Cultivating Sustainability Through Organic Farming</h2>
                        </div>
                        <div class="about-content">
                           <p class="fnt">At Pooja industries, our mission 
                                is to empower farmers worldwide by 
                                delivering reliable, high-performance
                                 agricultural machinery, drip irrigation 
                                 solutions and machinery equipment that 
                                 enhances productivity, improves livelihoods, 
                                 and sustains the planet. We are driven by a 
                                 passion for innovation, a dedication to quality, 
                                 and a deep-rooted commitment to the farming 
                                 community.Pooja industries is renowned for its 
                                 commitment to excellence, technological prowess, and customer-centric 
                                 approach. we strive to contribute to the growth and resilience 
                                 of the agricultural and allied sectors while promoting environmental 
                                 stewardship.</p>
                            
                            
                            <ul class="fnt">
                                <li><i class="bx bx-check"></i> Customer-Centric Approach</li>
                                <li><i class="bx bx-check"></i>Innovative Technology Solutions</li>
                                <li><i class="bx bx-check"></i>Commitment to Quality</li>
                            </ul>
                          
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-img-wrap">
                            <div class="about-img-slider owl-theme owl-carousel owl-loaded owl-drag">
                                
                                
                            <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(-1953px, 0px, 0px); transition: all; width: 7161px;"><div class="owl-item cloned" style="width: 636px; margin-right: 15px;"><div class="about-img-item">
                                    <img src="{{ asset('assets/img/livelihoodbuttomo.jpg') }}" alt="Refuse Compactor">
                                </div></div><div class="owl-item cloned" style="width: 636px; margin-right: 15px;"><div class="about-img-item">
                                    <img src="{{ asset('assets/img/livelihoodbuttomo1.jpg') }}" alt="TryCycle with dustbin">
                                </div></div>
                            </div></div>
                            <div class="owl-nav disabled">
                                <button type="button" role="presentation" class="owl-prev">
                                    <span aria-label="Previous">‹</span></button>
                                    
                                    <button type="button" role="presentation" class="owl-next">
                                        <span aria-label="Next">›</span></button></div>
                                        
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
    <!-- Footer -->
           <footer class="pt-100 pb-70">
            <div class="container">
                <div class="row">
                    <div class="col-sm-6 col-lg-3">
                        <div class="footer-item">
                            <div class="footer-logo">
                                <a class="logo-link" href="index.html">
                                    <img src="{{ asset('assets/img/logo.png') }}" alt="Logo">
                                </a>
                                <p>Pooja Industries is a Government Authorized Provider under PMFME Scheme, also working on drip irrigation solutions, machinery equipment, and micro-irrigation systems for the agriculture sector.</p>
                                <ul>
                                    <li>
                                        <a href="https://www.facebook.com" target="_blank">
                                            <i class='bx bxl-facebook'></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.twitter.com" target="_blank">
                                            <i class='bx bxl-twitter'></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.pinterest.com" target="_blank">
                                            <i class='bx bxl-pinterest-alt'></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.linkedin.com" target="_blank">
                                            <i class='bx bxl-linkedin'></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="footer-item">
                            <div class="footer-service">
                                <h3>Services</h3>
                                <ul>
                                    <li>
                                        <a href="service-details.html" target="_blank">Tractors & Tractor Solutions</a>
                                    </li>
                                    <li>
                                        <a href="service-details.html" target="_blank">Tractor-Attached Equipment</a>
                                    </li>
                                    <li>
                                        <a href="service-details.html" target="_blank">Sanitation & Municipal Equipment</a>
                                    </li>
                                    <li>
                                        <a href="service-details.html" target="_blank">Agricultural Machinery & Tools</a>
                                    </li>
                                    <li>
                                        <a href="service-details.html" target="_blank">Micro-Irrigation Systems</a>
                                    </li>
                                    <li>
                                        <a href="service-details.html" target="_blank">Rural Utility & Mobility Equipment</a>
                                    </li>
                                    <li>
                                        <a href="service-details.html" target="_blank">Food Processing Machines & Equipment</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="footer-item">
                            <div class="footer-service">
                                <h3>Useful Links</h3>
                                <ul>
                                    <li>
                                        <a href="index.html" target="_blank">Home</a>
                                    </li>
                                    <li>
                                        <a href="about.html" target="_blank">About</a>
                                    </li>
                                    <li>
                                        <a href="project.html" target="_blank">Our Work</a>
                                    </li>
                                  
                                    <li>
                                        <a href="blog.html" target="_blank">Gallery</a>
                                    </li>
                                    <li>
                                        <a href="blog.html" target="_blank">Blog</a>
                                    </li>
                                    <li>
                                        <a href="contact.html" target="_blank">Contact</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="footer-item">
                            <div class="footer-touch">
                                <h3>Get In Touch</h3>
                                <ul>
                                    <li>
                                        <i class='bx bxs-phone-call'></i>
                                        <h4>Phone</h4>
                                        <a href="tel:9511152058">91-9511152058, 91-9511152055</a>
                                    </li>
                                    <li>
                                        <i class='bx bx-mail-send'></i>
                                        <h4>Email</h4>
                                        <a href="mailto:info@poojaindustries.com"><span class="__cf_email__" >info@poojaindustries.com</span></a>
                                    </li>
                                    <li>
                                        <i class='bx bx-location-plus'></i>
                                        <h4>Address</h4>
                                        <span>D-2 Aadhar Khere Kurshi Road, Lucknow, Uttar Pradesh, 226022</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- End Footer -->

        @endsection