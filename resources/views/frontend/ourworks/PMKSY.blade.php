@extends('frontend.layouts.app')

@section('content')
    <!-- Page Title -->
    <div class="page-title-area3">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-item">
                        <h2>
                            Our PMKSY</h2>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a> </li>
                            <li><span>/</span> </li>
                            <li>PMKSY </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Title -->
    <!-- About -->

    <!-- End About -->
    <!-- Job -->

    <!-- End Job -->
    <!-- Counter -->

    <!-- End Counter -->



    <!-- Offer -->




    <div class="service-details-area pt-100 pb-70 padd1">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="service-details-item">
                        <div class="section-title2 ">
                            <span class="sub-title2">PMKSY</span>
                            <h2>Pradhan Mantri Krishi Sinchai Yojana</h2>
                        </div>
                        <div class="service-details-img pmksy-text">

                            <p>The major objective of PMKSY is to achieve convergence
                                of investments in irrigation at the field level, expand cultivable
                                area under assured irrigation, improve on-farm water use efficiency
                                to reduce wastage of water, enhance the adoption of precision-irrigation
                                and other water saving technologies (More crop per drop), enhance recharge
                                of aquifers and introduce sustainable water conservation practices by exploring
                                the feasibility of reusing treated municipal waste water for peri-urban agriculture
                                and attract greater private investment in precision irrigation system. Initially Serves
                                as the portal for all the Components of PMKSY scheme. Since PDMC scheme is implementing
                                under RKVY, Now serving as portal for Per Drop More Crop Scheme for obtaining Physical
                                progress as well DBT data from States and its reporting, dissemination of other aspects
                                of the scheme.</p>

                            <p>PMKSY has been conceived amalgamating ongoing
                                schemes viz. Accelerated Irrigation Benefit Programme
                                (AIBP) of the Ministry of Water Resources,
                            </p>

                            <!-- Hidden Text -->
                            <!--<div id="moreText" style="display:none;">-->
                            <p>
                                River Development
                                & Ganga Rejuvenation (MoWR,RD&GR), Integrated Watershed Management
                                Programme (IWMP) of Department of Land Resources (DoLR) and the On Farm
                                Water Management (OFWM) of Department of Agriculture and Cooperation (DAC).
                                The scheme will be implemented by Ministries of Agriculture, Water Resources
                                and Rural Development. Ministry of Rural Development is to mainly undertake rain
                                water conservation, construction of farm pond, water harvesting structures,small check dams
                                and contour bunding etc. MoWR, RD &GR, is to undertake various measures
                                for creation of assured irrigation source, construction of diversion canals, field
                                channels, water diversion/lift irrigation, including development of water distribution
                                systems. Ministry of Agriculture will promote efficient water conveyance and precision
                                water application devices like drips, sprinklers, pivots, rain-guns in the farm “(Jal
                                Sinchan)”,
                                construction of micro-irrigation structures to supplement source creation activities,
                                extension
                                activities for promotion of scientific moisture conservation and agronomic measures.</p>

                            <p>Programme architecture
                                of PMKSY will be to adopt
                                a ‘decentralized State level planning
                                and projectised execution’ structure
                                that will allow States to draw up their
                                own irrigation development plans based
                                on District Irrigation Plan (DIP) and State
                                Irrigation Plan (SIP).</p>

                            <P>Programme architecture of PMKSY will be to adopt a ‘decentralized State level planning
                                and projectised execution’ structure that will allow States to draw up their own irrigation

                                development plans based on District Irrigation Plan (DIP) and State Irrigation Plan (SIP).
                                It will be operative as convergence platform for all water sector activities including
                                drinking water & sanitation, MGNREGA, application of science & technology etc. through
                                comprehensive plan. State Level Sanctioning Committee (SLSC) chaired by the Chief Secretary
                                of the State will be vested with the authority to oversee its implementation and sanction
                                projects.</P>
                            <P>The programme will be supervised and monitored by an Inter-Ministerial
                                National Steering Committee (NSC) will be constituted under the Chairmanship of
                                Prime Minister with Union Ministers from concerned Ministries. A National Executive
                                Committee (NEC) will be constituted under the Chairmanship of Vice Chairman, NITI Aayog
                                to oversee programme implementation, allocation of resources, inter ministerial
                                coordination,
                                monitoring & performance assessment, addressing administrative issues etc.</P>
                            <!---- </div>-->

                            <!-- Button -->
                            <!---- <span id="readMoreBtn" onclick="toggleReadMore()">Read More</span>-->




                        </div>

                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="service-details-item">
                        <div class="service-details-cat">
                            <h3>Components of the Scheme</h3>
                            <ul>
                                <li>
                                    <a href="#">Enhance irrigation & water efficiency.</a>

                                </li>
                                <li>
                                    <a href="#">AIBP, IWMP & OFWM integration.</a>
                                </li>
                                <li>
                                    <a href="#">Executed via state & district planning.</a>
                                </li>
                                <li>
                                    <a href="#">Supervised by NSC & NEC committees.</a>
                                </li>

                            </ul>
                        </div>



                        <img src="{{ asset('assets/img/Pradhan-Mantri-Krishi-Sinchai-Yojana.jpg') }}"
                            class="img-fluid1 zoom-img1" data-bs-toggle="modal" data-bs-target="#imageModal"
                            onclick="showImage(this)" alt="PMKSY">

                    </div>
                </div>
            </div>
        </div>
    </div>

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
    <!-- End Offer -->
@endsection
