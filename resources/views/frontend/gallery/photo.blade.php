@extends('frontend.layouts.app')

@section('content')

    <!-- Page Title -->
    <div class="page-title-area12">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-item">
                        <h2>
                        Photos</h2>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a> </li>
                            <li><span>/</span> </li>
                            <li>Photos</li>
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
  <section class="gallery-section">
    <div class="container">
        <div class="gallery-grid">
            <img src="{{ asset('assets/img/photo/photo1.jpeg') }}" class="gallery-img" onclick="openImage(this.src)">
            <img src="{{ asset('assets/img/photo/photo2.jpeg') }}" class="gallery-img" onclick="openImage(this.src)">
            <img src="{{ asset('assets/img/photo/photo3.jpg') }}" class="gallery-img"  onclick="openImage(this.src)">
            <img src="{{ asset('assets/img/photo/photo4.jpeg') }}" class="gallery-img" onclick="openImage(this.src)">
            <img src="{{ asset('assets/img/photo/photo5.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
            <img src="{{ asset('assets/img/photo/photo6.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
             <img src="{{ asset('assets/img/photo/photo7.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
            <img src="{{ asset('assets/img/photo/photo8.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
             <img src="{{ asset('assets/img/photo/photo9.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
            <img src="{{ asset('assets/img/photo/photo10.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
             <img src="{{ asset('assets/img/photo/photo11.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
            <img src="{{ asset('assets/img/photo/photo12.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
             <img src="{{ asset('assets/img/photo/photo13.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
              <img src="{{ asset('assets/img/photo/photo14.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
             <img src="{{ asset('assets/img/photo/photo15.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
              <img src="{{ asset('assets/img/photo/photo16.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
             <img src="{{ asset('assets/img/photo/photo17.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
              <img src="{{ asset('assets/img/photo/photo18.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
             <img src="{{ asset('assets/img/photo/photo19.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
              <img src="{{ asset('assets/img/photo/photo20.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
             <img src="{{ asset('assets/img/photo/photo21.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
             <img src="{{ asset('assets/img/photo/photo22.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
             <img src="{{ asset('assets/img/photo/photo23.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
              <img src="{{ asset('assets/img/photo/photo24.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
             <img src="{{ asset('assets/img/photo/photo25.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
              <img src="{{ asset('assets/img/photo/photo26.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
             <img src="{{ asset('assets/img/photo/photo27.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
             <img src="{{ asset('assets/img/photo/photo28.png') }}" class="gallery-img" onclick="openImage(this.src)">
            <img src="{{ asset('assets/img/photo/photo29.jpg') }}" class="gallery-img" onclick="openImage(this.src)">
        </div>
    </div>
</section>

<!-- Professional Lightbox -->
<div class="lightbox" id="lightbox">
    <div class="lightbox-content">
        <button class="lightbox-close">&times;</button>
        <img src="" id="lightbox-img">
    </div>
</div>

<!-- Modal Popup -->
<div class="modal fade" id="imageModal" tabindex="-1">
<div class="modal-dialog modal-dialog-centered modal-lg">
<div class="modal-content border-0 bg-transparent">

<div class="modal-body text-center p-0 position-relative">

<button type="button" class="btn-close bg-white position-absolute top-0 end-0 m-3"
data-bs-dismiss="modal"></button>

<img id="modalImage" class="img-fluid rounded shadow">

</div>
</div>
</div>
</div>
    <!-- End Offer -->

@endsection
