@extends('frontend.layouts.app')

@section('content')

    <!-- Page Title -->
    <div class="page-title-area13">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="container">
                    <div class="title-item">
                        <h2>
                        Video</h2>
                        <ul><li>
                            <li><a href="{{ route('home') }}">Home</a> </li>
                             <li><span>/</span> </li>
                            <li>Video</li>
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
<section class="video-gallery-section">
    <div class="container">
        <div class="video-grid">

            <!-- Video 1 -->
            <div class="video-card">
                <div class="video-frame">
                    <iframe width="560" height="315" src="https://www.youtube.com/embed/H8PPoHK9VKA?si=0Fs8JgJrU6E93byJ" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
                </div>
                <div class="video-info">
                    <button class="view-btn" 
                        data-video="https://www.youtube.com/embed/dQw4w9WgXcQ">
                        View
                    </button>
                </div>
            </div>

            <!-- Video 2 -->
            <div class="video-card">
                <div class="video-frame">
                    <iframe width="560" height="315" src="https://www.youtube.com/embed/8ZsO2eTBY6Q?si=CRCe9KgDzTls3ycv" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
                </div>
                <div class="video-info">
                    <button class="view-btn" 
                        data-video="https://www.youtube.com/embed/9bZkp7q19f0">
                        View
                    </button>
                </div>
            </div>


            <div class="video-card">
                <div class="video-frame">
                   <iframe width="560" height="315" src="https://www.youtube.com/embed/-FmgikqBqkY?si=9oCYoFsRNGFRPhu3" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
                </div>
                <div class="video-info">
                    <button class="view-btn" 
                        data-video="https://www.youtube.com/embed/9bZkp7q19f0">
                        View
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fullscreen Modal -->
<div class="video-modal" id="videoModal">
    <div class="video-modal-content">
        <button class="video-close">&times;</button>
        <iframe id="modalVideo" frameborder="0" allowfullscreen></iframe>
    </div>
</div>

<!-- Fullscreen Modal -->
<div class="video-modal" id="videoModal">
    <div class="video-modal-content">
        <button class="video-close">&times;</button>
        <iframe id="modalVideo" frameborder="0"
            allow="autoplay; encrypted-media" allowfullscreen></iframe>
    </div>
</div>


    <!-- End Offer -->

@endsection
