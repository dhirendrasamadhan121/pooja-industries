@extends('frontend.layouts.app')

@section('content')

  <!-- Page Title -->
    <div class="page-title-area12">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-item">
                        <h2>
                        Media</h2>
                        <ul><li>
                            <li><a href="{{ route('home') }}">Home</a> </li>
                            <li><span>/</span> </li>
                            <li>Media</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Page Title -->
  

    <!-- Offer -->
    <section class="gallery-section">
        <div class="container">
            <div class="gallery-grid">
                <img src="{{ asset('assets/img/media/gallery_media1.jpeg') }}" class="gallery-img">
                <img src="{{ asset('assets/img/media/gallery_media2.jpeg') }}" class="gallery-img">
                <img src="{{ asset('assets/img/media/gallery_media3.jpeg') }}" class="gallery-img">
                <img src="{{ asset('assets/img/media/gallery_media4.jpeg') }}" class="gallery-img">
                <img src="{{ asset('assets/img/media/gallery_media5.jpeg') }}" class="gallery-img">
                <img src="{{ asset('assets/img/media/gallery_media6.jpeg') }}" class="gallery-img">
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
<div id="imageModal" class="modal">
    <span class="close" onclick="closeModal()">&times;</span>
    <img class="modal-content" id="modalImg">
</div>
        <!-- Image Zoom Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0">
      
      <div class="modal-body text-center p-0">
        <button type="button" class="btn-close bg-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
        <img id="modalImage" class="img-fluid rounded">
      </div>

    </div>
  </div>
</div>
    <!-- End Offer -->

@endsection
