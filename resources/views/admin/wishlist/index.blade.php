@extends('layouts.admin')
@section('title', 'Wishlist Demand')

@section('content')
<div class="mb-4">
    <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px;margin:0">Wishlist Demand</h5>
    <p class="small mb-0" style="color:#999">Products customers want — restock these first. Customers are notified automatically when stock goes from 0 to available.</p>
</div>

<div class="card-dark">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Stock</th>
                    <th>Wishlisted By</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:40px;height:40px;background:var(--surface2);border-radius:6px;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center">
                                @if($product->image && file_exists(public_path($product->image)))
                                    <img src="{{ asset($product->image) }}" style="width:100%;height:100%;object-fit:cover">
                                @else
                                    <i class="bi bi-box" style="color:#666"></i>
                                @endif
                            </div>
                            <div>
                                <div class="fw-bold small">{{ $product->name }}</div>
                                <div class="small" style="color:#999">{{ $product->category->name ?? '' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($product->stock > 0)
                        <span class="badge bg-success">{{ $product->stock }} in stock</span>
                        @else
                        <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge" style="background:rgba(232,0,13,.15);color:var(--primary);font-size:.8rem">
                            <i class="bi bi-heart-fill me-1"></i>{{ $product->wishlists_count }} {{ Str::plural('customer', $product->wishlists_count) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil me-1"></i>Update Stock
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4" style="color:#999">
                        <i class="bi bi-heart fs-2 d-block mb-2"></i>No products have been wishlisted yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $products->links() }}</div>
@endsection
