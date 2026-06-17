@extends('layouts.app')

@section('title', 'Feane - My Dashboard')

@section('styles')
<style>
  .dash-hero {
    background: linear-gradient(135deg, #1a1f26, #2d3541);
    padding: 80px 0 40px;
  }
  .dash-hero h1 { color: #fff; font-weight: 800; font-size: 2.2rem; }
  .dash-hero p { color: rgba(255,255,255,0.6); }
  .dash-hero .welcome-badge {
    display: inline-block;
    background: rgba(255,190,51,0.15);
    color: #ffbe33;
    border: 1px solid rgba(255,190,51,0.3);
    border-radius: 20px;
    padding: 4px 16px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 12px;
  }

  /* Stat Cards */
  .stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 28px 24px;
    border: none;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    display: flex;
    align-items: center;
    gap: 18px;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,0.1); }
  .stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    flex-shrink: 0;
  }
  .stat-icon.yellow { background: rgba(255,190,51,0.15); color: #ffbe33; }
  .stat-icon.blue { background: rgba(13,110,253,0.12); color: #0d6efd; }
  .stat-icon.green { background: rgba(25,135,84,0.12); color: #198754; }
  .stat-count { font-size: 28px; font-weight: 800; color: #1a1f26; line-height: 1; }
  .stat-label { font-size: 13px; color: #6c757d; font-weight: 500; margin-top: 4px; }

  /* Section cards */
  .dash-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    border: none;
    overflow: hidden;
  }
  .dash-card .card-header {
    background: #fff;
    border-bottom: 1px solid #f0f0f0;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .dash-card .card-header h5 {
    font-weight: 700;
    color: #1a1f26;
    margin: 0;
    font-size: 16px;
  }

  /* Status badges */
  .status-pill {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
  }
  .status-pending { background: #fff3cd; color: #664d03; }
  .status-approved, .status-completed { background: #d1e7dd; color: #0a3622; }
  .status-rejected, .status-cancelled { background: #f8d7da; color: #58151c; }
  .status-preparing { background: #cff4fc; color: #055160; }

  /* Food mini-cards */
  .rec-food-card {
    border: none;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
    height: 100%;
    transition: transform 0.25s;
  }
  .rec-food-card:hover { transform: translateY(-5px); }
  .rec-food-card .img-wrap { height: 160px; overflow: hidden; background: #f8f9fa; }
  .rec-food-card .img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s; }
  .rec-food-card:hover .img-wrap img { transform: scale(1.08); }
  .rec-food-card .card-body { padding: 14px; }
  .rec-food-card .food-name { font-weight: 700; font-size: 14px; color: #1a1f26; margin-bottom: 4px; }
  .rec-food-card .food-price { color: #ffbe33; font-weight: 800; font-size: 16px; }

  /* Quick Action Buttons */
  .quick-action-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    background: #f8f9fa;
    border-radius: 12px;
    text-decoration: none;
    color: #1a1f26;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.2s;
    margin-bottom: 12px;
  }
  .quick-action-btn:hover {
    background: #ffbe33;
    color: #1a1f26;
  }
  .quick-action-btn i { font-size: 18px; width: 20px; text-align: center; }

  .empty-state {
    text-align: center;
    padding: 32px 20px;
    color: #adb5bd;
  }
  .empty-state i { font-size: 36px; margin-bottom: 12px; display: block; }
  .empty-state p { margin: 0; font-size: 14px; }
</style>
@endsection

@section('hero_area')
<div>
  @include('partials.header')
  <div class="dash-hero">
    <div class="container">
      <span class="welcome-badge">👋 Welcome back!</span>
      <h1>{{ Auth::user()->name }}'s Dashboard</h1>
      <p>Manage your orders, bookings, and explore our latest menu.</p>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container" style="padding: 40px 0 60px;">

  {{-- ── STATS CARDS ── --}}
  <div class="row g-3 mb-4">
    <div class="col-sm-4">
      <div class="stat-card">
        <div class="stat-icon yellow"><i class="fa fa-shopping-cart"></i></div>
        <div>
          <div class="stat-count">{{ $totalOrders }}</div>
          <div class="stat-label">Total Orders</div>
        </div>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-calendar"></i></div>
        <div>
          <div class="stat-count">{{ $totalBookings }}</div>
          <div class="stat-label">Total Bookings</div>
        </div>
      </div>
    </div>
    <div class="col-sm-4">
      <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-cutlery"></i></div>
        <div>
          <div class="stat-count">{{ $totalFoods }}</div>
          <div class="stat-label">Food Items Available</div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">

    {{-- ── QUICK ACTIONS ── --}}
    <div class="col-lg-3">
      <div class="dash-card h-100">
        <div class="card-header">
          <h5>Quick Actions</h5>
        </div>
        <div style="padding: 20px;">
          <a href="{{ route('menu') }}" class="quick-action-btn">
            <i class="fa fa-cutlery"></i> Browse Menu
          </a>
          <a href="{{ route('cart.view') }}" class="quick-action-btn">
            <i class="fa fa-shopping-cart"></i> View Cart
            @php $cartCount = session('cart') ? count(session('cart')) : 0; @endphp
            @if($cartCount > 0)
              <span class="ms-auto badge" style="background: #ffbe33; color: #222; border-radius: 12px;">{{ $cartCount }}</span>
            @endif
          </a>
          <a href="{{ route('bookings.index') }}" class="quick-action-btn">
            <i class="fa fa-calendar-plus-o"></i> Book a Table
          </a>
          <a href="{{ route('orders.index') }}" class="quick-action-btn">
            <i class="fa fa-history"></i> Order History
          </a>
        </div>
      </div>
    </div>

    {{-- ── RECENT ORDERS ── --}}
    <div class="col-lg-5">
      <div class="dash-card h-100">
        <div class="card-header">
          <h5>Recent Orders</h5>
          <a href="{{ route('orders.index') }}" style="color: #ffbe33; font-size: 13px; font-weight: 600; text-decoration: none;">View All →</a>
        </div>
        <div style="padding: 12px 24px 20px;">
          @if($recentOrders->isEmpty())
            <div class="empty-state">
              <i class="fa fa-file-text-o"></i>
              <p>No orders placed yet.</p>
              <a href="{{ route('menu') }}" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill mt-2 px-4">Order Now</a>
            </div>
          @else
            @foreach($recentOrders as $order)
              <div style="padding: 14px 0; border-bottom: 1px solid #f0f0f0;">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <div style="font-weight: 700; font-size: 14px; color: #1a1f26;">Order #{{ $order->id }}</div>
                    <div style="font-size: 12px; color: #adb5bd; margin-top: 2px;">
                      {{ $order->orderItems->count() }} item(s) ·
                      {{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y') }}
                    </div>
                  </div>
                  <div class="text-end">
                    <div style="font-weight: 800; color: #ffbe33; font-size: 15px;">${{ number_format($order->total_price, 2) }}</div>
                    <span class="status-pill status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                  </div>
                </div>
              </div>
            @endforeach
          @endif
        </div>
      </div>
    </div>

    {{-- ── RECENT BOOKINGS ── --}}
    <div class="col-lg-4">
      <div class="dash-card h-100">
        <div class="card-header">
          <h5>Recent Bookings</h5>
          <a href="{{ route('bookings.index') }}" style="color: #ffbe33; font-size: 13px; font-weight: 600; text-decoration: none;">View All →</a>
        </div>
        <div style="padding: 12px 24px 20px;">
          @if($recentBookings->isEmpty())
            <div class="empty-state">
              <i class="fa fa-calendar-o"></i>
              <p>No table bookings yet.</p>
              <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill mt-2 px-4">Book Now</a>
            </div>
          @else
            @foreach($recentBookings as $booking)
              <div style="padding: 14px 0; border-bottom: 1px solid #f0f0f0;">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <div style="font-weight: 700; font-size: 14px; color: #1a1f26;">
                      {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}
                    </div>
                    <div style="font-size: 12px; color: #adb5bd; margin-top: 2px;">
                      {{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }} · {{ $booking->number_of_people }} guests
                    </div>
                  </div>
                  <span class="status-pill status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                </div>
              </div>
            @endforeach
          @endif
        </div>
      </div>
    </div>

  </div>

  {{-- ── RECOMMENDED FOODS ── --}}
  @if($foods->count() > 0)
  <div class="mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 style="font-weight: 800; color: #1a1f26; margin: 0;">Recommended For You</h4>
      <a href="{{ route('menu') }}" style="color: #ffbe33; font-weight: 600; text-decoration: none; font-size: 14px;">See All Menu →</a>
    </div>
    <div class="row g-3">
      @foreach($foods as $food)
        <div class="col-6 col-sm-4 col-lg-2">
          <div class="card rec-food-card">
            <div class="img-wrap">
              @if($food->image && file_exists(public_path($food->image)))
                <img src="{{ asset($food->image) }}" alt="{{ $food->title }}" loading="lazy">
              @else
                <img src="{{ asset('images/f1.png') }}" alt="{{ $food->title }}" loading="lazy">
              @endif
            </div>
            <div class="card-body">
              <div class="food-name">{{ Str::limit($food->title, 20) }}</div>
              <div class="food-price">${{ number_format($food->price, 2) }}</div>
              <form action="{{ route('cart.add', $food->id) }}" method="POST" class="mt-2">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn btn-sm w-100 fw-bold" style="background: #ffbe33; color: #1a1f26; border-radius: 10px; font-size: 12px; border: none;">
                  + Add
                </button>
              </form>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
  @endif

</div>
@endsection
