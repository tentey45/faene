<nav class="navbar navbar-expand-lg feane-navbar sticky-top">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">
      <span style="color:#ffbe33;">F</span>eane
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item">
          <a class="nav-link {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Route::is('menu') ? 'active' : '' }}" href="{{ route('menu') }}">Menu</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Route::is('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Route::is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
        </li>
        @auth
          @if(Auth::user()->role !== 'admin')
            <li class="nav-item">
              <a class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Route::is('bookings.index') ? 'active' : '' }}" href="{{ route('bookings.index') }}">My Bookings</a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Route::is('orders.index') ? 'active' : '' }}" href="{{ route('orders.index') }}">My Orders</a>
            </li>
          @else
            <li class="nav-item">
              <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin Panel</a>
            </li>
          @endif
        @endauth
      </ul>

      <div class="d-flex align-items-center gap-2">
        @auth
          <!-- Cart -->
          @if(Auth::user()->role !== 'admin')
            <a href="{{ route('cart.view') }}" class="nav-link text-white position-relative me-1">
              <div class="cart-badge-wrapper">
                <i class="fa fa-shopping-cart fa-lg"></i>
                @php $cartCount = session('cart') ? count(session('cart')) : 0; @endphp
                @if($cartCount > 0)
                  <span class="cart-count-badge">{{ $cartCount }}</span>
                @endif
              </div>
            </a>
          @endif

          <!-- User Dropdown -->
          <div class="dropdown">
            <button class="btn btn-sm btn-outline-warning rounded-pill px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="fa fa-user-circle me-1"></i> {{ Auth::user()->name }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              @if(Auth::user()->role === 'admin')
                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fa fa-tachometer me-2"></i>Admin Dashboard</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.foods.index') }}"><i class="fa fa-cutlery me-2"></i>Food Management</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.bookings.index') }}"><i class="fa fa-calendar me-2"></i>Bookings</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.orders.index') }}"><i class="fa fa-file-text me-2"></i>Orders</a></li>
              @else
                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fa fa-home me-2"></i>Dashboard</a></li>
                <li><a class="dropdown-item" href="{{ route('bookings.index') }}"><i class="fa fa-calendar me-2"></i>My Bookings</a></li>
                <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="fa fa-file-text me-2"></i>My Orders</a></li>
                <li><a class="dropdown-item" href="{{ route('cart.view') }}"><i class="fa fa-shopping-cart me-2"></i>Cart</a></li>
              @endif
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="{{ route('logout') }}" method="POST">
                  @csrf
                  <button type="submit" class="dropdown-item text-danger"><i class="fa fa-sign-out me-2"></i>Logout</button>
                </form>
              </li>
            </ul>
          </div>
        @else
          <a href="{{ route('login') }}" class="nav-link text-white">Login</a>
          <a href="{{ route('register') }}" class="nav-link text-white">Register</a>
          <a href="{{ route('menu') }}" class="btn-order-nav nav-link ms-1">Order Online</a>
        @endauth
      </div>
    </div>
  </div>
</nav>
