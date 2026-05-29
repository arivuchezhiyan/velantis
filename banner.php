
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

<style>
  /* 1. Prevent Bootstrap from forcing global underlines on your webpage links */
  a, a:hover, a:focus, a:active {
    text-decoration: none !important;
  }

  /* 2. Desktop Slider Height */
  #imageSlider .carousel-inner .item img {
    width: 100%;
    height: 100%; /* Desktop height */
    object-fit: cover;
  }

  /* 3. Keep the carousel control arrows look clean (No underlines or background shadow flashes) */
  #imageSlider .carousel-control, 
  #imageSlider .carousel-control:hover, 
  #imageSlider .carousel-control:focus {
    text-decoration: none !important;
    background-image: none !important; /* Removes Bootstrap's default dark gradient shadow */
  }

  /* 4. Mobile Slider Height Adjustment */
  @media (max-width: 767px) {
    #imageSlider .carousel-inner .item img {
      height: 400px; /* Mobile height for better proportions */
    }
  }
  a, a:hover, a:focus, a:active {
    border: none !important;
}
</style>

  <div id="imageSlider" class="carousel slide" data-ride="carousel" data-interval="5000">
    
    <ol class="carousel-indicators">
      <li data-target="#imageSlider" data-slide-to="0" class="active"></li>
      <li data-target="#imageSlider" data-slide-to="1"></li>
      <li data-target="#imageSlider" data-slide-to="2"></li>
    </ol>
<a href="book-appointment">
    <div class="carousel-inner" role="listbox">
      
      <div class="item active">
        <img src="velantisdermatology-img/banner-1.webp" class="hidden-xs" alt="Desktop Slide 1">
        <img src="velantisdermatology-img/mobile-banner-1.webp" class="visible-xs" alt="Mobile Slide 1">
      </div>

      <div class="item">
        <img src="velantisdermatology-img/banner-2.webp" class="hidden-xs" alt="Desktop Slide 2">
        <img src="velantisdermatology-img/mobile-banner-2.webp" class="visible-xs" alt="Mobile Slide 2">
      </div>

      <div class="item">
        <img src="velantisdermatology-img/banner-3.webp" class="hidden-xs" alt="Desktop Slide 3">
        <img src="velantisdermatology-img/mobile-banner-3.webp" class="visible-xs" alt="Mobile Slide 3">
      </div>

    </div>
</a>
    <a class="left carousel-control" href="#imageSlider" role="button" data-slide="prev">
      <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#imageSlider" role="button" data-slide="next">
      <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
    
  </div>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
  
