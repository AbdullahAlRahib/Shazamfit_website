@extends('layouts.app')
@section('title', 'My Cart')

@section('content')
<div class="container py-4" style="max-width:1100px">
    <h2 class="section-title mb-4">My <span>Cart</span></h2>

    <div id="cartEmptyState" class="text-center py-5 card-dark" style="display:{{ $items->count() ? 'none' : 'block' }}">
        <i class="bi bi-cart-x" style="font-size:5rem;color:#333"></i>
        <h4 class="mt-3" style="font-family:'Bebas Neue';font-size:2rem">Your Cart is Empty</h4>
        <p class="text-muted">Browse our products and add something to your cart!</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg mt-2">
            <i class="bi bi-bag me-2"></i>Shop Now
        </a>
    </div>

    <div id="cartContent" class="row g-4" style="display:{{ $items->count() ? 'flex' : 'none' }}">
        {{-- Cart Items --}}
        <div class="col-lg-8">
            <div class="card-dark" id="cartItemsList">
                @foreach($items as $item)
                <div class="p-4 d-flex gap-3 align-items-start cart-row {{ !$loop->last ? 'border-bottom border-secondary' : '' }}" data-item-id="{{ $item->id }}">
                    {{-- Product Image --}}
                    <div style="width:80px;height:80px;background:var(--surface2);border-radius:6px;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center">
                        @if($item->product->image && file_exists(public_path($item->product->image)))
                            <img src="{{ asset($item->product->image) }}" style="width:100%;height:100%;object-fit:cover" alt="{{ $item->product->name }}">
                        @else
                            <i class="bi bi-box" style="font-size:2rem;color:#333"></i>
                        @endif
                    </div>
                    {{-- Details --}}
                    <div class="flex-grow-1">
                        <a href="{{ route('products.show', $item->product->slug) }}" class="text-decoration-none text-white">
                            <h6 class="mb-1" style="font-size:.9rem;line-height:1.3">{{ $item->product->name }}</h6>
                        </a>
                        <div class="text-muted small mb-2">{{ $item->product->brand }}</div>
                        @if($item->has_discount ?? false)
                            <div class="price-tag item-line-total">৳{{ number_format($item->sale_price * $item->quantity) }}</div>
                            <div class="small mt-1">
                                <span class="text-decoration-line-through text-muted">৳{{ number_format($item->original_price * $item->quantity) }}</span>
                                <span class="badge ms-1" style="background:rgba(232,0,13,.2);color:#E8000D;font-size:.65rem">🔥 SALE</span>
                            </div>
                            <div class="text-muted small">৳{{ number_format($item->sale_price) }} each</div>
                        @else
                            <div class="price-tag item-line-total">৳{{ number_format($item->sale_price * $item->quantity) }}</div>
                            @if(($item->sale_price ?? $item->product->effective_price) != $item->product->price)
                                <div class="text-muted small">৳{{ number_format($item->sale_price ?? $item->product->effective_price) }} each</div>
                            @endif
                        @endif
                    </div>
                    {{-- Qty + Remove --}}
                    <div class="d-flex flex-column align-items-end gap-2">
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-2 qty-btn" data-delta="-1"><i class="bi bi-dash"></i></button>
                            <span class="px-2 fw-bold qty-display" style="min-width:24px;text-align:center">{{ $item->quantity }}</span>
                            <button type="button" class="btn btn-outline-secondary btn-sm px-2 qty-btn" data-delta="1"
                                {{ $item->product->stock <= $item->quantity ? 'disabled' : '' }}><i class="bi bi-plus"></i></button>
                        </div>
                        <button type="button" class="btn btn-sm remove-item-btn" style="color:#666;font-size:.8rem;">
                            <i class="bi bi-trash me-1"></i>Remove
                        </button>
                    </div>
                </div>
                @endforeach
                {{-- Clear Cart --}}
                <div class="p-3 text-end border-top border-secondary">
                    <button type="button" id="clearCartBtn" class="btn btn-outline-secondary btn-sm"><i class="bi bi-trash me-1"></i>Clear Cart</button>
                </div>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="col-lg-4">
            <div class="card-dark p-4 sticky-top" style="top:80px">
                <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px">Order Summary</h5>
                <hr class="border-secondary">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal (<span id="itemCount">{{ $items->sum('quantity') }}</span> items)</span>
                    <span>৳<span id="subtotalDisplay">{{ number_format($subtotal) }}</span></span>
                </div>

                {{-- Coupon box --}}
                <div class="mb-3">
                    <div id="couponAppliedRow" class="d-flex justify-content-between align-items-center p-2 rounded mb-2" style="background:rgba(25,135,84,.1);display:{{ $coupon_code ? 'flex' : 'none' }}">
                        <span class="small text-success"><i class="bi bi-ticket-perforated-fill me-1"></i>Code: <strong id="appliedCouponCode">{{ $coupon_code }}</strong></span>
                        <button type="button" id="removeCouponBtn" class="btn btn-sm btn-link text-danger p-0" style="font-size:.8rem">Remove</button>
                    </div>
                    <div id="couponInputRow" class="input-group input-group-sm" style="display:{{ $coupon_code ? 'none' : 'flex' }}">
                        <input type="text" id="couponInput" class="form-control text-uppercase" placeholder="Promo code" style="letter-spacing:1px">
                        <button type="button" id="applyCouponBtn" class="btn btn-outline-primary">Apply</button>
                    </div>
                    <div id="couponMsg" class="small mt-1"></div>
                </div>

                <div class="d-flex justify-content-between mb-2" id="discountRow" style="display:{{ $discount > 0 ? 'flex' : 'none' }}">
                    <span class="text-muted">Discount</span>
                    <span class="text-success">-৳<span id="discountDisplay">{{ number_format($discount) }}</span></span>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Delivery Charge</span>
                    <span class="text-warning small">Calculated at checkout</span>
                </div>
                <div class="p-2 rounded mb-3" style="background:rgba(255,193,7,.08);font-size:.82rem;color:#ffc107">
                    <i class="bi bi-truck me-1"></i>Inside Dhaka: <strong>৳60</strong> &nbsp;|&nbsp; Outside Dhaka: <strong>৳120</strong>
                </div>
                <hr class="border-secondary">
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold fs-5">Total</span>
                    <span class="price-tag fs-4">৳<span id="totalDisplay">{{ number_format($total) }}</span></span>
                </div>
                @auth
                <a href="{{ route('orders.checkout') }}" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-bag-check me-2"></i>Proceed to Checkout
                </a>
                @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-lock me-2"></i>Login to Checkout
                </a>
                @endauth
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                    <i class="bi bi-arrow-left me-1"></i>Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const cartRoutes = {
    update: id => `{{ url('/cart/update') }}/${id}`,
    remove: id => `{{ url('/cart/remove') }}/${id}`,
    clear:  '{{ route("cart.clear") }}',
    couponApply:  '{{ route("coupon.apply") }}',
    couponRemove: '{{ route("coupon.remove") }}',
};

