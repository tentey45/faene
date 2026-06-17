@extends('layouts.admin')

@section('title', 'Feane Admin - Table Reservations')
@section('page_title', 'Table Reservations')

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
  <div class="card-header bg-white border-0 pt-4">
    <h5 class="font-weight-bold text-dark mb-0">Table Reservations Requests</h5>
  </div>
  <div class="card-body">
    @if($bookings->isEmpty())
      <div class="text-center py-5">
        <i class="fa fa-calendar fa-3x mb-3 text-muted"></i>
        <p class="text-muted">No table reservation requests found.</p>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>User Details</th>
              <th>Reservation Date</th>
              <th>Time</th>
              <th>Guests</th>
              <th>Special Request</th>
              <th>Status</th>
              <th style="width: 20%">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($bookings as $booking)
              <tr>
                <td>
                  <div class="font-weight-bold text-dark">{{ $booking->user->name ?? 'Deleted User' }}</div>
                  <small class="text-muted">{{ $booking->user->email ?? '-' }}</small>
                </td>
                <td class="align-middle">{{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}</td>
                <td class="align-middle">{{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }}</td>
                <td class="align-middle font-weight-bold text-dark">{{ $booking->number_of_people }}</td>
                <td class="align-middle text-muted">{{ $booking->special_request ?? '-' }}</td>
                <td class="align-middle">
                  @if($booking->status === 'pending')
                    <span class="badge badge-warning text-white px-3 py-2">Pending</span>
                  @elseif($booking->status === 'approved')
                    <span class="badge badge-success px-3 py-2">Approved</span>
                  @elseif($booking->status === 'rejected')
                    <span class="badge badge-danger px-3 py-2">Rejected</span>
                  @else
                    <span class="badge badge-secondary px-3 py-2">{{ ucfirst($booking->status) }}</span>
                  @endif
                </td>
                <td class="align-middle">
                  @if($booking->status === 'pending')
                    <div class="d-flex">
                      <form action="{{ route('admin.bookings.approve', $booking->id) }}" method="POST" class="mr-2">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success px-3 py-2" style="border-radius: 20px; font-weight: 600;">
                          <i class="fa fa-check"></i> Approve
                        </button>
                      </form>
                      <form action="{{ route('admin.bookings.reject', $booking->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger px-3 py-2" style="border-radius: 20px; font-weight: 600;">
                          <i class="fa fa-times"></i> Reject
                        </button>
                      </form>
                    </div>
                  @else
                    <span class="text-muted small">Processed</span>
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
@endsection
