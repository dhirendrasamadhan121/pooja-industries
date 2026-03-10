@extends('frontend.layouts.app')

@section('content')
    <!-- Page Title -->
    <div class="page-title-area7">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-item">
                        <h2>
                            Our Sanitation & Utility Vehicles</h2>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a> </li>
                            <li><span>/</span> </li>
                            <li>Our Sanitation & Utility Vehicles </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Title -->




    <!-- Offer -->

    <!-- Image Zoom Modal -->







    <!-- Image Zoom Modal -->
    <section class="testimonial-area1 ptb-100">
        <div class="container">

            <div class="section-title1">
                <span class="sub-title txtclr">Vehicles</span>
                <h2>Our Sanitation & Utility Vehicles</h2>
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
                            <h2>E-Cart Garbage</h2>
                        </div>
                        <p>E-Cart Garbage vehicles are specialized,
                            battery-operated three-wheeled vehicles
                            designed for eco-friendly,last-mile waste
                            collection, particularly in narrow urban lanes.
                            These low-maintenance, electric vehicles feature
                            durable, often hydraulic-tipping bins, reducing manual
                            labor for municipal corporations,, and typically carry
                            300-1000 kg with speeds around
                            .</p>



                    </div>
                </div>
                <div class="col-sm-4 col-lg-6 mb-4">
                    <div class="cost-img">
                        <img src="{{ asset('assets/img/E-Cart Garbage.jpg') }}" class="img-fluid1 zoom-img1"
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
                        <img src="{{ asset('assets/img/Bin-Dumper-Place1.jpg') }}" class="img-fluid zoom-img1"
                            data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)"
                            alt="Bin Dumper Place">
                    </div>
                </div>

                <!-- Text -->
                <div class="col-sm-4 col-lg-6 mb-4">
                    <div class="cost-content">
                        <div class="section-title">
                            <span class="sub-title">Vehicles</span>
                            <h2>Single / Twin Bin Dumper</h2>
                        </div>
                        <p>
                            Single and twin bin dumper
                            placers are specialized hydraulic
                            garbage handling systems, typically
                            mounted on LCV/MCV truck chassis,
                            designed for efficient waste collection
                            in urban areas. They feature 1.5 to 8 cubic
                            meter capacity containers that are lifted,
                            transported to disposal sites, and tipped hydraulically.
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
                            <span class="sub-title">Vehicles</span>
                            <h2>Refuse Compactor</h2>
                        </div>
                        <p>A refuse compactor is a
                            machine that uses hydraulic,
                            mechanical, or pneumatic force to
                            compress waste, significantly reducing
                            its volume to optimize storage space and
                            lower transport costs. Used in residential,
                            industrial, and municipal settings, they are
                            essential for efficient waste management, often
                            reducing waste volume by a factor of three. </p>



                    </div>
                </div>
                <div class="col-sm-4 col-lg-6 mb-4">
                    <div class="cost-img">
                        <img src="{{ asset('assets/img/Refuse-Compactor1.jpg') }}" class="img-fluid1 zoom-img1"
                            data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)"
                            alt="Refuse Compactor">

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
                        <img src="{{ asset('assets/img/Mobile-Toile-Van.jpg') }}" class="img-fluid zoom-img1"
                            data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)"
                            alt="Mobile Toilet"">
                    </div>
                </div>

                <!-- Text -->
                <div class="col-sm-4 col-lg-6 mb-4">
                    <div class="cost-content">
                        <div class="section-title">
                            <span class="sub-title">Vehicles</span>
                            <h2>Mobile Toilet Van</h2>
                        </div>
                        <p>Mobile toilet vans are self-contained,
                            portable sanitation units built onto
                            trailer chassis, designed for easy
                            transportation to events, construction sites,
                            and public areas. Featuring multiple cabins,
                            these durable FRP (Fiber-Reinforced Plastic) units
                            offer hygienic solutions with built-in water tanks,
                            septic tanks, electric lighting, and, in some cases,
                            luxury AC amenities. </p>



                    </div>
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
                            <span class="sub-title">Vehicles</span>
                            <h2>Single / Double Barrel Fogging Machines</h2>
                        </div>
                        <p>A fogging machine, or fog generator,
                            is a device that creates a fine mist
                            or dense vapor to disperse disinfectants,
                            sanitizers, insecticides, or odor-control agents,
                            often used for sanitization, pest control (mosquitoes),
                            and odor removal. They work by breaking down liquid solutions
                            into micro-droplets (aerosols), reaching areas conventional
                            sprays cannot.</p>



                    </div>
                </div>
                <div class="col-sm-4 col-lg-6 mb-4">
                    <div class="cost-img">
                        <img src="{{ asset('assets/img/fogging_machine1.jpg') }}" class="img-fluid1 zoom-img1"
                            data-bs-toggle="modal" data-bs-target="#imageModal" onclick="showImage(this)" alt="Cost">

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Offer -->
@endsection
