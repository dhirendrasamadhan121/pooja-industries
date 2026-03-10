@extends('frontend.layouts.app')

@section('content')
    <!-- Page Title -->
    <div class="page-title-area11">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-item">
                        <h2>Get Quote</h2>
                        <ul>
                            <li>
                                <a href="{{ route('home') }}">Home</a>
                            </li>
                            <li>
                                <span>/</span>
                            </li>
                            <li>
                                Get Quote
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Title -->

    <section class="quote-section">
        <div class="quote-wrapper">

        @if(session('success'))
            <div class="alert alert-success" id="successMessage">
                {{ session('success') }}
            </div>

            <script>
                setTimeout(function() {
                    let msg = document.getElementById('successMessage');
                    if(msg){
                        msg.style.display = 'none';
                    }
                }, 10000);
            </script>

        @endif

            <h2><!--Apply for Government Scheme / Machinery Enquiry-->Request a free quote</h2>

            <form id="industryForm" action="{{ route('get-quote-store') }}" method="POST">
                @csrf
                <div class="form-grid">

                    <!-- Basic Details -->
                    <input type="text" name="name" id="name" placeholder="Full Name" required>
                    <input type="tel" name="contact_number" id="contact_number" placeholder="Mobile Number" required>

                    <input type="email" name="email" id="email" placeholder="Email Address">
                    <input type="text" name="district" id="district" placeholder="District (Uttar Pradesh)" required>

                    <select name="product" id="product" required>
                        <option value="">Select Product</option>
                        <option value="Tractors & Tractor Solutions">Tractors & Tractor Solutions</option>
                        <option value="Tractor Attached Equipment">Tractor Attached Equipment</option>
                        <option value="Sanitation & Utility Vehicles">Sanitation & Utility Vehicles</option>
                        <option value="Agricultural Machinery & Tools">Agricultural Machinery & Tools</option>
                        <option value="Micro Irrigation Systems">Micro Irrigation Systems</option>
                        <option value="Rural Utility & Mobility Equipment">Rural Utility & Mobility Equipment</option>
                        <option value="Food Processing Machines & Equipment">Food Processing Machines & Equipment</option>
                    </select>

                    <select name="preferred_timeline" id="preferred_timeline" required>
                        <option value="">Preferred Timeline</option>
                        <option value="Immediately">Immediately</option>
                        <option value="1-3 Months">1-3 Months</option>
                        <option value="3-6 Months">3-6 Months</option>
                    </select>
                </div>
                <textarea name="message" id="message" placeholder="Write your project details here (optional)"></textarea>

                <div class="submit-area">
                    <button type="submit" class="submit-btn">
                        <span class="arrow-circle">➜</span>
                        Submit
                    </button>
                </div>

            </form>

        </div>
    </section>

    <!-- End Contact -->

    <!-- Map -->
    <section class="map-section">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.7192358334655!2d80.947989175357!3d26.912404260103923!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39995774ee202177%3A0xeb078429a7ad35e!2sPooja%20Industries%2C%20Kursi%20Road%20Lucknow!5e0!3m2!1sen!2sin!4v1771480561369!5m2!1sen!2sin"
            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </section>
    <!-- End Map -->
@endsection
