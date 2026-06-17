@extends('layouts.admin')

@section('title', 'Feane Admin - Food Management')
@section('page_title', 'Food Management')

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 12px;">
  <div class="card-header bg-white border-0 pt-4 d-flex justify-content-between align-items-center">
    <h5 class="font-weight-bold text-dark mb-0">Food Items List</h5>
    <a href="{{ route('admin.foods.create') }}" class="btn btn-success px-4" style="border-radius: 20px; font-weight: 600;">
      <i class="fa fa-plus-circle mr-1"></i> Add Food Item
    </a>
  </div>
  <div class="card-body">
    @if($foods->isEmpty())
      <div class="text-center py-5">
        <i class="fa fa-cutlery fa-3x mb-3 text-muted"></i>
        <p class="text-muted">No food items found. Start by creating one!</p>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>Image</th>
              <th>Title</th>
              <th>Category</th>
              <th>Description</th>
              <th>Price</th>
              <th style="width: 15%">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($foods as $food)
              <tr>
                <td>
                  @if($food->image)
                    <img src="{{ asset($food->image) }}" alt="{{ $food->title }}" class="img-thumbnail" style="max-height: 70px; object-fit: cover;">
                  @else
                    <span class="text-muted">No Image</span>
                  @endif
                </td>
                <td class="font-weight-bold align-middle">{{ $food->title }}</td>
                <td class="align-middle"><span class="badge badge-secondary px-3 py-2" style="font-size: 14px;">{{ $food->category }}</span></td>
                <td class="align-middle text-muted">{{ Str::limit($food->description, 60) }}</td>
                <td class="align-middle font-weight-bold" style="color: #ffbe33;">${{ number_format($food->price, 2) }}</td>
                <td class="align-middle">
                  <div class="d-flex">
                    <a href="{{ route('admin.foods.edit', $food->id) }}" class="btn btn-sm btn-info mr-2" style="border-radius: 20px;">
                      <i class="fa fa-pencil"></i> Edit
                    </a>
                    <form action="{{ route('admin.foods.destroy', $food->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this food item?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger" style="border-radius: 20px;">
                        <i class="fa fa-trash"></i> Delete
                      </button>
                    </form>
                  </div>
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
