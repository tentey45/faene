@extends('layouts.admin')

@section('title', 'Feane Admin - Orders Management')
@section('page_title', 'Orders Management')

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
  <div class="card-header bg-white border-0 pt-4">
    <h5 class="font-weight-bold text-dark mb-0">Customer Food Orders</h5>
  </div>
  <div class="card-body">
    @if($orders->isEmpty())
      <div class="text-center py-5">
        <i class="fa fa-file-text-o fa-3x mb-3 text-muted"></i>
        <p class="text-muted">No orders found.</p>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Ordered Items</th>
              <th>Total Price</th>
              <th>Status</th>
              <th>Update Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach($orders as $order)
              <tr>
                <td class="font-weight-bold align-middle">#{{ $order->id }}</td>
                <td>
                  <div class="font-weight-bold text-dark">{{ $order->user->name ?? 'Deleted User' }}</div>
                  <small class="text-muted">{{ $order->user->email ?? '-' }}</small>
                </td>
                <td class="align-middle">
                  <ul class="list-unstyled mb-0" style="padding-left: 0;">
                    @foreach($order->orderItems as $item)
                      <li>
                        <small>
                          <strong style="color: #ffbe33;">{{ $item->quantity }}x</strong> 
                          {{ $item->food->title ?? 'Deleted Item' }} 
                          (${{{ number_format($item->price, 2) }}})
                        </small>
                      </li>
                    @endforeach
                  </ul>
                </td>
                <td class="align-middle font-weight-bold text-dark">${{ number_format($order->total_price, 2) }}</td>
                <td class="align-middle">
                  @if($order->status === 'pending')
                    <span class="badge badge-warning text-white px-3 py-2">Pending</span>
                  @elseif($order->status === 'preparing')
                    <span class="badge badge-info px-3 py-2">Preparing</span>
                  @elseif($order->status === 'completed')
                    <span class="badge badge-success px-3 py-2">Completed</span>
                  @elseif($order->status === 'cancelled')
                    <span class="badge badge-danger px-3 py-2">Cancelled</span>
                  @else
                    <span class="badge badge-secondary px-3 py-2">{{ ucfirst($order->status) }}</span>
                  @endif
                </td>
                <td class="align-middle">
                  <form action="{{ route('admin.orders.status.update', $order->id) }}" method="POST" class="d-inline-flex align-items-center">
                    @csrf
                    <select name="status" class="form-control form-control-sm mr-2" style="border-radius: 8px; width: 130px; height: 35px;">
                      <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                      <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>Preparing</option>
                      <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                      <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary px-3" style="border-radius: 20px; height: 35px; font-weight: bold;">
                      Update
                    </button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>
@endsection
