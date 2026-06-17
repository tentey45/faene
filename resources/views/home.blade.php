@extends('layouts.app')

@section('title', 'Feane - Fast Food Restaurant')

@section('styles')
<style>
  /* ── HERO ── */
  .hero-section {
    min-height: 100vh;
    background: linear-gradient(135deg, rgba(24,28,37,0.92) 0%, rgba(24,28,37,0.7) 100%),
                url('{{ asset("images/hero-bg.jpg") }}') center/cover no-repeat;
    display: flex;
    align-items: center;
    position: relative;
  }
  .hero-section h1 {
    font-size: clamp(2.4rem, 5vw, 4rem);
    font-weight: 800;
    color: #fff;
    line-height: 1.15;
  }
  .hero-section h1 span { color: #ffbe33; }
  .hero-section p {
    color: rgba(255,255,255,0.8);
    font-size: 1.1rem;
    margin-bottom: 2rem;
  }
  .btn-hero-primary {
    background: #ffbe33;
    color: #222;
    font-weight: 700;
    border: none;
    border-radius: 30px;
    padding: 14px 36px;
    font-size: 16px;
    transition: all 0.25s;
    text-decoration: none;
    display: inline-block;
  }
  .btn-hero-primary:hover {
    background: #e0a800;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(255,190,51,0.35);
    color: #222;
  }
  .btn-hero-outline {
    background: transparent;
    color: #fff;
    font-weight: 600;
    border: 2px solid rgba(255,255,255,0.5);
    border-radius: 30px;
    padding: 12px 32px;
    font-size: 16px;
    transition: all 0.25s;
    text-decoration: none;
    display: inline-block;
  }
  .btn-hero-outline:hover {
    border-color: #ffbe33;
    color: #ffbe33;
    transform: translateY(-2px);
  }

  /* ── SECTION HEADING ── */
  .section-heading {
    text-align: center;
    margin-bottom: 48px;
  }
  .section-heading .tag {
    display: inline-block;
    background: rgba(255,190,51,0.12);
    color: #ffbe33;
    font-weight: 700;
    font-size: 13px;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 4px 16px;
    border-radius: 20px;
    margin-bottom: 12px;
  }
  .section-heading h2 {
    font-size: clamp(1.8rem, 3vw, 2.6rem);
    font-weight: 800;
    color: #1a1f26;
    margin-bottom: 12px;
  }
  .section-heading p { color: #6c757d; font-size: 1rem; }

  /* ── FOOD CARDS ── */
  .food-card {
    border: none;
    border-radius: 18px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    height: 100%;
  }
  .food-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.12);
  }
  .food-card .food-img-wrapper {
    position: relative;
    height: 220px;
    overflow: hidden;
    background: #f8f9fa;
  }
  .food-card .food-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s;
  }
  .food-card:hover .food-img-wrapper img { transform: scale(1.07); }
  .food-card .category-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #ffbe33;
    color: #222;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 12px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .food-card .card-body { padding: 20px; }
  .food-card .food-title {
    font-size: 17px;
    font-weight: 700;
    color: #1a1f26;
    margin-bottom: 6px;
  }
  .food-card .food-desc {
    color: #6c757d;
    font-size: 13px;
    line-height: 1.5;
    margin-bottom: 16px;
    min-height: 40px;
  }
  .food-card .food-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .food-card .food-price {
    font-size: 20px;
    font-weight: 800;
    color: #ffbe33;
  }
  .btn-order {
    background: #1a1f26;
    color: #ffbe33;
    border: none;
    border-radius: 20px;
    padding: 8px 20px;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.2s;
    cursor: pointer;
  }
  .btn-order:hover {
    background: #ffbe33;
    color: #1a1f26;
  }

  /* ── WHY US ── */
  .why-section { background: #f8f9fa; }
  .why-card {
    background: #fff;
    border-radius: 18px;
    padding: 36px 24px;
    text-align: center;
    border: none;
    transition: all 0.3s;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    height: 100%;
  }
  .why-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 32px rgba(0,0,0,0.1);
  }
  .why-icon {
    width: 70px;
    height: 70px;
    background: rgba(255,190,51,0.12);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
  }
  .why-icon i { font-size: 28px; color: #ffbe33; }
  .why-card h5 { font-weight: 700; color: #1a1f26; margin-bottom: 10px; }
  .why-card p { color: #6c757d; font-size: 14px; margin: 0; }

  /* ── TESTIMONIALS ── */
  .testi-section { background: #1a1f26; }
  .testi-card {
    background: rgba(255,255,255,0.06);
    border-radius: 18px;
    padding: 32px;
    border: 1px solid rgba(255,255,255,0.08);
    height: 100%;
  }
  .testi-card p { color: rgba(255,255,255,0.8); font-size: 15px; font-style: italic; }
  .testi-card .reviewer-name { color: #ffbe33; font-weight: 700; font-size: 16px; }
  .testi-card .reviewer-role { color: rgba(255,255,255,0.4); font-size: 13px; }
  .stars { color: #ffbe33; font-size: 14px; margin-bottom: 16px; }

  /* ── NO FOOD STATE ── */
  .no-food-card {
    background: #f8f9fa;
    border-radius: 18px;
    padding: 60px 20px;
    text-align: center;
  }
</style>
@endsection

@section('hero_area')
<!-- Navbar -->
<div style="position: relative; z-index: 100;">
  @include('partials.header')
</div>

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-7" data-aos="fade-right">
        <div style="padding: 80px 0 80px;">
          <p class="text-warning fw-bold mb-3" style="letter-spacing: 2px; font-size: 14px; text-transform: uppercase;">
            🍔 Fresh &amp; Delicious
          </p>
          <h1>
            The Best <span>Fast Food</span><br>
            In Town
          </h1>
          <p class="mt-3 mb-4" style="max-width: 480px;">
            Experience restaurant-quality food delivered right to your table. Fresh ingredients, bold flavors, and unforgettable taste — every single time.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('menu') }}" class="btn-hero-primary">
              🛒 Order Now
            </a>
            <a href="{{ route('bookings.index') }}" class="btn-hero-outline">
              📅 Book a Table
            </a>
          </div>

          <!-- Quick Stats -->
          <div class="d-flex flex-wrap gap-4 mt-5">
            <div>
              <div style="font-size: 28px; font-weight: 800; color: #ffbe33;">100+</div>
              <div style="color: rgba(255,255,255,0.6); font-size: 13px;">Menu Items</div>
            </div>
            <div style="border-left: 1px solid rgba(255,255,255,0.15); padding-left: 32px;">
              <div style="font-size: 28px; font-weight: 800; color: #ffbe33;">500+</div>
              <div style="color: rgba(255,255,255,0.6); font-size: 13px;">Happy Customers</div>
            </div>
            <div style="border-left: 1px solid rgba(255,255,255,0.15); padding-left: 32px;">
              <div style="font-size: 28px; font-weight: 800; color: #ffbe33;">5★</div>
              <div style="color: rgba(255,255,255,0.6); font-size: 13px;">Customer Rating</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@section('content')

{{-- ── FEATURED FOODS ── --}}
<section class="py-5 py-lg-6" style="padding-top: 80px !important; padding-bottom: 80px !important;">
  <div class="container">
    <div class="section-heading">
      <div class="tag">Our Menu</div>
      <h2>Featured Food Items</h2>
      <p>Freshly prepared with the finest ingredients — pick your favourite!</p>
    </div>

    @if($foods->isEmpty())
      <div class="no-food-card">
        <i class="fa fa-cutlery fa-3x text-muted mb-3"></i>
        <h5 class="text-muted">No food items available yet.</h5>
        <p class="text-muted small">Check back soon or <a href="{{ route('login') }}">login as admin</a> to add items.</p>
      </div>
    @else
      <div class="row g-4">
        @foreach($foods as $food)
          <div class="col-sm-6 col-lg-4">
            <div class="card food-card">
              <div class="food-img-wrapper">
                @if($food->image && file_exists(public_path($food->image)))
                  <img src="{{ asset($food->image) }}" alt="{{ $food->title }}">
                @elseif($food->image && Str::startsWith($food->image, ['http://', 'https://']))
                  <img src="{{ $food->image }}" alt="{{ $food->title }}">
                @else
                  <img src="{{ asset('images/f1.png') }}" alt="{{ $food->title }}">
                @endif
                <span class="category-badge">{{ $food->category }}</span>
              </div>
              <div class="card-body">
                <div class="food-title">{{ $food->title }}</div>
                <div class="food-desc">{{ Str::limit($food->description, 75) }}</div>
                <div class="food-footer">
                  <span class="food-price">${{ number_format($food->price, 2) }}</span>
                  @auth
                    @if(Auth::user()->role === 'admin')
                      <a href="{{ route('admin.foods.index') }}" class="btn-order text-decoration-none">
                        <i class="fa fa-cog me-1"></i> Manage
                      </a>
                    @else
                      <form action="{{ route('cart.add', $food->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn-order">
                          <i class="fa fa-cart-plus me-1"></i> Add to Cart
                        </button>
                      </form>
                    @endif
                  @else
                    <a href="{{ route('login') }}" class="btn-order text-decoration-none">
                      <i class="fa fa-lock me-1"></i> Login to Order
                    </a>
                  @endauth
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="text-center mt-5">
        <a href="{{ route('menu') }}" class="btn-hero-primary">
          View Full Menu →
        </a>
      </div>
    @endif
  </div>
</section>

{{-- ── WHY CHOOSE US ── --}}
<section class="why-section py-5" style="padding: 80px 0 !important;">
  <div class="container">
    <div class="section-heading">
      <div class="tag">Our Promise</div>
      <h2>Why Choose Feane?</h2>
      <p>We go above and beyond to give you the best dining experience.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="why-card">
          <div class="why-icon"><i class="fa fa-leaf"></i></div>
          <h5>Fresh Ingredients</h5>
          <p>We source only the freshest local ingredients for every dish — quality you can taste in every bite.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="why-card">
          <div class="why-icon"><i class="fa fa-bolt"></i></div>
          <h5>Fast Service</h5>
          <p>Order online and get your food prepared quickly. No long waits — just hot, fresh meals on time.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="why-card">
          <div class="why-icon"><i class="fa fa-calendar-check-o"></i></div>
          <h5>Easy Table Booking</h5>
          <p>Reserve your table in seconds. We'll have everything ready for your arrival — just show up and enjoy.</p>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ── SPECIAL OFFERS ── --}}
<section style="padding: 80px 0; background: #fff;">
  <div class="container">
    <div class="section-heading">
      <div class="tag">Deals</div>
      <h2>Today's Special Offers</h2>
    </div>
    <div class="row g-4">
      <div class="col-md-6">
        <div style="border-radius: 18px; overflow: hidden; position: relative;">
          <img src="{{ asset('images/o1.jpg') }}" alt="Tasty Thursdays" class="w-100" style="height: 250px; object-fit: cover;">
          <div style="position: absolute; inset: 0; background: linear-gradient(to right, rgba(0,0,0,0.75), transparent); border-radius: 18px;"></div>
          <div style="position: absolute; bottom: 24px; left: 24px;">
            <h4 style="color: #fff; font-weight: 800; margin: 0;">Tasty Thursdays</h4>
            <p style="color: #ffbe33; font-size: 20px; font-weight: 800; margin: 4px 0 12px;">20% Off</p>
            <a href="{{ route('menu') }}" class="btn-hero-primary" style="padding: 10px 24px; font-size: 14px;">Order Now</a>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div style="border-radius: 18px; overflow: hidden; position: relative;">
          <img src="{{ asset('images/o2.jpg') }}" alt="Pizza Days" class="w-100" style="height: 250px; object-fit: cover;">
          <div style="position: absolute; inset: 0; background: linear-gradient(to right, rgba(0,0,0,0.75), transparent); border-radius: 18px;"></div>
          <div style="position: absolute; bottom: 24px; left: 24px;">
            <h4 style="color: #fff; font-weight: 800; margin: 0;">Pizza Days</h4>
            <p style="color: #ffbe33; font-size: 20px; font-weight: 800; margin: 4px 0 12px;">15% Off</p>
            <a href="{{ route('menu') }}" class="btn-hero-primary" style="padding: 10px 24px; font-size: 14px;">Order Now</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ── TESTIMONIALS ── --}}
<section class="testi-section py-5" style="padding: 80px 0 !important;">
  <div class="container">
    <div class="section-heading">
      <div class="tag" style="background: rgba(255,190,51,0.2);">Reviews</div>
      <h2 style="color: #fff;">What Our Customers Say</h2>
      <p style="color: rgba(255,255,255,0.5);">Real reviews from our happy customers.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="testi-card">
          <div class="stars">★★★★★</div>
          <p>"The burgers here are absolutely incredible! Fresh, juicy, and perfectly seasoned every single time. My family loves this place!"</p>
          <div class="reviewer-name mt-3">Moana Michell</div>
          <div class="reviewer-role">Regular Customer</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="testi-card">
          <div class="stars">★★★★★</div>
          <p>"Best pizza in town, no doubt. The crust is crispy, the toppings are generous, and the service is always fast. Highly recommend!"</p>
          <div class="reviewer-name mt-3">Mike Hamell</div>
          <div class="reviewer-role">Food Blogger</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="testi-card">
          <div class="stars">★★★★☆</div>
          <p>"Booking a table was so easy through their website. When we arrived, everything was ready. Great experience, great food!"</p>
          <div class="reviewer-name mt-3">Sarah Johnson</div>
          <div class="reviewer-role">Business Professional</div>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
