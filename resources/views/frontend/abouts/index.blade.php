@extends('frontend.layouts.app')

@section('content')
    <!-- Page Title -->
    <div class="page-title-area">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-item">
                        <h2>
                            About</h2>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a> </li>
                            <li><span>/</span> </li>
                            <li>About </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Title -->
    <!-- About -->
    <section class="about-area ptb-100">
        <div class="container">
            <div class="row align-iems-center">
                <div class="col-lg-6">
                    <div class="section-title">
                        <span class="sub-title">About Us</span>
                        <h2>
                            A Government Authorized District Resource Organization under PMFME Scheme</h2>
                    </div>
                    <div class="about-content">
                        <p>
                            Pooja Industries is a Government Authorized DRO under the PMFME Scheme and a trusted
                            supplier of agricultural machinery and micro-irrigation systems. We support micro
                            food processing entrepreneurs with financial and technical guidance while delivering
                            innovative irrigation solutions that enhance crop productivity and optimize water
                            usage. Committed to sustainability and rural development, we actively contribute
                            to agriculture, livelihood, and education initiatives across Uttar Pradesh. We proudly
                            associate with leading brands like Sonalika, Mahindra & Mahindra, Escorts Kubota,
                            Eicher Motors, and Swaraj Tractors to deliver reliable and innovative agricultural
                            solutions to farmers across Uttar Pradesh.</p>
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
    <!-- End About -->
    <!-- Job -->
    <div class="job-area job-area-two job-area-three py-5">
        <div class="container-fluid">
            <div class="row m-0">
                <div class="col-lg-6">
                    <div class="job-img">
                        <img src="{{ asset('assets/img/about-job-main.jpg') }}" alt="Job">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="job-content">
                        <div class="section-title">
                            <h2>
                                Our Association with Government Programs</h2>
                        </div>
                        <p>
                            We work in alignment with Government of India and State Government initiatives focused
                            on rural and agricultural growth. Our role includes equipment supply, technical
                            guidance, beneficiary support, and compliance assistance, ensuring alignment with
                            scheme norms and project requirements.</p>
                        <ul>
                            <li><i class='bx bx-check'></i>Rural Development</li>
                            <li><i class='bx bx-check'></i>Sanitation & Cleanliness</li>
                            <li><i class='bx bx-check'></i>Agricultural Modernization</li>
                            <li><i class='bx bx-check'></i>Food Processing</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Job -->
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

    <section class="testimonial-area ptb-100">
        <div class="testimonial-shape">
            <img src="{{ asset('assets/img/testimonial-bg.png') }}" alt="Testimonial">
        </div>
        <div class="container">

            <div class="testimonial-slider owl-theme owl-carousel">
                <div class="testimonial-item">
                    <div class="section-title">
                        <h2>Our Vision</h2>
                    </div>
                    <div class="testimonial-top">
                        <p>At Pooja industries, our mission is to empower farmers worldwide by delivering reliable,
                            high-performance agricultural machinery, drip irrigation solutions and machinery equipment
                            that enhances productivity, improves livelihoods, and sustains the planet. We are driven by
                            a passion for innovation, a dedication to quality, and a deep-rooted commitment to the
                            farming community.Pooja industries is renowned for its commitment to excellence,
                            technological prowess, and customer-centric approach. we strive to contribute to the growth
                            and resilience of the agricultural and allied sectors while promoting environmental
                            stewardship.</p>
                    </div>
                </div>
                <div class="testimonial-item">

                    <div class="section-title">
                        <h2>Our Mission</h2>
                    </div>
                    <div class="testimonial-top">
                        <p>Aligned with the vision of the PMFME Scheme, Pooja Industries aims to foster the growth and
                            formalization of micro food processing enterprises across India. We are committed to
                            providing these enterprises with the necessary tools, technologies, and support to enhance
                            their competitiveness, productivity, and sustainability.Through our innovative solutions, we
                            strive to empower farmers, food processors, and entrepreneurs to thrive in a rapidly
                            evolving market landscape. We are dedicated to creating value for our stakeholders while
                            contributing to the overall growth and prosperity of the agriculture sector.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="journey-section py-3">
        <div class="container">

            <!-- Section Title -->
            <div class="">
                <h2 class="journey-title">Our Raising Journey</h2>
                <p class="journey-subtitle txtaln">
                    Pooja industry started journey with vision of environmental and social reform , celebrates 11 years of
                    its incredible journey guided by the vision of its founder, Shri Chandrasen Rai, it is a matter of
                    immense pride to witness the remarkable progress. Founded in the year 2016, it is an inspiring and
                    successful business story that blends a remarkable history and legacy with visionary growth.
                </p>
            </div>

            <div class="timeline">

                <!-- Timeline Item 1 -->
                <div class="timeline-item">
                    <div class="timeline-year">
                        <span>2016-</span>
                        <span>2019</span>

                    </div>

                    <div class="timeline-content">
                        <h5>Shri Ramji Foundation – Organic Farming</h5>
                        <p class="txtaln">
                            The Group’s remarkable journey began in Gorakhpur and evolved into
                            a tale of extraordinary success in Organic farming across UP.
                            Agriculture, Livelihood, and Education projects were initiated
                            with modern processing techniques.
                        </p>
                    </div>
                </div>

                <!-- Timeline Item 2 -->
                <div class="timeline-item">
                    <div class="timeline-year">

                        <span>2019-</span>
                        <span>2022</span>
                    </div>

                    <div class="timeline-content">
                        <h5>Authorized Supplier under PMKSY</h5>
                        <p class="txtaln">
                            Under PMKSY scheme, Pooja Industry supplied drip irrigation,
                            sprinklers, filters, controllers and accessories across
                            multiple districts contributing to India’s agricultural growth.
                        </p>
                    </div>
                </div>


                <div class="timeline-item">
                    <div class="timeline-year">

                        <span>2022-</span>
                        <span>2025</span>
                    </div>

                    <div class="timeline-content">
                        <h5>Authorized Supplier under PMKSY</h5>
                        <p class="txtaln">
                            Under PMKSY scheme, Pooja Industry supplied drip irrigation,
                            sprinklers, filters, controllers and accessories across
                            multiple districts contributing to India’s agricultural growth.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>
    <!-- Offer -->

    <!-- End Offer -->
@endsection
