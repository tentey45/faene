@extends('layouts.admin')

@section('title', 'Feane Admin - Add Food Item')
@section('page_title', 'Add Food Item')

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
    transition: border-color 0.2s;
  }
  .img-preview-wrapper:hover { border-color: #ffbe33; }
  #imagePreview { width: 100%; height: 100%; object-fit: cover; display: none; }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="content-card">
      <div class="card-header-custom">
        <h5>Create New Food Item</h5>
        <a href="{{ route('admin.foods.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px; font-size: 13px;">
          ← Back to List
        </a>
      </div>
      <div style="padding: 28px;">
        <form action="{{ route('admin.foods.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="row g-3">
            <div class="col-md-8">
              <div class="mb-3">
                <label for="title" class="form-label">Food Title *</label>
                <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                  placeholder="e.g. Delicious Cheese Pizza" required value="{{ old('title') }}">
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
                    placeholder="0.00" step="0.01" min="0" required value="{{ old('price') }}"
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
                  <option value="Burger" {{ old('category') === 'Burger' ? 'selected' : '' }}>🍔 Burger</option>
                  <option value="Pizza" {{ old('category') === 'Pizza' ? 'selected' : '' }}>🍕 Pizza</option>
                  <option value="Pasta" {{ old('category') === 'Pasta' ? 'selected' : '' }}>🍝 Pasta</option>
                  <option value="Fries" {{ old('category') === 'Fries' ? 'selected' : '' }}>🍟 Fries</option>
                  <option value="Drinks" {{ old('category') === 'Drinks' ? 'selected' : '' }}>🥤 Drinks</option>
                  <option value="Dessert" {{ old('category') === 'Dessert' ? 'selected' : '' }}>🍰 Dessert</option>
                  <option value="Salad" {{ old('category') === 'Salad' ? 'selected' : '' }}>🥗 Salad</option>
                </select>
                @error('category')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label for="image" class="form-label">Food Image *</label>
                <input type="file" id="image" name="image"
                  class="form-control @error('image') is-invalid @enderror"
                  accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                  required
                  onchange="previewImage(this)">
                <small class="text-muted">JPG, PNG, GIF, WEBP — Max 2MB</small>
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
                  placeholder="Describe the food item — ingredients, taste, preparation..." rows="4"
                  required>{{ old('description') }}</textarea>
                @error('description')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <!-- Image Preview -->
            <div class="col-12">
              <div class="img-preview-wrapper" id="previewWrapper">
                <div id="previewPlaceholder" class="text-center text-muted">
                  <i class="fa fa-image fa-2x mb-2 d-block"></i>
                  <small>Image preview will appear here</small>
                </div>
                <img id="imagePreview" alt="Preview">
              </div>
            </div>

            <div class="col-12">
              <div class="d-flex gap-3 justify-content-end mt-3">
                <a href="{{ route('admin.foods.index') }}" class="btn btn-outline-secondary px-4" style="border-radius: 10px;">Cancel</a>
                <button type="submit" class="btn-primary-feane btn px-5">
                  <i class="fa fa-save me-2"></i> Create Food Item
                </button>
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
  function previewImage(input) {
    var preview = document.getElementById('imagePreview');
    var placeholder = document.getElementById('previewPlaceholder');

    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
        placeholder.style.display = 'none';
      }
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
@endsection
