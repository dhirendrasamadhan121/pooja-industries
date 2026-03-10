    <!-- Start Navbar Area -->
    <div class="navbar-area sticky-top">
        <!-- Mobile Device -->
        <div class="mobile-nav">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo">
            </a>
        </div>

        <!-- Desktop Device -->
        <div class="main-nav">
            <div class="container">
                <nav class="navbar navbar-expand-md navbar-light">
                    <a class="navbar-brand" href="{{ route('home') }}">
                        <img src="{{ asset('assets/img/logo.png') }}" class="main-logo" alt="Logo">
                        <img src="{{ asset('assets/img/logo-three.png') }}" class="white-logo" alt="Logo">
                    </a>
                    <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a href="#" class="nav-link dropdown-toggle">About <i
                                        class='bx bx-chevron-down'></i></a>
                                <ul class="dropdown-menu" style="width: 7px; padding: 17px;">
                                    <li class="nav-item">
                                        <a href="{{ route('about') }}" class="nav-link">About</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('about.certifications') }}" class="nav-link">Documents</a>
                                    </li>
                                </ul>
                            </li>

                            <li class="nav-item">
                                <a href="#" class="nav-link dropdown-toggle">Our Work <i
                                        class='bx bx-chevron-down'></i></a>
                                <ul class="dropdown-menu">
                                    <li class="nav-item">
                                        <a href="{{ route('our-works.pmfms') }}" class="nav-link">PMFME</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('our-works.pmksy') }}" class="nav-link">PMKSY</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('our-works.gem-supply') }}" class="nav-link">GEM Supply</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('our-works.livelihood') }}" class="nav-link">Livelihood</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link dropdown-toggle">Our Products <i
                                        class='bx bx-chevron-down'></i></a>
                                <ul class="dropdown-menu">
                                    <li class="nav-item">
                                        <a href="{{ route('our-products.tractor-solutions') }}"
                                            class="nav-link">Tractors &
                                            Tractor Solutions</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('our-products.tractor-attached-equipment') }}"
                                            class="nav-link">Tractor Attached
                                            Equipment</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('our-products.sanitation-utility-vehicles') }}"
                                            class="nav-link">Sanitation &
                                            Utility Vehicles</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('our-products.agricultural-machinery-tools') }}"
                                            class="nav-link">Agricultural
                                            Machinery & Tools</a>
                                    </li>


                                    <li class="nav-item">
                                        <a href="{{ route('our-products.micro-irrigation-systems') }}"
                                            class="nav-link">Micro
                                            Irrigation Systems</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('our-products.rural-utility-mobility-equipment') }}"
                                            class="nav-link">Rural
                                            Utility & Mobility Equipment</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('our-products.food-processing-machines-and-equipment') }}"
                                            class="nav-link">Food
                                            Processing Machines & Equipment</a>
                                    </li>

                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link dropdown-toggle">Gallery <i
                                        class="bx bx-chevron-down"></i></a>
                                <ul class="dropdown-menu" style="width: 7px; padding: 17px;">
                                    <li class="nav-item">
                                        <a href="{{ route('gallery.photo') }}" class="nav-link">Photo</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('gallery.media') }}" class="nav-link">Media</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('gallery.video') }}" class="nav-link">Video</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('blog') }}" class="nav-link">Blog</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('contact') }}" class="nav-link">Contact</a>
                            </li>
                        </ul>
                        <div class="side-nav">
                            <a href="{{ route('get-quote') }}">Get A Quote</a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- End Navbar Area -->
