@extends('layouts.admin')

@section('title', 'Feane Admin - Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<!-- Stat Cards -->
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon" style="background: rgba(13,110,253,0.1); color: #0d6efd;">
        <i class="fa fa-users"></i>
      </div>
      <div class="stat-count">{{ $totalUsers }}</div>
      <div class="stat-label">Total Users</div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon" style="background: rgba(25,135,84,0.1); color: #198754;">
        <i class="fa fa-cutlery"></i>
      </div>
      <div class="stat-count">{{ $totalFoods }}</div>
      <div class="stat-label">Total Food Items</div>
      <a href="{{ route('admin.foods.index') }}" class="stat-link">Manage Foods →</a>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon" style="background: rgba(255,190,51,0.15); color: #ffbe33;">
        <i class="fa fa-calendar"></i>
      </div>
      <div class="stat-count">{{ $totalBookings }}</div>
      <div class="stat-label">Total Bookings</div>
      <a href="{{ route('admin.bookings.index') }}" class="stat-link">View Bookings →</a>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="stat-icon" style="background: rgba(220,53,69,0.1); color: #dc3545;">
        <i class="fa fa-file-text"></i>
      </div>
      <div class="stat-count">{{ $totalOrders }}</div>
      <div class="stat-label">Total Orders</div>
      <a href="{{ route('admin.orders.index') }}" class="stat-link">View Orders →</a>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- Recent Bookings -->
  <div class="col-lg-6">
    <div class="content-card">
      <div class="card-header-custom">
        <h5>Recent Bookings</h5>
        <a href="{{ route('admin.bookings.index') }}" style="color: #ffbe33; font-size: 13px; font-weight: 600; text-decoration: none;">View All →</a>
      </div>
      <div style="padding: 0 8px;">
        @if($recentBookings->isEmpty())
          <div class="text-center py-5 text-muted">
            <i class="fa fa-calendar-o fa-2x mb-2 d-block"></i>
            No bookings found.
          </div>
        @else
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Customer</th>
                <th>Date</th>
                <th>Guests</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentBookings as $booking)
                <tr>
                  <td>
                    <div style="font-weight: 600;">{{ $booking->user->name ?? 'Unknown' }}</div>
                    <div style="font-size: 12px; color: #adb5bd;">{{ $booking->user->email ?? '' }}</div>
                  </td>
                  <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}</td>
                  <td>{{ $booking->number_of_people }}</td>
                  <td>
                    <span class="badge-status badge-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
      </div>
    </div>
  </div>

  <!-- Recent Orders -->
  <div class="col-lg-6">
    <div class="content-card">
      <div class="card-header-custom">
        <h5>Recent Orders</h5>
        <a href="{{ route('admin.orders.index') }}" style="color: #ffbe33; font-size: 13px; font-weight: 600; text-decoration: none;">View All →</a>
      </div>
      <div style="padding: 0 8px;">
        @if($recentOrders->isEmpty())
          <div class="text-center py-5 text-muted">
            <i class="fa fa-file-text-o fa-2x mb-2 d-block"></i>
            No orders found.
          </div>
        @else
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentOrders as $order)
                <tr>
                  <td style="font-weight: 700;">#{{ $order->id }}</td>
                  <td>{{ $order->user->name ?? 'Unknown' }}</td>
                  <td style="font-weight: 700; color: #ffbe33;">${{ number_format($order->total_price, 2) }}</td>
                  <td>
                    <span class="badge-status badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
      </div>
    </div>
  </div>

  <!-- Latest Food Items with Image Previews -->
  <div class="col-12">
    <div class="content-card">
      <div class="card-header-custom">
        <h5>Latest Food Items</h5>
        <a href="{{ route('admin.foods.create') }}" class="btn-primary-feane btn" style="font-size: 13px; padding: 7px 18px;">
          <i class="fa fa-plus me-1"></i> Add New Food
        </a>
      </div>
      <div style="padding: 16px 16px 8px;">
        @php
          $latestFoods = \App\Models\Food::latest()->take(8)->get();
        @endphp
        @if($latestFoods->isEmpty())
          <div class="text-center py-4 text-muted">
            <i class="fa fa-cutlery fa-2x mb-2 d-block"></i>
            No food items yet. <a href="{{ route('admin.foods.create') }}" style="color: #ffbe33;">Add the first one!</a>
          </div>
        @else
          <div class="row g-3">
            @foreach($latestFoods as $food)
              <div class="col-6 col-sm-4 col-md-3">
                <div style="border-radius: 12px; overflow: hidden; border: 1px solid #f0f0f0; transition: box-shadow 0.2s;" onmouseover="this.style.boxShadow='0 6px 20px rgba(0,0,0,0.1)'" onmouseout="this.style.boxShadow='none'">
                  <div style="height: 130px; overflow: hidden; background: #f8f9fa; position: relative;">
                    @if($food->image && file_exists(public_path($food->image)))
                      <img src="{{ asset($food->image) }}" alt="{{ $food->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                      <img src="{{ asset('images/f1.png') }}" alt="{{ $food->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @endif
                    <div style="position: absolute; top: 8px; left: 8px; background: #ffbe33; color: #1a1f26; font-size: 10px; font-weight: 700; padding: 2px 10px; border-radius: 12px;">
                      {{ $food->category }}
                    </div>
                  </div>
                  <div style="padding: 10px 12px;">
                    <div style="font-weight: 700; font-size: 13px; color: #1a1f26; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $food->title }}</div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px;">
                      <span style="color: #ffbe33; font-weight: 800; font-size: 14px;">${{ number_format($food->price, 2) }}</span>
                      <a href="{{ route('admin.foods.edit', $food->id) }}" style="color: #0d6efd; font-size: 12px; text-decoration: none; font-weight: 600;">Edit</a>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>

</div>
@endsection
