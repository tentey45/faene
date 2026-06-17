@extends('layouts.admin')

@section('title', 'Feane Admin - Edit Food Item')
@section('page_title', 'Edit Food Item')

@section('styles')
<style>
  .form-label { font-weight: 600; font-size: 14px; color: #1a1f26; margin-bottom: 6px; }
  .form-control, .form-select {
    border-radius: 10px;
    border: 1.5px solid #e0e0e0;
    padding: 12px 16px;
    font-size: 14px;
    transition: border-color 0.2s;
  }
  .form-control:focus, .form-select:focus {
    border-color: #ffbe33;
    box-shadow: 0 0 0 3px rgba(255,190,51,0.15);
  }
  .img-preview-wrapper {
    border: 2px dashed #e0e0e0;
    border-radius: 14px;
    height: 180px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #fafafa;
    margin-top: 8px;
  }
  .current-img { width: 100%; height: 100%; object-fit: cover; border-radius: 12px; }
  #newImagePreview { width: 100%; height: 100%; object-fit: cover; display: none; }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="content-card">
      <div class="card-header-custom">
        <h5>Edit: {{ $food->title }}</h5>
        <a href="{{ route('admin.foods.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px; font-size: 13px;">
          ← Back to List
        </a>
      </div>
      <div style="padding: 28px;">
        <form action="{{ route('admin.foods.update', $food->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="row g-3">
            <div class="col-md-8">
              <div class="mb-3">
                <label for="title" class="form-label">Food Title *</label>
                <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                  placeholder="e.g. Delicious Cheese Pizza" required value="{{ old('title', $food->title) }}">
                @error('title')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="col-md-4">
              <div class="mb-3">
                <label for="price" class="form-label">Price (USD) *</label>
                <div class="input-group">
                  <span class="input-group-text" style="border-radius: 10px 0 0 10px; background: #f8f9fa; border: 1.5px solid #e0e0e0; border-right: none; font-weight: 700; color: #ffbe33;">$</span>
                  <input type="number" id="price" name="price" class="form-control @error('price') is-invalid @enderror"
                    placeholder="0.00" step="0.01" min="0" required value="{{ old('price', $food->price) }}"
                    style="border-radius: 0 10px 10px 0; border-left: none;">
                </div>
                @error('price')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label for="category" class="form-label">Category *</label>
                <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
                  <option value="">Select a Category</option>
                  <option value="Burger" {{ old('category', $food->category) === 'Burger' ? 'selected' : '' }}>🍔 Burger</option>
                  <option value="Pizza" {{ old('category', $food->category) === 'Pizza' ? 'selected' : '' }}>🍕 Pizza</option>
                  <option value="Pasta" {{ old('category', $food->category) === 'Pasta' ? 'selected' : '' }}>🍝 Pasta</option>
                  <option value="Fries" {{ old('category', $food->category) === 'Fries' ? 'selected' : '' }}>🍟 Fries</option>
                  <option value="Drinks" {{ old('category', $food->category) === 'Drinks' ? 'selected' : '' }}>🥤 Drinks</option>
                  <option value="Dessert" {{ old('category', $food->category) === 'Dessert' ? 'selected' : '' }}>🍰 Dessert</option>
                  <option value="Salad" {{ old('category', $food->category) === 'Salad' ? 'selected' : '' }}>🥗 Salad</option>
                </select>
                @error('category')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label">Current Image</label>
                <div class="img-preview-wrapper">
                  @if($food->image && file_exists(public_path($food->image)))
                    <img src="{{ asset($food->image) }}" alt="{{ $food->title }}" class="current-img" id="currentImg">
                    <img id="newImagePreview" alt="New Preview">
                  @else
                    <div class="text-center text-muted" id="noImageText">
                      <i class="fa fa-image fa-2x mb-1 d-block"></i>
                      <small>No image set</small>
                    </div>
                    <img id="newImagePreview" alt="New Preview">
                  @endif
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="mb-3">
                <label for="image" class="form-label">Replace Image <span class="text-muted fw-normal">(optional)</span></label>
                <input type="file" id="image" name="image"
                  class="form-control @error('image') is-invalid @enderror"
                  accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                  onchange="previewNewImage(this)">
                <small class="text-muted">Leave empty to keep current image. Old image will be deleted automatically.</small>
                @error('image')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="col-12">
              <div class="mb-3">
                <label for="description" class="form-label">Description *</label>
                <textarea id="description" name="description"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Describe the food item..." rows="4"
                  required>{{ old('description', $food->description) }}</textarea>
                @error('description')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="col-12">
              <div class="d-flex gap-3 justify-content-between align-items-center mt-3">
                <form action="{{ route('admin.foods.destroy', $food->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this food item?');" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-outline-danger px-4" style="border-radius: 10px;">
                    <i class="fa fa-trash me-1"></i> Delete
                  </button>
                </form>
                <div class="d-flex gap-2">
                  <a href="{{ route('admin.foods.index') }}" class="btn btn-outline-secondary px-4" style="border-radius: 10px;">Cancel</a>
                  <button type="submit" class="btn-primary-feane btn px-5">
                    <i class="fa fa-save me-2"></i> Update Food Item
                  </button>
                </div>
              </div>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  function previewNewImage(input) {
    var newPreview = document.getElementById('newImagePreview');
    var currentImg = document.getElementById('currentImg');
    var noImgText = document.getElementById('noImageText');

    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        newPreview.src = e.target.result;
        newPreview.style.display = 'block';
        if (currentImg) currentImg.style.display = 'none';
        if (noImgText) noImgText.style.display = 'none';
      }
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
@endsection