function fmt(n) { return Number(n).toLocaleString('en-BD', { maximumFractionDigits: 0 }); }

function applySummary(data) {
    if (typeof data.subtotal !== 'undefined') document.getElementById('subtotalDisplay').textContent = fmt(data.subtotal);
    if (typeof data.total !== 'undefined') document.getElementById('totalDisplay').textContent = fmt(data.total);
    if (typeof data.cart_count !== 'undefined') {
        document.getElementById('itemCount').textContent = data.cart_count;
        updateCartBadge(data.cart_count);
    }
    const discountRow = document.getElementById('discountRow');
    if (typeof data.discount !== 'undefined') {
        if (data.discount > 0) {
            discountRow.style.display = 'flex';
            document.getElementById('discountDisplay').textContent = fmt(data.discount);
        } else {
            discountRow.style.display = 'none';
        }
    }
}

// ── Quantity +/- ──────────────────────────────────────────────
document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', async function () {
        const row = this.closest('.cart-row');
        const id = row.dataset.itemId;
        const display = row.querySelector('.qty-display');
        const newQty = Math.max(1, parseInt(display.textContent) + parseInt(this.dataset.delta));

        this.disabled = true;
        const { ok, data } = await szfFetch(cartRoutes.update(id), {
            method: 'POST',
            body: new URLSearchParams({ quantity: newQty }),
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        });
        this.disabled = false;

        if (ok && data.success !== false) {
            display.textContent = data.item_quantity;
            row.querySelector('.item-line-total').textContent = '৳' + fmt(data.item_subtotal);
            applySummary(data);
        } else {
            szfToast(data.message || 'Could not update quantity.', 'error');
        }
    });
});

