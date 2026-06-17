@extends('layouts.app')

@section('title', 'Feane - Shopping Cart')

@section('hero_area')
<div class="hero_area sub_pages">
  <div class="bg-box">
    <img src="{{ asset('images/hero-bg.jpg') }}" alt="">
  </div>
  @include('partials.header')
</div>
@endsection

@section('content')
<section class="about_section layout_padding">
  <div class="container">
    <div class="heading_container heading_center mb-5">
      <h2>Your Shopping Cart</h2>
    </div>

    <div class="bg-white p-4 rounded shadow-sm border">
      @if(empty($cart))
        <div class="text-center py-5">
          <i class="fa fa-shopping-basket fa-3x mb-3 text-muted"></i>
          <p class="text-muted">Your cart is empty.</p>
          <a href="{{ route('menu') }}" class="btn btn-warning text-white mt-3 px-4 py-2" style="background: #ffbe33; border: none; border-radius: 20px;">Browse Menu & Order</a>
        </div>
      @else
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th scope="col" style="width: 15%">Image</th>
                <th scope="col">Food Item</th>
                <th scope="col">Price</th>
                <th scope="col" style="width: 15%">Quantity</th>
                <th scope="col">Total</th>
                <th scope="col" style="width: 10%">Action</th>
              </tr>
            </thead>
            <tbody>
              @php $total = 0; @endphp
              @foreach($cart as $id => $details)
                @php $total += $details['price'] * $details['quantity']; @endphp
                <tr>
                  <td>
                    @if($details['image'])
                      <img src="{{ asset($details['image']) }}" alt="{{ $details['title'] }}" class="img-fluid rounded" style="max-height: 80px; object-fit: cover;">
                    @else
                      <span class="text-muted">No Image</span>
                    @endif
                  </td>
                  <td class="align-middle">
                    <h5 class="font-weight-bold mb-0">{{ $details['title'] }}</h5>
                  </td>
                  <td class="align-middle">${{ number_format($details['price'], 2) }}</td>
                  <td class="align-middle">
                    <!-- simple display of quantity -->
                    <span class="font-weight-bold">{{ $details['quantity'] }}</span>
                  </td>
                  <td class="align-middle">${{ number_format($details['price'] * $details['quantity'], 2) }}</td>
                  <td class="align-middle">
                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                      @csrf
                      <button type="submit" class="btn btn-sm btn-danger px-3 py-2" style="border-radius: 20px;">
                        <i class="fa fa-trash" aria-hidden="true"></i> Remove
                      </button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <hr class="my-4">

        <div class="row justify-content-end pr-4">
          <div class="col-md-4 text-right">
            <h4 class="mb-3 font-weight-bold">Cart Summary</h4>
            <h5 class="mb-4">Grand Total: <span style="color: #ffbe33; font-weight: bold; font-size: 24px;">${{ number_format($total, 2) }}</span></h5>
            
            <form action="{{ route('checkout') }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-warning text-white btn-block py-3 font-weight-bold" style="background: #ffbe33; border: none; border-radius: 30px; font-size: 18px;">
                Place Order Now
              </button>
            </form>
          </div>
        </div>
      @endif
    </div>
  </div>
</section>
@endsection
