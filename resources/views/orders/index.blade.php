@extends('layouts.app')

@section('title', 'Feane - My Orders')

@section('styles')
<style>
  .page-hero {
    background: linear-gradient(135deg, rgba(24,28,37,0.93) 0%, rgba(24,28,37,0.75) 100%),
                url('{{ asset("images/hero-bg.jpg") }}') center/cover no-repeat;
    padding: 120px 0 60px;
    text-align: center;
  }
  .page-hero h1 { color: #fff; font-weight: 800; font-size: clamp(2rem, 4vw, 3rem); }
  .page-hero p { color: rgba(255,255,255,0.7); }
  .breadcrumb-item a { color: #ffbe33; text-decoration: none; }
  .breadcrumb-item.active { color: rgba(255,255,255,0.5); }
  .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.3); }

  /* Order card */
  .order-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    border: none;
    margin-bottom: 20px;
    overflow: hidden;
    transition: box-shadow 0.2s;
  }
  .order-card:hover { box-shadow: 0 8px 28px rgba(0,0,0,0.1); }
  .order-card-header {
    padding: 16px 22px;
    background: #fafafa;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
  }
  .order-id { font-weight: 800; color: #1a1f26; font-size: 16px; }
  .order-date { font-size: 13px; color: #adb5bd; margin-top: 2px; }
  .order-card-body { padding: 20px 22px; }

  /* Status pills */
  .status-pill {
    display: inline-block;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
  }
  .status-pending    { background: #fff3cd; color: #664d03; }
  .status-preparing  { background: #cff4fc; color: #055160; }
  .status-completed  { background: #d1e7dd; color: #0a3622; }
  .status-cancelled  { background: #f8d7da; color: #58151c; }

  /* Order items list */
  .order-item-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 0;
    border-bottom: 1px dashed #f0f0f0;
    font-size: 14px;
  }
  .order-item-row:last-child { border-bottom: none; }
  .order-qty { color: #ffbe33; font-weight: 800; margin-right: 6px; }
  .order-item-price { color: #6c757d; font-weight: 600; }

  /* Total */
  .order-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 14px;
    padding-top: 14px;
    border-top: 2px solid #f0f0f0;
  }
  .order-total-label { font-size: 14px; font-weight: 600; color: #6c757d; }
  .order-total-price { font-size: 22px; font-weight: 800; color: #ffbe33; }

  /* Cancel button */
  .btn-cancel-order {
    background: rgba(220,53,69,0.1);
    color: #dc3545;
    border: none;
    border-radius: 8px;
    padding: 8px 20px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s;
  }
  .btn-cancel-order:hover { background: #dc3545; color: #fff; }

  /* Empty state */
  .empty-state { text-align: center; padding: 60px 20px; }
  .empty-icon {
    width: 90px;
    height: 90px;
    background: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
  }
</style>
@endsection

@section('hero_area')
<div>
  @include('partials.header')
  <div class="page-hero">
    <div class="container">
      <h1>My Order History</h1>
      <p class="mt-2 mb-3">Track and manage all your food orders</p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center bg-transparent p-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item active">Orders</li>
        </ol>
      </nav>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container" style="padding: 50px 0 70px;">

  <!-- Header row -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 style="font-weight: 800; color: #1a1f26; margin: 0;">All Orders</h4>
      <p style="color: #adb5bd; font-size: 14px; margin: 0;">{{ $orders->count() }} order(s) total</p>
    </div>
    <a href="{{ route('menu') }}" style="background: #ffbe33; color: #1a1f26; font-weight: 700; border-radius: 25px; padding: 10px 26px; text-decoration: none; font-size: 14px; transition: all 0.2s;" onmouseover="this.style.background='#e0a800'" onmouseout="this.style.background='#ffbe33'">
      <i class="fa fa-plus me-1"></i> New Order
    </a>
  </div>

  @if($orders->isEmpty())
    <div class="empty-state" style="background: #fff; border-radius: 18px; box-shadow: 0 4px 16px rgba(0,0,0,0.06);">
      <div class="empty-icon"><i class="fa fa-file-text-o fa-2x text-muted"></i></div>
      <h5 style="font-weight: 700; color: #1a1f26;">No orders yet</h5>
      <p style="color: #adb5bd;">You haven't placed any food orders. Browse the menu and order something delicious!</p>
      <a href="{{ route('menu') }}" style="display: inline-block; background: #ffbe33; color: #1a1f26; font-weight: 700; border-radius: 25px; padding: 12px 32px; text-decoration: none; margin-top: 8px;">
        Browse Menu
      </a>
    </div>
  @else
    @foreach($orders as $order)
      <div class="order-card">

        <!-- Order Header -->
        <div class="order-card-header">
          <div>
            <div class="order-id">Order #{{ $order->id }}</div>
            <div class="order-date">
              <i class="fa fa-clock-o me-1"></i>
              {{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y — h:i A') }}
            </div>
          </div>
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <span class="status-pill status-{{ $order->status }}">
              {{ ucfirst($order->status) }}
            </span>

            {{-- Cancel button: only for pending orders --}}
            @if($order->status === 'pending')
              <form action="{{ route('orders.cancel', $order->id) }}" method="POST"
                onsubmit="return confirm('Cancel order #{{ $order->id }}? This cannot be undone.')">
                @csrf
                <button type="submit" class="btn-cancel-order">
                  <i class="fa fa-times me-1"></i> Cancel Order
                </button>
              </form>
            @elseif($order->status === 'preparing')
              <span style="font-size: 12px; color: #adb5bd;"><i class="fa fa-lock me-1"></i> Being prepared</span>
            @elseif($order->status === 'completed')
              <span style="font-size: 12px; color: #198754;"><i class="fa fa-check-circle me-1"></i> Completed</span>
            @elseif($order->status === 'cancelled')
              <span style="font-size: 12px; color: #dc3545;"><i class="fa fa-ban me-1"></i> Cancelled</span>
            @endif
          </div>
        </div>

        <!-- Order Items -->
        <div class="order-card-body">
          <div style="font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: #adb5bd; margin-bottom: 12px;">
            Items Ordered ({{ $order->orderItems->count() }})
          </div>

          @foreach($order->orderItems as $item)
            <div class="order-item-row">
              <span>
                <span class="order-qty">{{ $item->quantity }}×</span>
                {{ $item->food->title ?? 'Item no longer available' }}
              </span>
              <span class="order-item-price">${{ number_format($item->price * $item->quantity, 2) }}</span>
            </div>
          @endforeach

          <div class="order-total-row">
            <span class="order-total-label">Order Total</span>
            <span class="order-total-price">${{ number_format($order->total_price, 2) }}</span>
          </div>
        </div>

      </div>
    @endforeach
  @endif

</div>
@endsection
