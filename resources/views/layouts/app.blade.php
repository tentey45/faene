<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="keywords" content="feane, restaurant, fast food, pizza, burger" />
  <meta name="description" content="Feane - Premium Fast Food Restaurant" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/png">

  <title>@yield('title', 'Feane Restaurant')</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="{{ asset('css/font-awesome.min.css') }}" rel="stylesheet" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Custom styles -->
  <link href="{{ asset('css/style.css') }}" rel="stylesheet" />
  <link href="{{ asset('css/responsive.css') }}" rel="stylesheet" />

  <style>
    :root {
      --primary: #ffbe33;
      --dark: #222831;
      --darker: #1a1f26;
    }

    * { box-sizing: border-box; }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fff;
    }

    /* ── Navbar ── */
    .feane-navbar {
      background: rgba(24, 28, 37, 0.97) !important;
      padding: 14px 0;
      transition: all 0.3s;
    }
    .feane-navbar .navbar-brand {
      font-size: 28px;
      font-weight: 800;
      color: var(--primary) !important;
      letter-spacing: 1px;
    }
    .feane-navbar .nav-link {
      color: #e0e0e0 !important;
      font-weight: 500;
      font-size: 15px;
      padding: 6px 14px !important;
      border-radius: 6px;
      transition: all 0.2s;
    }
    .feane-navbar .nav-link:hover,
    .feane-navbar .nav-link.active {
      color: var(--primary) !important;
    }
    .btn-order-nav {
      background: var(--primary);
      color: #222 !important;
      font-weight: 700;
      border-radius: 25px;
      padding: 8px 22px !important;
      font-size: 14px;
      transition: all 0.2s;
    }
    .btn-order-nav:hover {
      background: #e0a800;
      transform: translateY(-1px);
    }
    .cart-badge-wrapper {
      position: relative;
      display: inline-block;
      margin-right: 4px;
    }
    .cart-count-badge {
      position: absolute;
      top: -8px;
      right: -8px;
      background: #e53935;
      color: #fff;
      font-size: 10px;
      font-weight: 700;
      border-radius: 50%;
      width: 18px;
      height: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* ── Toast Alerts ── */
    .feane-toast-area {
      position: fixed;
      top: 80px;
      right: 20px;
      z-index: 9999;
      max-width: 340px;
    }
    .feane-toast-area .alert {
      border-radius: 12px;
      font-size: 14px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    /* ── Footer ── */
    .feane-footer {
      background: var(--darker);
      color: #aaa;
      padding: 56px 0 24px;
    }
    .feane-footer h5 {
      color: var(--primary);
      font-weight: 700;
      margin-bottom: 18px;
    }
    .feane-footer a {
      color: #aaa;
      text-decoration: none;
      transition: color 0.2s;
    }
    .feane-footer a:hover { color: var(--primary); }
    .feane-footer .footer-logo {
      font-size: 28px;
      font-weight: 800;
      color: var(--primary);
    }
    .feane-footer .footer-social a {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 38px;
      height: 38px;
      border: 1px solid #444;
      border-radius: 50%;
      margin-right: 8px;
      color: #aaa;
      transition: all 0.2s;
    }
    .feane-footer .footer-social a:hover {
      border-color: var(--primary);
      color: var(--primary);
    }
    .feane-footer .footer-bottom {
      border-top: 1px solid #333;
      margin-top: 40px;
      padding-top: 20px;
      text-align: center;
      font-size: 13px;
    }

    @yield('extra_css')
  </style>
  @yield('styles')
</head>

<body>

  <!-- Flash Alerts -->
  <div class="feane-toast-area">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa fa-exclamation-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif
    @if($errors->any())
      <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <ul class="mb-0 ps-3" style="font-size:13px;">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif
  </div>

  @yield('hero_area')

  @yield('content')

  <!-- Footer -->
  <footer class="feane-footer">
    <div class="container">
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="footer-logo mb-3">Feane</div>
          <p>Your favourite fast-food destination. Fresh ingredients, great taste, every time.</p>
          <div class="footer-social mt-3">
            <a href="#"><i class="fa fa-facebook"></i></a>
            <a href="#"><i class="fa fa-twitter"></i></a>
            <a href="#"><i class="fa fa-instagram"></i></a>
            <a href="#"><i class="fa fa-linkedin"></i></a>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <h5>Quick Links</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="{{ route('home') }}"><i class="fa fa-angle-right me-2"></i>Home</a></li>
            <li class="mb-2"><a href="{{ route('menu') }}"><i class="fa fa-angle-right me-2"></i>Menu</a></li>
            <li class="mb-2"><a href="{{ route('about') }}"><i class="fa fa-angle-right me-2"></i>About</a></li>
            <li class="mb-2"><a href="{{ route('contact') }}"><i class="fa fa-angle-right me-2"></i>Contact</a></li>
          </ul>
        </div>
        <div class="col-md-4 mb-4">
          <h5>Contact Us</h5>
          <p><i class="fa fa-map-marker me-2" style="color:var(--primary)"></i> 123 Food Street, City</p>
          <p><i class="fa fa-phone me-2" style="color:var(--primary)"></i> +01 1234567890</p>
          <p><i class="fa fa-envelope me-2" style="color:var(--primary)"></i> demo@feane.com</p>
          <p><i class="fa fa-clock-o me-2" style="color:var(--primary)"></i> Mon–Sun: 10AM – 10PM</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p class="mb-0">&copy; {{ date('Y') }} Feane Restaurant. All Rights Reserved.</p>
      </div>
    </div>
  </footer>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- jQuery -->
  <script src="{{ asset('js/jquery-3.4.1.min.js') }}"></script>
  <!-- Owl Carousel -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
  <!-- Owl Carousel CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

  <script>
    // Auto-dismiss alerts
    setTimeout(function () {
      document.querySelectorAll('.feane-toast-area .alert').forEach(function(el) {
        var bsAlert = bootstrap.Alert.getOrCreateInstance(el);
        bsAlert.close();
      });
    }, 4500);
  </script>
  @yield('scripts')
</body>
</html>
