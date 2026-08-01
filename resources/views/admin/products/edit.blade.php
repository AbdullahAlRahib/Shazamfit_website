@extends('layouts.admin')
@section('title', 'Edit Product')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px;margin:0">Edit Product</h5>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card-dark p-4">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-4">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $product->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Price (BDT) *</label>
                        <input type="number" name="price" class="form-control"
                               value="{{ old('price', $product->price) }}" required min="0" step="1">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Discount Price (BDT)</label>
                        <input type="number" name="discount_price" class="form-control"
                               value="{{ old('discount_price', $product->discount_price) }}" min="0" step="1">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Stock *</label>
                        <input type="number" name="stock" class="form-control"
                               value="{{ old('stock', $product->stock) }}" required min="0">
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-4">
                        <label class="form-label">Brand</label>
                        <input type="text" name="brand" class="form-control" value="{{ old('brand', $product->brand) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Weight / Size</label>
                        <input type="text" name="weight" class="form-control" value="{{ old('weight', $product->weight) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Flavor</label>
                        <input type="text" name="flavor" class="form-control" value="{{ old('flavor', $product->flavor) }}">
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Category *</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Image</label>
                    @if($product->image && file_exists(public_path($product->image)))
                        <div class="mb-2">
                            <img src="{{ asset($product->image) }}"
                                 style="max-height:130px;width:100%;object-fit:contain;border-radius:4px;background:var(--surface2)">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this)">
                    <img id="imgPreview" src="#" alt="Preview"
                         style="display:none;max-height:130px;width:100%;object-fit:contain;margin-top:8px;border-radius:4px">
                    <div class="text-muted small mt-1">Leave empty to keep current image</div>
                </div>

                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                               {{ $product->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active (visible to customers)</label>
                    </div>
                </div>
            </div>
        </div>

        <hr class="border-secondary">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-2"></i>Update Product
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    const preview = document.getElementById('imgPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
