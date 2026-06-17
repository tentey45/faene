@extends('layouts.app')

@section('title', 'Feane - My Reservations')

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

  .panel-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.07);
    border: none;
    overflow: hidden;
  }
  .panel-card .panel-header {
    padding: 20px 24px;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .panel-card .panel-header h5 { font-weight: 800; color: #1a1f26; margin: 0; font-size: 17px; }

  /* Form */
  .form-label { font-weight: 600; font-size: 14px; color: #1a1f26; margin-bottom: 5px; }
  .form-control {
    border-radius: 10px;
    border: 1.5px solid #e0e0e0;
    padding: 11px 15px;
    font-size: 14px;
    transition: border-color 0.2s;
  }
  .form-control:focus { border-color: #ffbe33; box-shadow: 0 0 0 3px rgba(255,190,51,0.15); }
  .btn-submit-booking {
    width: 100%;
    background: #ffbe33;
    color: #1a1f26;
    border: none;
    border-radius: 10px;
    padding: 13px;
    font-size: 15px;
    font-weight: 700;
    transition: all 0.2s;
    cursor: pointer;
  }
  .btn-submit-booking:hover { background: #e0a800; transform: translateY(-1px); }

  /* Status pills */
  .status-pill {
    display: inline-block;
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.3px;
  }
  .status-pending  { background: #fff3cd; color: #664d03; }
  .status-approved { background: #d1e7dd; color: #0a3622; }
  .status-rejected { background: #f8d7da; color: #58151c; }

  /* Table */
  .table th {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #adb5bd;
    border-top: none;
    padding: 14px 16px;
  }
  .table td { padding: 14px 16px; vertical-align: middle; }
  .table-hover tbody tr:hover { background: #fffdf5; }

  /* Action buttons */
  .btn-action {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border-radius: 8px;
    padding: 6px 14px;
    font-size: 13px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
  }
  .btn-edit  { background: rgba(13,110,253,0.1); color: #0d6efd; }
  .btn-edit:hover { background: #0d6efd; color: #fff; }
  .btn-delete { background: rgba(220,53,69,0.1); color: #dc3545; }
  .btn-delete:hover { background: #dc3545; color: #fff; }
  .locked-note { font-size: 12px; color: #adb5bd; }
</style>
@endsection

@section('hero_area')
<div>
  @include('partials.header')
  <div class="page-hero">
    <div class="container">
      <h1>My Table Reservations</h1>
      <p class="mt-2 mb-3">Book a table or manage your existing reservations</p>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center bg-transparent p-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item active">Bookings</li>
        </ol>
      </nav>
    </div>
  </div>
</div>
@endsection

@section('content')
<div class="container" style="padding: 50px 0 70px;">
  <div class="row g-4">

    {{-- ── BOOKING FORM ── --}}
    <div class="col-lg-5">
      <div class="panel-card">
        <div class="panel-header">
          <h5><i class="fa fa-calendar-plus-o me-2" style="color: #ffbe33;"></i>Book a Table</h5>
        </div>
        <div style="padding: 24px;">
          <form action="{{ route('bookings.store') }}" method="POST">
            @csrf

            <div class="mb-3">
              <label for="booking_date" class="form-label">Date</label>
              <input type="date" id="booking_date" name="booking_date"
                class="form-control @error('booking_date') is-invalid @enderror"
                required min="{{ date('Y-m-d') }}" value="{{ old('booking_date') }}">
              @error('booking_date')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="booking_time" class="form-label">Time</label>
              <input type="time" id="booking_time" name="booking_time"
                class="form-control @error('booking_time') is-invalid @enderror"
                required value="{{ old('booking_time') }}">
              @error('booking_time')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="number_of_people" class="form-label">Number of Guests</label>
              <input type="number" id="number_of_people" name="number_of_people"
                class="form-control @error('number_of_people') is-invalid @enderror"
                required min="1" max="20" placeholder="e.g. 4"
                value="{{ old('number_of_people') }}">
              @error('number_of_people')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4">
              <label for="special_request" class="form-label">Special Request <span class="text-muted fw-normal">(optional)</span></label>
              <input type="text" id="special_request" name="special_request"
                class="form-control"
                placeholder="e.g. Birthday, window seat, allergies..."
                value="{{ old('special_request') }}">
            </div>

            <button type="submit" class="btn-submit-booking">
              <i class="fa fa-check me-2"></i> Submit Booking Request
            </button>
          </form>
        </div>
      </div>
    </div>

    {{-- ── BOOKING HISTORY ── --}}
    <div class="col-lg-7">
      <div class="panel-card h-100">
        <div class="panel-header">
          <h5><i class="fa fa-history me-2" style="color: #ffbe33;"></i>My Reservation History</h5>
          <span style="font-size: 13px; color: #adb5bd;">{{ $bookings->count() }} booking(s)</span>
        </div>

        @if($bookings->isEmpty())
          <div class="text-center py-5 px-4">
            <div style="width: 80px; height: 80px; background: #f8f9fa; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
              <i class="fa fa-calendar-o fa-2x text-muted"></i>
            </div>
            <h6 style="font-weight: 700; color: #1a1f26;">No reservations yet</h6>
            <p class="text-muted small">Fill out the booking form to reserve your table!</p>
          </div>
        @else
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead>
                <tr>
                  <th>Date & Time</th>
                  <th>Guests</th>
                  <th>Special Request</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($bookings as $booking)
                  <tr>
                    <td>
                      <div style="font-weight: 700; color: #1a1f26; font-size: 14px;">
                        {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}
                      </div>
                      <div style="font-size: 12px; color: #adb5bd; margin-top: 2px;">
                        {{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }}
                      </div>
                    </td>
                    <td>
                      <span style="font-weight: 600; font-size: 14px;">{{ $booking->number_of_people }}</span>
                      <span style="font-size: 12px; color: #adb5bd;"> pax</span>
                    </td>
                    <td style="font-size: 13px; color: #6c757d; max-width: 140px;">
                      {{ $booking->special_request ? Str::limit($booking->special_request, 40) : '—' }}
                    </td>
                    <td>
                      <span class="status-pill status-{{ $booking->status }}">
                        {{ ucfirst($booking->status) }}
                      </span>
                    </td>
                    <td>
                      @if($booking->status === 'pending')
                        <div class="d-flex gap-2 flex-wrap">
                          {{-- Edit --}}
                          <a href="{{ route('bookings.edit', $booking->id) }}" class="btn-action btn-edit">
                            <i class="fa fa-pencil"></i> Edit
                          </a>
                          {{-- Delete --}}
                          <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST"
                            onsubmit="return confirm('Cancel this booking? This cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete">
                              <i class="fa fa-trash"></i> Delete
                            </button>
                          </form>
                        </div>
                      @else
                        <span class="locked-note">
                          <i class="fa fa-lock me-1"></i>
                          {{ ucfirst($booking->status) }}
                        </span>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>

  </div>
</div>
@endsection
