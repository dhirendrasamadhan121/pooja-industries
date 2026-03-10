@extends('frontend.layouts.app')
@section('content')
    <!-- Banner -->
    <section class="pro-slider">
 
        <div class="pro-slide active">
            <img src="{{ asset('assets/img/web-slider1.jpeg') }}" alt="slider">
            <div class="pro-content">
             
                <h2 class="para1">Advanced Food Processing for Business Growth.</h2>
                <p class="para1">High-quality food processing machines designed to increase productivity and ensure
                    quality.</p>
                <a href="{{ route('our-products.food-processing-machines-and-equipment') }}" class="pro-btn txtdc" > Explore More</a>
            </div>
        </div>
 
        <div class="pro-slide">
            <img src="{{ asset('assets/img/web-slider2.jpeg') }}" alt="slider">
            <div class="pro-content">
                <h2>Powering Productivity on Every Farm.</h2>
 
                <p>Reliable tractors from leading brands to boost farm output with strength and performance.</p>
                <a href="{{ route('our-products.tractor-solutions') }}" class="pro-btn txtdc" >Explore More</a>
            </div>
        </div>
 
        <div class="pro-slide">
            <img src="{{ asset('assets/img/web-slider1.jpeg') }}" alt="slider">
            <div class="pro-content">
                <h2>Empowering Agriculture & Food Enterprise Together.</h2>
                    <p>Top-performing tractors and efficient food processing machines — complete solutions under one
                        roof.</p>
                    <a href="{{ route('our-products.food-processing-machines-and-equipment') }}" class="pro-btn txtdc">Explore More</a>
            </div>
        </div>
        <div class="pro-arrow prev">&#10094;</div>
        <div class="pro-arrow next">&#10095;</div>
 
    </section>
    <!-- End Banner -->

    <!-- About -->
    <section class="about-area ptb-100">
        <div class="container">
            <div class="row align-iems-center">
                <div class="col-lg-6">
                    <div class="section-title">
                        <span class="sub-title">About Us</span>
                        <h2>Associated with Government Development Programs</h2>
                    </div>
                    <div class="about-content">
                        <p>Pooja Industries works in close alignment with Government of India and State Government
                            initiatives, supporting rural development, sanitation, agriculture, and food processing
                            sectors.</p>
                        <p>As a Government Authorized DRO, we are officially entrusted to:</p>
                        <ul>
                            <li><i class='bx bx-check'></i>Supply approved machinery and equipment</li>
                            <li><i class='bx bx-check'></i>Assist beneficiaries under government schemes</li>
                            <li><i class='bx bx-check'></i>Provide technical and financial support for project
                                implementation</li>
                        </ul>
                        <p>This makes Pooja Industries a reliable and compliant partner for government-linked
                            requirements.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-img-wrap">
                        <div class="about-img-slider owl-theme owl-carousel">
                            <div class="about-img-item">
                                <img src="{{ asset('assets/img/about0.jpg') }}" alt="Tractor">
                            </div>
                            <div class="about-img-item">
                                <img src="{{ asset('assets/img/about1.jpg') }}" alt="Mini Tractor Loader">
                            </div>
                            <div class="about-img-item">
                                <img src="{{ asset('assets/img/about2.jpg') }}" alt="Refuse Compactor">
                            </div>
                            <div class="about-img-item">
                                <img src="{{ asset('assets/img/about3.jpg') }}" alt="TryCycle with dustbin">
                            </div>
                            <div class="about-img-item">
                                <img src="{{ asset('assets/img/about4.jpg') }}" alt="Water Tanker on Single Axle Trailer">
                            </div>
                        </div>
                        <div class="about-shape ">
                            <img src="{{ asset('assets/img/about2.png') }}" alt="About">
                            <img src="{{ asset('assets/img/about4.png') }}" alt="About">
                            <img src="{{ asset('assets/img/about5.png') }}" alt="About">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End About -->

    <!-- Service -->
    <section class="service-area pt-100 pb-70">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Services</span>
                <h2>Services We Offer You From Our <span>Company</span></h2>
            </div>
            <div class="row">
                <div class="col-sm-6 col-lg-4">
                    <div class="service-item">
                        <img src="{{ asset('assets/img/service-shape.png') }}" alt="Service">
                        <img src="{{ asset('assets/img/service-shape2.png') }}" alt="Service">
                        <i class="flaticon-mechanical-arm"></i>
                        <h3>
                            <a href="Tractors_&_Tractor_Solutions.html">Tractors & Tractor Solutions</a>
                        </h3>
                        <p>Your one-stop destination for tractors from top-performing brands. Power, efficiency, and
                            choice—designed to work as hard as you do.</p>
                        <a class="service-link" href="Tractors_&_Tractor_Solutions.html">Read More</a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="service-item">
                        <img src="{{ asset('assets/img/service-shape.png') }}" alt="Service">
                        <img src="{{ asset('assets/img/service-shape2.png') }}" alt="Service">
                        <i class='bx bx-bulb'></i>
                        <h3>
                            <a href="{{ route('our-products.tractor-attached-equipment') }}">Tractor-Attached Equipment</a>
                        </h3>
                        <p>Upgrade your tractor with powerful, precision-engineered attachments. Smart solutions that
                            maximize output and reduce manual effort.</p>
                        <a class="service-link" href="{{ route('our-products.tractor-attached-equipment') }}">Read More</a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="service-item">
                        <img src="{{ asset('assets/img/service-shape.png') }}" alt="Service">
                        <img src="{{ asset('assets/img/service-shape2.png') }}" alt="Service">
                        <i class="flaticon-automation"></i>
                        <h3>
                            <a href="{{ route('our-products.sanitation-utility-vehicles') }}">Public Sanitation Solutions</a>
                        </h3>
                        <p>Modern equipment for sanitation and municipal services. Ensuring cleanliness, efficiency, and
                            reliability.</p>
                        <a class="service-link" href="{{ route('our-products.sanitation-utility-vehicles') }}">Read More</a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="service-item">
                        <img src="{{ asset('assets/img/service-shape.png') }}" alt="Service">
                        <img src="{{ asset('assets/img/service-shape2.png') }}" alt="Service">
                        <i class="flaticon-lab-tool"></i>
                        <h3>
                            <a href="{{ route('our-products.agricultural-machinery-tools') }}">Agricultural Machinery</a>
                        </h3>
                        <p>Advanced agricultural machinery and tools supporting rural development. Engineered for
                            performance, durability, and ease of use.</p>
                        <a class="service-link" href="{{ route('our-products.agricultural-machinery-tools') }}">Read More</a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="service-item">
                        <img src="{{ asset('assets/img/service-shape.png') }}" alt="Service">
                        <img src="{{ asset('assets/img/service-shape2.png') }}" alt="Service">
                        <i class="flaticon-oil-drill"></i>
                        <h3>
                            <a href="{{ route('our-products.micro-irrigation-systems') }}">Micro-Irrigation Systems</a>
                        </h3>
                        <p>Efficient micro-irrigation systems for optimal water management. Designed to enhance crop
                            yield and conserve water.</p>
                        <a class="service-link" href="{{ route('our-products.micro-irrigation-systems') }}">Read More</a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="service-item">
                        <img src="{{ asset('assets/img/service-shape.png') }}" alt="Service">
                        <img src="{{ asset('assets/img/service-shape2.png') }}" alt="Service">
                        <i class="flaticon-robotic-arm"></i>
                        <h3>
                            <a href="{{ route('our-products.food-processing-machines-and-equipment') }}">Food Processing Machines</a>
                        </h3>
                        <p>Efficient food processing machines for hygienic and safe production. Designed to improve
                            productivity and maintain quality standards.</p>
                        <a class="service-link" href="{{ route('our-products.food-processing-machines-and-equipment') }}">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Service -->

    <!-- Counter -->
    <section class="counter-area pt-100">
        <div class="container">
            <div class="row align-iems-center">
                <div class="col-lg-5">
                    <div class="counter-text">
                        <h2>We have completed several successful client projects across India.</h2>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="row">
                        <div class="col-sm-4 col-lg-4">
                            <div class="counter-item">
                                <h3>
                                    <span class="odometer" data-count="1500">00</span>
                                </h3>
                                <p class="txtcnt">HAPPY CLIENTS</p>
                            </div>
                        </div>
                        <div class="col-sm-4 col-lg-4">
                            <div class="counter-item">
                                <h3>
                                    <span class="odometer" data-count="150">00</span>
                                </h3>
                                <p class="txtcnt">WORKERS</p>
                            </div>
                        </div>
                        <div class="col-sm-4 col-lg-4">
                            <div class="counter-item">
                                <h3>
                                    <span class="odometer" data-count="100">00</span>
                                </h3>
                                <p class="txtcnt">EXPERT</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Counter -->

    <!-- Foreign -->
    <div class="foreign-area">
        <div class="container-fluid">
            <div class="foreign-slider owl-theme owl-carousel">
                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.tractor-solutions') }}">
                        <img src="{{ asset('assets/img/Services/Tractors.png') }}" alt="Tractors">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.tractor-solutions') }}">Tractors</a>
                        </h3>
                    </div>
                </div>


                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.food-processing-machines-and-equipment') }}">
                        <img src="{{ asset('assets/img/Services/Flour-Mill.png') }}" alt="Flour Mill">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.food-processing-machines-and-equipment') }}">Flour Mill</a>
                        </h3>
                    </div>
                </div>

                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.food-processing-machines-and-equipment') }}">
                        <img src="{{ asset('assets/img/Services/Rice-Mill.png') }}" alt="Rice Mill">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.food-processing-machines-and-equipment') }}">Rice Mill</a>
                        </h3>
                    </div>
                </div>

                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.food-processing-machines-and-equipment') }}">
                        <img src="{{ asset('assets/img/Services/Oil-Mill.png') }}" alt="Oil Mill">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.food-processing-machines-and-equipment') }}">Oil Mill</a>
                        </h3>
                    </div>
                </div>


                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.micro-irrigation-systems') }}">
                        <img src="{{ asset('assets/img/Services/drip-irrigation-system.png') }}" alt="Drip Irrigation System">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.micro-irrigation-systems') }}">Drip Irrigation System</a>
                        </h3>
                    </div>
                </div>
                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.tractor-attached-equipment') }}">
                        <img src="{{ asset('assets/img/Services/Hydraulic-Tractor-Trailer.png') }}" alt="Hydraulic Tractor Trailer">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.tractor-attached-equipment') }}">Hydraulic Tractor Trailer</a>
                        </h3>
                    </div>
                </div>
                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.tractor-attached-equipment') }}">
                        <img src="{{ asset('assets/img/Services/Manual-Tractor-Trailer.png') }}" alt="Manual Tractor Trailer">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.tractor-attached-equipment') }}">Manual Tractor Trailer</a>
                        </h3>
                    </div>
                </div>
                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.tractor-attached-equipment') }}">
                        <img src="{{ asset('assets/img/Services/Mini-Tractor-Loader.png') }}" alt="Mini Tractor Loader">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.tractor-attached-equipment') }}">Mini Tractor Loader</a>
                        </h3>
                    </div>
                </div>
                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.sanitation-utility-vehicles') }}">
                        <img src="{{ asset('assets/img/Services/Refuse-Compactor.png') }}" alt="Refuse Compactor">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.sanitation-utility-vehicles') }}">Refuse Compactor</a>
                        </h3>
                    </div>
                </div>
                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.tractor-attached-equipment') }}">
                        <img src="{{ asset('assets/img/Services/Water-Tanker.png') }}" alt="Water Tanker">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.tractor-attached-equipment') }}">Water Tanker</a>
                        </h3>
                    </div>
                </div>
                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.agricultural-machinery-tools') }}">
                        <img src="{{ asset('assets/img/Services/Cattle-Catcher.png') }}" alt="Cattle Catcher">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.agricultural-machinery-tools') }}">Cattle Catcher</a>
                        </h3>
                    </div>
                </div>

                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.sanitation-utility-vehicles') }}">
                        <img src="{{ asset('assets/img/Services/Bin-Dumper-Placer.png') }}" alt="Bin Dumper Placer">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.sanitation-utility-vehicles') }}">Bin Dumper Placer</a>
                        </h3>
                    </div>
                </div>

                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.sanitation-utility-vehicles') }}">
                        <img src="{{ asset('assets/img/Services/Fogging-Machine.png') }}" alt="Barrel Fogging Machine">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.sanitation-utility-vehicles') }}">Barrel Fogging Machine</a>
                        </h3>
                    </div>
                </div>

                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.agricultural-machinery-tools') }}">
                        <img src="{{ asset('assets/img/Services/Hand-Cart.png') }}" alt="Double Wheel Barrow or Hand Cart">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.agricultural-machinery-tools') }}">Double Wheel Barrow or Hand Cart</a>
                        </h3>
                    </div>
                </div>

                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.rural-utility-mobility-equipment') }}">
                        <img src="{{ asset('assets/img/Services/E-cart-for-Garbage.png') }}"
                            alt="E-cart for Garbage With or Without Tipping Facility">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.rural-utility-mobility-equipment') }}">E-cart for Garbage With or Without
                                Tipping Facility</a>
                        </h3>
                    </div>
                </div>

                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.sanitation-utility-vehicles') }}">
                        <img src="{{ asset('assets/img/Services/Mobile-Toilet.png') }}" alt="Mobile Toilet">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.sanitation-utility-vehicles') }}">Mobile Toilet</a>
                        </h3>
                    </div>
                </div>

                <div class="foreign-item cost-img">
                    <a href="{{ route('our-products.rural-utility-mobility-equipment') }}">
                        <img src="{{ asset('assets/img/Services/Rikshaw-with-Dustbin.png') }}" alt="Rikshaw with Dustbin">
                    </a>
                    <div class="foreign-bottom">
                        <h3>
                            <a href="{{ route('our-products.rural-utility-mobility-equipment') }}">Rikshaw with Dustbin</a>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Foreign -->

    <!-- Team -->
    <section class="team-area">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">Team</span>
                <h2>Our Expert Team</h2>
            </div>
            <div class="row">
                <div class="col-sm-12 col-lg-12">
                    <div class="team-item cost-img">
                        <img src="{{ asset('assets/img/ourteam.jpg') }}" alt="Team" class="cost-img">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Team -->

    <!-- Benefit -->
    <section class="benefit-area">
        <div class="container">
            <div class="benefit-content">
                <div class="section-title">
                    <h2>Why Pooja Industries Is the Right Choice.</h2>
                </div>
                <p>Pooja Industries is committed to supporting clean India initiatives, sustainable agriculture, rural
                    livelihoods, and food processing growth through structured, government-aligned solutions.</p>
                <div class="row">
                    <div class="col-sm-6 col-lg-6">
                        <div class="benefit-inner">
                            <i class="flaticon-darts"></i>
                            <h4>Government-authorized and scheme-aligned organization</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-6">
                        <div class="benefit-inner">
                            <i class="flaticon-customer"></i>
                            <h4>Wide product range approved for rural &amp; municipal use</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-6">
                        <div class="benefit-inner">
                            <i class="flaticon-security-purposes"></i>
                            <h4>Trusted partner for government and institutional projects</h4>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-6">
                        <div class="benefit-inner">
                            <i class="flaticon-artificial-intelligence"></i>
                            <h4>End-to-end support under one roof</h4>
                        </div>
                    </div>
                </div>
                <a class="cmn-btn" href="#">
                    Know Details
                    <i class='bx bx-right-arrow-alt'></i>
                </a>
                <div class="benefit-shape">
                    <img src="{{ asset('assets/img/benefit-shape.png') }}" alt="Benefit">
                </div>
            </div>
        </div>
    </section>
    <!-- End Benefit -->

    <!-- Partner -->
    <section class="partner-area pb-100">
        <div class="container">
            <div class="partner-wrap">
                <div class="partner-shape">
                    <img src="{{ asset('assets/img/partner-shape.png') }}" alt="Partner">
                </div>
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="partner-content">
                            <div class="section-title">
                                <h2>Looking for a Reliable & Stable partner</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="partner-btn">
                            <a class="cmn-btn" href="{{ route('contact') }}">
                                Contact Us
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Partner -->

    <!-- Cost -->
    <section class="cost-area pb-100">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="cost-content">
                        <div class="section-title">
                            <span class="sub-title">Testimonial</span>
                        </div>
                        <div class="offer-slider owl-theme owl-carousel">
                            <div class="offer-item">
                                <div class="offer-bottom">
                                    <h3>Transformative Support and Quality Solutions</h3>
                                    <p style="text-align: justify;">Working with Pooja Industries has truly transformed
                                        our small food processing unit. Their expertise in micro-irrigation
                                        and machinery, along with timely guidance under the PMFME Scheme, helped us
                                        enhance productivity and grow sustainably.
                                        Their team is professional and genuinely dedicated to farmers’ success.</p>
                                </div><br>
                                <div class="offer-shape">
                                    -- <strong>Rajesh Kumar</strong>, Food Processing Entrepreneur, Uttar Pradesh
                                </div>
                            </div>
                            <div class="offer-item">
                                <div class="offer-bottom">
                                    <h3>Reliable Agricultural Machinery Partner</h3>
                                    <p style="text-align: justify;">Pooja Industries provided us with high-quality
                                        agricultural machinery and equipment that has significantly
                                        boosted our productivity. Their service is reliable, and they guided us
                                        throughout the decision-making process.
                                        A trusted partner for any agricultural venture.</p>
                                </div><br>
                                <div class="offer-shape">
                                    -- <strong>Sunita Devi</strong>, Farmer & Business Owner, Lucknow
                                </div>
                            </div>


                            <div class="offer-item">
                                <div class="offer-bottom">
                                    <h3>Reliable Agricultural Machinery Partner</h3>
                                    <p style="text-align: justify;">Pooja Industries provided us with high-quality
                                        agricultural machinery and equipment that has significantly
                                        boosted our productivity. Their service is reliable, and they guided us
                                        throughout the decision-making process.
                                        A trusted partner for any agricultural venture.</p>
                                </div><br>
                                <div class="offer-shape">
                                    -- <strong>Vikas Singh</strong>, Farmer & Irrigation Client, Kanpur
                                </div>
                            </div>

                            <div class="offer-item">
                                <div class="offer-bottom">
                                    <h3>Professional and Knowledgeable Team</h3>
                                    <p style="text-align: justify;">The team at Pooja Industries was knowledgeable,
                                        responsive, and solution-oriented. They helped us select the
                                        right machinery for our farm needs and provided ongoing support. We’re extremely
                                        satisfied with the results.</p>
                                </div><br>
                                <div class="offer-shape">
                                    -- <strong>Neha Sharma</strong>, Agricultural Entrepreneur, Barabanki
                                </div>
                            </div>

                            <div class="offer-item">
                                <div class="offer-bottom">
                                    <h3>Empowering Small-Scale Farmers</h3>
                                    <p style="text-align: justify;">As a small-scale farmer, I needed equipment that
                                        was durable, efficient, and easy to use. Pooja Industries delivered
                                        on all fronts and guided me through every step. My farm operations are now
                                        smoother and more productive.</p>
                                </div><br>
                                <div class="offer-shape">
                                    -- <strong>Anil Yadav</strong>, Farmer, Sitapur
                                </div>
                            </div>

                            <div class="offer-item">
                                <div class="offer-bottom">
                                    <h3>Trusted Partner for Growth</h3>
                                    <p style="text-align: justify;">Pooja Industries supported us from planning to
                                        execution for our agro-based project. Their guidance on machinery
                                        selection and government schemes made the entire process smooth and hassle-free.
                                        A dependable company that truly
                                        understands farmers and rural entrepreneurs.</p>
                                </div><br>
                                <div class="offer-shape">
                                    -- <strong>Amit Verma</strong>, Agro Entrepreneur, Raebareli
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="cost-img">
                        <img src="{{ asset('assets/img/cost.jpg') }}" alt="Cost">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Cost -->
    <script>
        let proSlides = document.querySelectorAll(".pro-slide");
        let currentIndex = 0;
 
        function showProSlide(index) {
            proSlides.forEach(slide => slide.classList.remove("active"));
            proSlides[index].classList.add("active");
        }
 
        if (proSlides.length > 1) {
            document.querySelector(".next").onclick = function () {
                currentIndex = (currentIndex + 1) % proSlides.length;
                showProSlide(currentIndex);
            }
 
            document.querySelector(".prev").onclick = function () {
                currentIndex = (currentIndex - 1 + proSlides.length) % proSlides.length;
                showProSlide(currentIndex);
            }
 
            setInterval(() => {
                currentIndex = (currentIndex + 1) % proSlides.length;
                showProSlide(currentIndex);
            }, 5000);
        }
    </script>
 
@endsection