// ── Remove item ──────────────────────────────────────────────
document.querySelectorAll('.remove-item-btn').forEach(btn => {
    btn.addEventListener('click', async function () {
        const row = this.closest('.cart-row');
        const id = row.dataset.itemId;
        const { ok, data } = await szfFetch(cartRoutes.remove(id), { method: 'POST' });

        if (ok && data.success !== false) {
            row.remove();
            applySummary(data);
            szfToast(data.message || 'Item removed.', 'success');
            if (data.is_empty) {
                document.getElementById('cartContent').style.display = 'none';
                document.getElementById('cartEmptyState').style.display = 'block';
            }
        } else {
            szfToast(data.message || 'Could not remove item.', 'error');
        }
    });
});

// ── Clear cart ──────────────────────────────────────────────
document.getElementById('clearCartBtn')?.addEventListener('click', async function () {
    if (!confirm('Clear entire cart?')) return;
    const { ok, data } = await szfFetch(cartRoutes.clear, { method: 'POST' });
    if (ok) {
        document.getElementById('cartContent').style.display = 'none';
        document.getElementById('cartEmptyState').style.display = 'block';
        updateCartBadge(0);
        szfToast('Cart cleared.', 'success');
    }
});

// ── Coupon apply/remove ──────────────────────────────────────
document.getElementById('applyCouponBtn')?.addEventListener('click', async function () {
    const input = document.getElementById('couponInput');
    const code = input.value.trim();
    const msgEl = document.getElementById('couponMsg');
    if (!code) { msgEl.innerHTML = '<span class="text-danger">Enter a promo code.</span>'; return; }

    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    const { ok, data } = await szfFetch(cartRoutes.couponApply, {
        method: 'POST',
        body: new URLSearchParams({ code }),
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    });

    this.disabled = false;
    this.textContent = 'Apply';

    if (ok && data.success) {
        document.getElementById('couponInputRow').style.display = 'none';
        document.getElementById('couponAppliedRow').style.display = 'flex';
        document.getElementById('appliedCouponCode').textContent = data.code;
        msgEl.innerHTML = '';
        applySummary({ subtotal: data.subtotal, discount: data.discount, total: data.new_total });
        szfToast(data.message, 'success');
    } else {
        msgEl.innerHTML = `<span class="text-danger">${data.message || 'Invalid promo code.'}</span>`;
    }
});

document.getElementById('removeCouponBtn')?.addEventListener('click', async function () {
    const { ok, data } = await szfFetch(cartRoutes.couponRemove, { method: 'POST' });
    if (ok) {
        document.getElementById('couponInputRow').style.display = 'flex';
        document.getElementById('couponAppliedRow').style.display = 'none';
        document.getElementById('couponInput').value = '';
        document.getElementById('couponMsg').innerHTML = '';
        applySummary({ subtotal: data.subtotal, discount: 0, total: data.subtotal });
        szfToast('Promo code removed.', 'success');
    }
});
</script>
@endpush
