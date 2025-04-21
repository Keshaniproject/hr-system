<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, maximum-scale=1, minimum-scale=1, target-densitydpi=device-dpi" />
  <link rel="stylesheet" href="{{asset('asset/css/bootstrap.min.css')}}" />
  <link rel="stylesheet" href="{{asset('asset/css/swiper-bundle.min.css')}}" />
  <link rel="stylesheet" href="{{asset('asset/css/font-awesome.css')}}" />
  <link rel="stylesheet" href="{{asset('asset/css/wv-font.css')}}" />
  <link rel="stylesheet" href="{{asset('asset/css/aos.mini.css')}}" />
  <link rel="stylesheet" href="{{asset('asset/css/magnific-popup.min.css')}}" />
  <link rel="stylesheet" href="{{asset('asset/css/main.css')}}" />
  <title> Keen Rabbits (Pvt) Ltd. </title>
  <!-- Favicon -->
  <link href="{{ asset('asset/frontend/images/includes/kr.png') }}" rel="icon">
  {{-- <link rel="icon" type="image/png" href="/assets/icons/favicon.png"> --}}
  <meta content="" name="description">
  <meta content="" name="keywords">
  <style>
    /* Preloader Styling */
    .preloader {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(255, 255, 255, 0.9);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 99999;
    }

    .preloader img {
      width: 1000px;
      /* Set your desired width */
      height: 600px;
      /* Set your desired height */
      position: relative;
      display: block;
    }

    /* Shine Animation */
    .preloader img::before {
      content: '';
      position: absolute;
      top: -100%;
      left: -100%;
      width: 300%;
      height: 300%;
      background: rgba(255, 255, 255, 0.6);
      transform: rotate(45deg);
      animation: shineEffect 5.5s infinite linear;
    }

    /* Shine Animation Keyframes */
    @keyframes shineEffect {
      0% {
        top: -100%;
        left: -100%;
      }

      100% {
        top: 100%;
        left: 100%;
      }
    }

    /* Floating Buttons Styling */
    .contact-buttons {
      position: fixed;
      bottom: 200px;
      /* Initial position: 200px from the bottom */
      right: 20px;
      z-index: 9999;
      animation: moveUpDown 5s ease-in-out infinite;
      /* Animation for up and down movement */
    }

    /* Keyframe animation for up and down movement */
    @keyframes moveUpDown {
      0% {
        bottom: 200px;
        /* Start position */
      }

      50% {
        bottom: 250px;
        /* Move 50px up */
      }

      100% {
        bottom: 200px;
        /* Return to original position */
      }
    }

    .contact-buttons a {
      display: block;
      margin-bottom: 10px;
      width: 50px;
      height: 50px;
      text-align: center;
      border-radius: 50%;
      font-size: 24px;
      line-height: 50px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
      position: relative;
      overflow: hidden;
    }

    /* WhatsApp Button */
    .contact-buttons a.whatsapp {
      background-color: #25D366;
      /* WhatsApp Green */
      color: #fff;
      transition: background-color 0.3s ease;
    }

    /* Messenger Button */
    .contact-buttons a.messenger {
      background-color: #0084FF;
      /* Messenger Blue */
      color: #fff;
      transition: background-color 0.3s ease;
    }

    /* Hover Effects */
    .contact-buttons a.whatsapp:hover {
      background-color: #128C7E;
      /* WhatsApp Hover Green */
    }

    .contact-buttons a.messenger:hover {
      background-color: #0078D4;
      /* Messenger Hover Blue */
    }
  </style>
</head>

<body>



  @yield('header', view('frontend.components.header'))
  @yield('content')
  @yield('footer', view('frontend.components.footer'))

  <div class="scroll_btn"><i class="far fa-long-arrow-up"></i></div>

  <!-- WhatsApp and Messenger Buttons -->
  <div class="contact-buttons">
    <!-- WhatsApp Button -->
    <a href="https://wa.me/+94706920610" target="_blank" title="Chat with us on WhatsApp" class="whatsapp">
      <i class="fab fa-whatsapp"></i>
    </a>
    <!-- Messenger Button -->
    {{-- <a href="https://m.me/110948557434733l" target="_blank" class="messenger" title="Chat with us on Messenger">
      <i class="fab fa-facebook-messenger"></i>
    </a> --}}
  </div>

  <script src="{{asset('asset/js/jquery.min.js')}}"></script>
  <script src="{{asset('asset/js/jquery.waypoints.min.js')}}"></script>
  <script src="{{asset('asset/js/query.counterup.min.js')}}"></script>
  <script src="{{asset('asset/js/jquery.nice-select.min.js')}}"></script>
  <script src="{{asset('asset/js/jquery.marquee.min.js')}}"></script>
  <script src="{{asset('asset/js/aos.js')}}"></script>
  <script src="{{asset('asset/js/swiper-bundle.min.js')}}"></script>
  <script src="{{asset('asset/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('asset/js/jquery.magnific-popup.min.js')}}"></script>
  <script src="{{asset('asset/js/main.js')}}"></script>

  <!-- Hide preloader once the page is fully loaded -->
  <script>
    $(window).on('load', function () {
      $('.preloader').fadeOut('slow');
    });
  </script>

</body>
<!-- Preloaded Banner -->
<div class="container-fluid">
  <div id="preload-banner" class="col-xl-6 col-lg-5 col-md-8 col-sm-10 col-12"
    style="background-color: #004085bc; color: white; padding: 15px; position: fixed; bottom: 0; width: 100%;
        z-index: 1000; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px;">

    <!-- Scrolling Text -->
    <div id="banner-text" style="font-size: 16px; font-weight: bold; white-space: nowrap; overflow: hidden; flex-grow: 1;
            animation: scrollText 70s linear infinite;">
      Special Offer: Enroll now and get 10% off on selected courses!
    </div>

    <!-- Buttons -->
    <div style="display: flex; gap: 10px; align-items: center; flex-shrink: 0; padding-right: 100px;">
      <button onclick="window.location.href='{{ route('edu') }}'" style="background-color: #28a745; border: none; color: white; padding: 8px 16px;
                font-size: 14px; font-weight: bold; border-radius: 5px; cursor: pointer; min-width: 120px;">
        Enroll Now
      </button>
      <button onclick="document.getElementById('preload-banner').style.display='none'"
        style="background: none; border: none; color: white; font-size: 20px; cursor: pointer;">
        &times;
      </button>
    </div>
  </div>
</div>

<!-- Mobile Responsive Styles -->
<style>
  @media (max-width: 768px) {
    #preload-banner {
      flex-direction: column;
      text-align: center;
      padding: 10px;
    }

    #banner-text {
      font-size: 14px;
      width: 100%;
      animation: none;
      /* Stop scrolling on small screens */
    }

    #preload-banner div {
      justify-content: center;
    }

    #preload-banner button {
      font-size: 12px;
      padding: 6px 12px;
      min-width: auto;
    }

    /* Keep buttons aligned in mobile view */
    #preload-banner div:last-child {
      display: flex;
      flex-direction: column;
      align-items: center;
    }
  }
</style>

<style>
  /* Smooth close button animation */
  #preload-banner button {
    transition: transform 0.5s ease;
  }

  #preload-banner button:hover {
    transform: scale(1.2);
  }

  /* Animation for scrolling text */
  @keyframes scrollText {
    0% {
      transform: translateX(60%);
    }

    100% {
      transform: translateX(-60%);
    }
  }
</style>

</html>