@extends('frontend.layouts.app')

@section('content')
    <!-- Page Title -->
    <div class="page-title-area11">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-item">
                        <h2>Contact</h2>
                        <ul>
                            <li>
                                <a href="{{ route('home') }}">Home</a>
                            </li>
                            <li>
                                <span>/</span>
                            </li>
                            <li>
                                Contact
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Title -->

    <!-- Contact -->
    <section class="contact-area pt-100 pb-70">
        <div class="container">
            <div class="row">
                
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

                <div class="col-lg-6">
                    <div class="contact-item contact-left">
                        <h3>Our Located Place</h3>
                        <!---- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Officiis velit libero vero, aliquid magnam sed, quidem labore unde aspernatur esse iusto quo quas, dolorum atque dignissimos asperiores. Ab, est accusantium.</p>
                            -->
                        <ul>
                            <li>
                                <i class='bx bx-location-plus'></i>
                                Address: D-2 Aadhar Khere Kurshi Road, Lucknow, Uttar Pradesh, 226022
                            </li>
                            <li>
                                <i class='bx bx-mail-send'></i>
                                <a href="/cdn-cgi/l/email-protection#b1d8dfd7def1c3ded3c5d8d29fd2dedc">
                                    <span class="__cf_email__" data-cfemail="026b6c646d42706d60766b612c616d6f">
                                        info@poojaindustries.com</span>
                                </a>
                            </li>
                            <li>
                                <i class='bx bx-phone-call'></i>
                                <a href="tel:+8562-65516-595">
                                    +91-9511152058, +91-9511152055
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-item contact-right">
                        <h3>Get In Touch</h3>
                        <form action="{{ route('contact-store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6 col-lg-6">
                                    <div class="form-group">
                                        <input type="text" name="name" id="name" class="form-control" required
                                            data-error="Please enter your name" placeholder="Name">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-lg-6">
                                    <div class="form-group">
                                        <input type="email" name="email" id="email" class="form-control" required
                                            data-error="Please enter your email" placeholder="Email">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-lg-6">
                                    <div class="form-group">
                                        <input type="text" name="contact_number" id="contact_number" required
                                            data-error="Please enter your number" class="form-control" placeholder="Phone">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-lg-6">
                                    <div class="form-group">
                                        <input type="text" name="message_subject" id="message_subject" class="form-control"
                                            required data-error="Please enter your subject" placeholder="Subject">
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-md-12 col-lg-12">
                                    <div class="form-group">
                                        <textarea name="message" class="form-control" id="message" cols="30" rows="8" required
                                            data-error="Write your message" placeholder="Message"></textarea>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                </div>

                                <div class="col-md-12 col-lg-12">
                                    <button type="submit" class="contact-btn btn">
                                        Send Message
                                    </button>
                                    <div id="msgSubmit" class="h3 text-center hidden"></div>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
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
