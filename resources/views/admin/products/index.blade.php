@extends('layouts.admin')
@section('title', 'Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px;margin:0">All Products</h5>
        <p class="text-muted small mb-0">Manage your product catalog</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Product
    </a>
</div>

<div class="card-dark p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Search by name or brand..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary ms-1">Clear</a>
        </div>
    </form>
</div>

<div class="card-dark">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <div style="width:50px;height:50px;background:var(--surface2);border-radius:4px;overflow:hidden;display:flex;align-items:center;justify-content:center">
                            @if($product->image && file_exists(public_path($product->image)))
                                <img src="{{ asset($product->image) }}" style="width:100%;height:100%;object-fit:cover">
                            @else
                                <i class="bi bi-box text-muted"></i>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="fw-600" style="font-size:.9rem">{{ Str::limit($product->name, 35) }}</div>
                        <div class="text-muted small">{{ $product->brand }}</div>
                    </td>
                    <td><span class="badge bg-secondary">{{ $product->category->name }}</span></td>
                    <td>
                        <div style="color:var(--primary);font-weight:700">৳{{ number_format($product->effective_price) }}</div>
                        @if($product->discount_price)
                            <div class="text-muted small" style="text-decoration:line-through">৳{{ number_format($product->price) }}</div>
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.products.stock', $product) }}" class="d-flex gap-1">
                            @csrf
                            <input type="number" name="stock" value="{{ $product->stock }}" min="0"
                                style="width:65px;background:var(--surface2);border:1px solid #333;color:#fff;border-radius:4px;padding:2px 6px;font-size:.85rem">
                            <button type="submit" class="btn btn-sm"
                                style="background:rgba(232,0,13,.15);color:var(--primary);padding:2px 7px;font-size:.8rem;border:1px solid rgba(232,0,13,.3)">
                                Update
                            </button>
                        </form>
                    </td>
                    <td>
                        <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $product->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                  onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        <i class="bi bi-box fs-2 d-block mb-2"></i>No products found.
                        <a href="{{ route('admin.products.create') }}" class="text-danger">Add your first product</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div class="p-3 border-top border-secondary">{{ $products->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
