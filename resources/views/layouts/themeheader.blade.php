<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Courier Management</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="theme/assets/img/favicon0.png" rel="icon">
  <link href="theme/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

{{-- Font Awsome Icon --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  <link href="theme/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="theme/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="theme/assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="theme/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="theme/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="theme/assets/vendor/aos/aos.css" rel="stylesheet">
  <!-- Template Main CSS File -->
  <link href="theme/assets/css/main.css" rel="stylesheet">

 
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

      <a href="/" class="logo d-flex align-items-center">
  
        <img src="theme/assets/img/logo.png" alt="">
      
      </a>

      <i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
      <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>
      <nav id="navbar" class="navbar">
        <ul>
          <li><a href="/" class="active">Home</a></li>
          <li><a href="#Placeorder">Place Oder</a></li>
          <li><a href="#service">Services</a></li>
          <li><a href="#contact">Contact</a></li>
          <li><a href="#about">About</a></li> &nbsp;&nbsp;
          @if (Route::has('login'))
          @auth
          
       

          <x-app-layout>
            <div class="ml-3 relative">

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                            <button class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                                <img class="h-8 w-8 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                            </button>
                        @else
                        <li class="username">
                            Welcome :
                            <button type="button" class="inline-flex items-center">
                            
                              {{ Auth::user()->name }}
                                    
                                    <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </button></li>
                            </span>
                        @endif
                    </x-slot>
      
            <x-slot name="content">
                
                <!-- Account Management -->
                <div class="block px-4 py-2 text-sm text-gray">
                    {{ __('Manage Account') }}
                  </div>
                 
                <x-dropdown-link href="{{ route('profile.show') }}">
                 <h6 class="text-black">
                    {{ __('Profile') }}
                  </h6>
                </x-dropdown-link>
              
                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                    <x-dropdown-link href="{{ route('api-tokens.index') }}">
                        {{ __('API Tokens') }}
                    </x-dropdown-link>
                @endif
    
                
    
                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf
    
                    <x-dropdown-link href="{{ route('logout') }}"
                             @click.prevent="$root.submit();">
                             <h6 class="text-black">
                        {{ __('Log Out') }}
                      </h6>
                    </x-dropdown-link>
                </form>
             
            </x-slot>
          <
                    
                </x-dropdown>
            </div>
        </x-app-layout>
          
          @else

          <li><a class="get-a-quote" href="login">Login</a></li>
          <li><a class="get-a-quote" href="register">Register</a></li>
          @endif
          @endauth
          
        </ul>
      </nav><!-- .navbar -->

    </div>
  </header>
  <!-- End Header -->



  @yield('themecontent')


  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">

    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-5 col-md-12 footer-info">
          <a href="/" class="logo d-flex align-items-center">
            {{-- <span>Logis</span> --}}
            <img src="theme/assets/img/logo.png" alt="">
          </a>
<p>Courier management systems are software applications that help businesses simplify and optimize their shipping operations. These systems automate tasks like creating shipping labels, scheduling pickups, and tracking shipments in transit. This can save businesses time, money, and improve customer satisfaction.

</p>          <div class="social-links d-flex mt-4">
            <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
            <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-3 col-6 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="/">Home</a></li>
          <li><a href="#Placeorder">Place Oder</a></li>
          <li><a href="#service">Services</a></li>
          <li><a href="#contact">Contact</a></li>
          <li><a href="#about">About</a></li>
          </ul>
        </div>

   

        <div class="col-lg-4 col-md-12 footer-contact text-center text-md-start">
          <h4>Contact Us</h4>
          <p>
             APWA Complex,<br>
             1st Floor, Agha Khan 3 Rd<br>
             Garden East Saddar Town <br>
             Karachi, Sindh Pakistan<br><br>
            <strong>Phone:</strong> +92 5589 55488 55<br>
            <strong>Email:</strong>couriermanagementsystem@outlook.com<br>
          </p>

        </div>

      </div>
    </div>

    <div class="container mt-4">
      <div class="copyright">
        &copy; Copyright <strong><span>Courier Management System</span></strong>. All Rights Reserved
      </div>
      <div class="credits">
      
        Designed by Abdul Wahab & Bilal<a href=""></a>
      </div>
    </div>

  </footer><!-- End Footer -->
  <!-- End Footer -->

  <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="theme/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="theme/assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="theme/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="theme/assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="theme/assets/vendor/aos/aos.js"></script>
  

  <!-- Template Main JS File -->
  <script src="theme/assets/js/main.js"></script>

</body>

</html>