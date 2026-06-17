@extends('layouts.app')

@section('title', 'Feane - Edit Booking')

@section('styles')
<style>
  .page-hero {
    background: linear-gradient(135deg, rgba(24,28,37,0.93) 0%, rgba(24,28,37,0.75) 100%),
                url('{{ asset("images/hero-bg.jpg") }}') center/cover no-repeat;
    padding: 120px 0 60px;
    text-align: center;
  }
  .page-hero h1 { color: #fff; font-weight: 800; font-size: 2.5rem; }
  .page-hero p { color: rgba(255,255,255,0.7); }
  .breadcrumb-item a { color: #ffbe33; text-decoration: none; }
  .breadcrumb-item.active { color: rgba(255,255,255,0.5); }
  .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.3); }

  .panel-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.07);
    overflow: hidden;
  }
  .panel-header {
    padding: 20px 28px;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .panel-header h5 { font-weight: 800; color: #1a1f26; margin: 0; font-size: 17px; }

  .form-label { font-weight: 600; font-size: 14px; color: #1a1f26; margin-bottom: 5px; }
  .form-control {
    border-radius: 10px;
    border: 1.5px solid #e0e0e0;
    padding: 12px 15px;
    font-size: 14px;
    transition: border-color 0.2s;
  }
  .form-control:focus { border-color: #ffbe33; box-shadow: 0 0 0 3px rgba(255,190,51,0.15); }

  .btn-save {
    background: #ffbe33;
    color: #1a1f26;
    border: none;
    border-radius: 10px;
    padding: 13px 36px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s;
  }
  .btn-save:hover { background: #e0a800; transform: translateY(-1px); }
</style>
@endsection

@section('hero_area')
<div>
  @include('partials.header')
  <div class="page-hero">
    <div class="container">
      <h1>Edit Booking</h1>
      <p class="mt-2 mb-3">Update your pending table reservation</p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center bg-transparent p-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('bookings.index') }}">My Bookings</a></li>
          <li class="breadcrumb-item active">Edit</li>
        </ol>
      </nav>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container" style="padding: 50px 0 70px;">
  <div class="row justify-content-center">
    <div class="col-lg-6">

      <!-- Pending status notice -->
      <div style="background: rgba(255,190,51,0.1); border: 1px solid rgba(255,190,51,0.3); border-radius: 12px; padding: 14px 18px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
        <i class="fa fa-info-circle" style="color: #ffbe33; font-size: 18px;"></i>
        <div>
          <strong style="font-size: 14px; color: #1a1f26;">Editing Pending Booking</strong>
          <div style="font-size: 13px; color: #6c757d; margin-top: 2px;">You can only edit bookings that are still <strong>Pending</strong> review. Once approved or rejected, they are locked.</div>
        </div>
      </div>

      <div class="panel-card">
        <div class="panel-header">
          <h5><i class="fa fa-pencil me-2" style="color: #ffbe33;"></i>Update Reservation</h5>
          <a href="{{ route('bookings.index') }}" style="color: #adb5bd; font-size: 13px; text-decoration: none;">← Back to My Bookings</a>
        </div>

        <div style="padding: 28px;">
          <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
              <label for="booking_date" class="form-label">Date</label>
              <input type="date" id="booking_date" name="booking_date"
                class="form-control @error('booking_date') is-invalid @enderror"
                required min="{{ date('Y-m-d') }}"
                value="{{ old('booking_date', $booking->booking_date) }}">
              @error('booking_date')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="booking_time" class="form-label">Time</label>
              <input type="time" id="booking_time" name="booking_time"
                class="form-control @error('booking_time') is-invalid @enderror"
                required
                value="{{ old('booking_time', \Carbon\Carbon::parse($booking->booking_time)->format('H:i')) }}">
              @error('booking_time')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="number_of_people" class="form-label">Number of Guests</label>
              <input type="number" id="number_of_people" name="number_of_people"
                class="form-control @error('number_of_people') is-invalid @enderror"
                required min="1" max="20"
                value="{{ old('number_of_people', $booking->number_of_people) }}">
              @error('number_of_people')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4">
              <label for="special_request" class="form-label">Special Request <span class="text-muted fw-normal">(optional)</span></label>
              <input type="text" id="special_request" name="special_request"
                class="form-control"
                placeholder="e.g. Birthday, window seat..."
                value="{{ old('special_request', $booking->special_request) }}">
            </div>

            <div class="d-flex gap-3 justify-content-between">
              {{-- Delete button --}}
              <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete this booking?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger px-4" style="border-radius: 10px; font-weight: 600; padding: 12px 24px;">
                  <i class="fa fa-trash me-1"></i> Delete Booking
                </button>
              </form>

              {{-- Save button --}}
              <button type="submit" class="btn-save">
                <i class="fa fa-save me-2"></i> Save Changes
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
