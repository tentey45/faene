@extends('layouts.app')

@section('title', 'Feane - Our Menu')

@section('styles')
<style>
  .menu-hero {
    background: linear-gradient(135deg, rgba(24,28,37,0.93) 0%, rgba(24,28,37,0.75) 100%),
                url('{{ asset("images/hero-bg.jpg") }}') center/cover no-repeat;
    padding: 120px 0 60px;
    text-align: center;
  }
  .menu-hero h1 { color: #fff; font-weight: 800; font-size: clamp(2rem, 4vw, 3.2rem); }
  .menu-hero p { color: rgba(255,255,255,0.7); font-size: 1.05rem; }
  .breadcrumb-item a { color: #ffbe33; text-decoration: none; }
  .breadcrumb-item.active { color: rgba(255,255,255,0.5); }
  .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.3); }

  /* Filter tabs */
  .filter-tabs {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin-bottom: 40px;
  }
  .filter-tab {
    background: #f0f0f0;
    color: #333;
    border: none;
    border-radius: 25px;
    padding: 9px 24px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s;
  }
  .filter-tab:hover, .filter-tab.active {
    background: #ffbe33;
    color: #1a1f26;
    box-shadow: 0 4px 14px rgba(255,190,51,0.35);
  }

  /* Food cards */
  .food-card {
    border: none;
    border-radius: 18px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    height: 100%;
    background: #fff;
  }
  .food-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.13);
  }
  .food-img-wrap {
    position: relative;
    height: 230px;
    overflow: hidden;
    background: #f8f9fa;
  }
  .food-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
  }
  .food-card:hover .food-img-wrap img { transform: scale(1.09); }
  .cat-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #ffbe33;
    color: #1a1f26;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 14px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .card-body { padding: 20px; }
  .food-title { font-size: 17px; font-weight: 700; color: #1a1f26; margin-bottom: 6px; }
  .food-desc { color: #6c757d; font-size: 13px; line-height: 1.5; margin-bottom: 16px; min-height: 40px; }
  .food-footer { display: flex; align-items: center; justify-content: space-between; }
  .food-price { font-size: 22px; font-weight: 800; color: #ffbe33; }
  .btn-add-cart {
    background: #1a1f26;
    color: #ffbe33;
    border: none;
    border-radius: 22px;
    padding: 9px 22px;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.2s;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
  }
  .btn-add-cart:hover {
    background: #ffbe33;
    color: #1a1f26;
  }
  .menu-item-col { transition: all 0.3s; }
  .menu-item-col.hidden { display: none; }
</style>
@endsection

@section('hero_area')
<div style="position: relative;">
  @include('partials.header')
  <div class="menu-hero">
    <div class="container">
      <h1>Our Delicious Menu</h1>
      <p class="mt-2 mb-3">Browse all our freshly prepared food items</p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center bg-transparent p-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item active">Menu</li>
        </ol>
      </nav>
    </div>
  </div>
</div>
@endsection

@section('content')
<section class="py-5" style="padding: 60px 0 !important; background: #f8f9fa;">
  <div class="container">
    <!-- Category Filter Tabs -->
    <div class="filter-tabs">
      <button class="filter-tab active" data-filter="all">🍽️ All</button>
      @foreach($categories as $category)
        <button class="filter-tab" data-filter="{{ strtolower($category) }}">{{ $category }}</button>
      @endforeach
    </div>

    <!-- Food Grid -->
    @if($foods->isEmpty())
      <div class="text-center py-5">
        <div style="width: 100px; height: 100px; background: #f0f0f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
          <i class="fa fa-cutlery fa-2x text-muted"></i>
        </div>
        <h5 class="text-muted fw-bold">No Food Items Yet</h5>
        <p class="text-muted">Items added by admin will appear here automatically.</p>
        @if(auth()->check() && auth()->user()->role === 'admin')
          <a href="{{ route('admin.foods.create') }}" class="btn btn-warning text-dark fw-bold px-4 rounded-pill">
            + Add First Food Item
          </a>
        @endif
      </div>
    @else
      <div class="row g-4" id="foodGrid">
        @foreach($foods as $food)
          <div class="col-sm-6 col-lg-4 menu-item-col" data-category="{{ strtolower($food->category) }}">
            <div class="card food-card">
              <div class="food-img-wrap">
                @if($food->image && file_exists(public_path($food->image)))
                  <img src="{{ asset($food->image) }}" alt="{{ $food->title }}" loading="lazy">
                @elseif($food->image && Str::startsWith($food->image, ['http://', 'https://']))
                  <img src="{{ $food->image }}" alt="{{ $food->title }}" loading="lazy">
                @else
                  <img src="{{ asset('images/f1.png') }}" alt="{{ $food->title }}" loading="lazy">
                @endif
                <span class="cat-badge">{{ $food->category }}</span>
              </div>
              <div class="card-body d-flex flex-column">
                <div class="food-title">{{ $food->title }}</div>
                <div class="food-desc">{{ Str::limit($food->description, 90) }}</div>
                <div class="food-footer mt-auto">
                  <span class="food-price">${{ number_format($food->price, 2) }}</span>
                  @auth
                    @if(Auth::user()->role === 'admin')
                      <a href="{{ route('admin.foods.edit', $food->id) }}" class="btn-add-cart text-decoration-none">
                        <i class="fa fa-pencil me-1"></i> Edit
                      </a>
                    @else
                      <form action="{{ route('cart.add', $food->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn-add-cart">
                          <i class="fa fa-cart-plus me-1"></i> Add to Cart
                        </button>
                      </form>
                    @endif
                  @else
                    <a href="{{ route('login') }}" class="btn-add-cart">
                      <i class="fa fa-lock me-1"></i> Login to Order
                    </a>
                  @endauth
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
@endsection

@section('scripts')
<script>
  // Category filter
  document.querySelectorAll('.filter-tab').forEach(function(btn) {
    btn.addEventListener('click', function() {
      // Toggle active class
      document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('active'));
      this.classList.add('active');

      var filter = this.dataset.filter;
      document.querySelectorAll('.menu-item-col').forEach(function(item) {
        if (filter === 'all' || item.dataset.category === filter) {
          item.style.display = '';
        } else {
          item.style.display = 'none';
        }
      });
    });
  });
</script>
@endsection
