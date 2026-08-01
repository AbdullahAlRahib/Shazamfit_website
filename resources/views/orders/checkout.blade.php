@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="container py-4" style="max-width:1100px">
    <h2 class="section-title mb-4">Checkout</h2>

    <div class="row g-4">
        {{-- Left: Shipping + Payment --}}
        <div class="col-lg-7">
            <form method="POST" action="{{ route('orders.place') }}" id="checkoutForm">
                @csrf
                <input type="hidden" name="is_gift" id="isGiftInput" value="0">

                {{-- Saved Addresses --}}
                @if($addresses->count())
                <div class="card-dark p-4 mb-4">
                    <h5 style="font-family:'Bebas Neue';font-size:1.3rem;letter-spacing:1px" class="mb-3">
                        <i class="bi bi-geo-alt me-2" style="color:var(--primary)"></i>Choose Address
                    </h5>
                    <div class="row g-2 mb-3">
                        @foreach($addresses as $addr)
                        <div class="col-12">
                            <label class="d-block" style="cursor:pointer">
                                <input type="radio" name="address_id" value="{{ $addr->id }}" class="d-none address-radio"
                                    {{ ($addr->is_default || $loop->first) ? 'checked' : '' }}
                                    data-address="{{ $addr->address_details }}"
                                    data-district="{{ $addr->district }}"
                                    data-type="{{ $addr->type }}">
                                <div class="address-option p-3 rounded border {{ ($addr->is_default || $loop->first) ? 'border-danger' : 'border-secondary' }}"
                                     style="background:var(--surface2);transition:all .2s">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="badge me-2" style="background:{{ $addr->type === 'home' ? '#1a4a1a' : ($addr->type === 'office' ? '#1a2a4a' : '#2a1a3a') }};color:{{ $addr->type === 'home' ? '#7bc47b' : ($addr->type === 'office' ? '#7bb3e8' : '#c47be8') }}">
                                                <i class="bi bi-{{ $addr->type === 'home' ? 'house' : ($addr->type === 'office' ? 'building' : 'gift') }} me-1"></i>{{ ucfirst($addr->type) }}
                                            </span>
                                            @if($addr->label)<span class="text-muted small">{{ $addr->label }}</span>@endif

                                            {{-- Gift badge --}}
                                            @if($addr->type === 'gift')
                                            <span class="badge ms-1" style="background:rgba(138,43,226,.2);color:#c47be8;font-size:.7rem">
                                                <i class="bi bi-credit-card me-1"></i>Online Payment Only
                                            </span>
                                            @endif
                                        </div>
                                        @if($addr->is_default)
                                        <span class="badge" style="background:rgba(232,0,13,.2);color:var(--primary);font-size:.7rem">Default</span>
                                        @endif
                                    </div>
                                    <div class="mt-1 small">{{ $addr->address_details }}</div>
                                    <div class="text-muted small mt-1"><i class="bi bi-geo me-1"></i>{{ $addr->district }}</div>
                                </div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    <a href="{{ route('account.addresses') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-plus me-1"></i>Add New Address
                    </a>
                </div>
                @endif

                {{-- Shipping Info --}}
                <div class="card-dark p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 style="font-family:'Bebas Neue';font-size:1.3rem;letter-spacing:1px" class="mb-0">
                            <i class="bi bi-truck me-2" style="color:var(--primary)"></i>Delivery Information
                        </h5>
                        {{-- Gift Address Toggle --}}
                        <div class="d-flex align-items-center gap-2">
                            <span class="small text-muted">Gift Address?</span>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="giftToggle" role="switch"
                                       style="cursor:pointer;width:2.5rem;height:1.3rem">
                            </div>
                            <span id="giftBadge" class="badge d-none" style="background:rgba(138,43,226,.2);color:#c47be8">
                                <i class="bi bi-gift me-1"></i>Gift
                            </span>
                        </div>
                    </div>

                    {{-- Gift notice banner --}}
                    <div id="giftNotice" class="alert mb-3 d-none" style="background:rgba(138,43,226,.12);border:1px solid rgba(138,43,226,.3);color:#c47be8;border-radius:8px;font-size:.88rem">
                        <i class="bi bi-gift-fill me-2"></i>
                        <strong>Gift Address:</strong> Cash on Delivery is not available for gift addresses. Please use bKash, Rocket, or Credit Card.
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="shipping_name" class="form-control @error('shipping_name') is-invalid @enderror"
                                value="{{ old('shipping_name', Auth::user()->name) }}" required>
                            @error('shipping_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="shipping_phone" class="form-control @error('shipping_phone') is-invalid @enderror"
                                value="{{ old('shipping_phone', Auth::user()->phone) }}" required placeholder="01XXXXXXXXX">
                            @error('shipping_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Delivery Address *</label>
                            <textarea name="shipping_address" id="addressField" class="form-control @error('shipping_address') is-invalid @enderror"
                                rows="3" required placeholder="House/Flat no, Road, Area">{{ old('shipping_address') }}</textarea>
                            @error('shipping_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">District *</label>
                            <select name="shipping_district" id="districtField" class="form-select @error('shipping_district') is-invalid @enderror" required onchange="updateDelivery()">
                                <option value="">— Select District —</option>
                                @foreach($districts as $dist)
                                <option value="{{ $dist }}" {{ old('shipping_district') === $dist ? 'selected' : '' }}>{{ $dist }}</option>
                                @endforeach
                            </select>
                            @error('shipping_district')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Payment Method --}}
                <div class="card-dark p-4 mb-4">
                    <h5 style="font-family:'Bebas Neue';font-size:1.3rem;letter-spacing:1px" class="mb-1">
                        <i class="bi bi-credit-card me-2" style="color:var(--primary)"></i>Payment Method
                    </h5>
                    <p class="text-muted small mb-3">bKash, Rocket &amp; Credit Card are processed securely via SSLCommerz.</p>

                    <div class="row g-2" id="paymentOptions">
                        {{-- COD --}}
                        <div class="col-6 col-md-3" id="codOption">
                            <label class="d-block" style="cursor:pointer">
                                <input type="radio" name="payment_method" value="cod" class="d-none" id="pm_cod" checked>
                                <div class="payment-opt p-3 text-center rounded border border-danger" id="opt_cod" onclick="selectPayment('cod')" style="background:var(--surface2)">
                                    <i class="bi bi-cash-coin fs-3 text-success d-block mb-1"></i>
                                    <div class="small fw-bold">Cash on Delivery</div>
                                </div>
                            </label>
                        </div>

                        {{-- bKash --}}
                        <div class="col-6 col-md-3">
                            <label class="d-block" style="cursor:pointer">
                                <input type="radio" name="payment_method" value="bkash" class="d-none" id="pm_bkash">
                                <div class="payment-opt p-3 text-center rounded border border-secondary" id="opt_bkash" onclick="selectPayment('bkash')" style="background:var(--surface2)">
                                    <div style="font-size:1.4rem;font-weight:900;color:#E2136E;line-height:1" class="mb-1">bKash</div>
                                    <div class="small fw-bold">bKash</div>
                                    <div class="text-muted" style="font-size:.65rem">via SSLCommerz</div>
                                </div>
                            </label>
                        </div>

                        {{-- Rocket --}}
                        <div class="col-6 col-md-3">
                            <label class="d-block" style="cursor:pointer">
                                <input type="radio" name="payment_method" value="rocket" class="d-none" id="pm_rocket">
                                <div class="payment-opt p-3 text-center rounded border border-secondary" id="opt_rocket" onclick="selectPayment('rocket')" style="background:var(--surface2)">
                                    <i class="bi bi-rocket-takeoff fs-3 d-block mb-1" style="color:#8b3fc8"></i>
                                    <div class="small fw-bold">Rocket</div>
                                    <div class="text-muted" style="font-size:.65rem">via SSLCommerz</div>
                                </div>
                            </label>
                        </div>

                        {{-- Credit Card --}}
                        <div class="col-6 col-md-3">
                            <label class="d-block" style="cursor:pointer">
                                <input type="radio" name="payment_method" value="credit_card" class="d-none" id="pm_credit_card">
                                <div class="payment-opt p-3 text-center rounded border border-secondary" id="opt_credit_card" onclick="selectPayment('credit_card')" style="background:var(--surface2)">
                                    <i class="bi bi-credit-card-2-front fs-3 text-info d-block mb-1"></i>
                                    <div class="small fw-bold">Credit Card</div>
                                    <div class="text-muted" style="font-size:.65rem">via SSLCommerz</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- SSL badge --}}
                    <div class="mt-3 p-2 rounded d-flex align-items-center gap-2" style="background:rgba(0,100,0,.1);border:1px solid rgba(0,150,0,.2)">
                        <i class="bi bi-shield-lock-fill text-success"></i>
                        <span class="small text-muted">Online payments are secured by <strong class="text-success">SSLCommerz</strong> — Bangladesh's #1 payment gateway</span>
                    </div>
                </div>

                {{-- Notes --}}
                <div class="card-dark p-4 mb-4">
                    <label class="form-label">Order Notes <span class="text-muted">(optional)</span></label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Any special instructions?">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100" id="placeOrderBtn">
                    <i class="bi bi-check-circle me-2"></i><span id="btnText">Place Order</span> — ৳<span id="totalDisplay">{{ number_format($subtotal - $discount - $rewardDiscount) }}</span>
                </button>
                <p class="text-center text-muted small mt-2" id="paymentHint">You will be redirected to the payment gateway after clicking.</p>
            </form>
        </div>

        {{-- Right: Order Summary --}}
        <div class="col-lg-5">
            <div class="card-dark p-4 sticky-top" style="top:80px">
                <h5 style="font-family:'Bebas Neue';font-size:1.4rem;letter-spacing:1px">Order Summary</h5>
                <hr class="border-secondary">
                @foreach($cartItems as $item)
                <div class="d-flex gap-3 align-items-center mb-3">
                    <div style="width:50px;height:50px;background:var(--surface2);border-radius:4px;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center">
                        @if($item->product->image && file_exists(public_path($item->product->image)))
                            <img src="{{ asset($item->product->image) }}" style="width:100%;height:100%;object-fit:cover">
                        @else
                            <i class="bi bi-box text-muted"></i>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <div class="small fw-bold">{{ Str::limit($item->product->name, 30) }}</div>
                        <div class="text-muted small">Qty: {{ $item->quantity }}</div>
                    </div>
                    @if($item->has_discount ?? false)
                        <div class="small fw-bold" style="color:#E8000D">৳{{ number_format($item->sale_price * $item->quantity) }}</div>
                        <div style="font-size:.7rem;color:#666;text-decoration:line-through">৳{{ number_format($item->original_price * $item->quantity) }}</div>
                    @else
                        <div class="small fw-bold">৳{{ number_format(($item->sale_price ?? $item->product->effective_price) * $item->quantity) }}</div>
                    @endif
                </div>
                @endforeach
                <hr class="border-secondary">

                {{-- Coupon box --}}
                <div class="mb-3">
                    <div id="couponAppliedRow" class="d-flex justify-content-between align-items-center p-2 rounded mb-2" style="background:rgba(25,135,84,.1);display:{{ $couponCode ? 'flex' : 'none' }}">
                        <span class="small text-success"><i class="bi bi-ticket-perforated-fill me-1"></i>Code: <strong id="appliedCouponCode">{{ $couponCode }}</strong></span>
                        <button type="button" id="removeCouponBtn" class="btn btn-sm btn-link text-danger p-0" style="font-size:.8rem">Remove</button>
                    </div>
                    <div id="couponInputRow" class="input-group input-group-sm" style="display:{{ $couponCode ? 'none' : 'flex' }}">
                        <input type="text" id="couponInput" class="form-control text-uppercase" placeholder="Promo code" style="letter-spacing:1px">
                        <button type="button" id="applyCouponBtn" class="btn btn-outline-primary">Apply</button>
                    </div>
                    <div id="couponMsg" class="small mt-1"></div>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span>৳{{ number_format($subtotal) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2" id="discountRow" style="display:{{ $discount > 0 ? 'flex' : 'none' }}">
                    <span class="text-muted">Discount</span>
                    <span class="text-success">-৳<span id="discountDisplay">{{ number_format($discount) }}</span></span>
                </div>

                {{-- Reward points redemption --}}
                @php $balance = Auth::user()->reward_points_balance; @endphp
                <div class="p-3 rounded mb-3" style="background:rgba(196,123,232,.06);border:1px solid rgba(196,123,232,.2)">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-bold" style="color:#c47be8"><i class="bi bi-gem me-1"></i>Reward Points</span>
                        <span class="small text-muted">Balance: <strong id="rewardBalanceDisplay">{{ number_format($balance) }}</strong> pts</span>
                    </div>
                    @if($balance >= 1000)
                    <div id="rewardAppliedRow" class="d-flex justify-content-between align-items-center p-2 rounded mb-1" style="background:rgba(196,123,232,.1);display:{{ $redeemPoints > 0 ? 'flex' : 'none' }}">
                        <span class="small" style="color:#c47be8">Redeeming <strong id="appliedRewardPoints">{{ number_format($redeemPoints) }}</strong> pts</span>
                        <button type="button" id="removeRewardBtn" class="btn btn-sm btn-link text-danger p-0" style="font-size:.8rem">Remove</button>
                    </div>
                    <div id="rewardInputRow" class="input-group input-group-sm" style="display:{{ $redeemPoints > 0 ? 'none' : 'flex' }}">
                        <input type="number" id="rewardInput" class="form-control" placeholder="e.g. 1000" step="1000" min="1000" max="{{ $balance }}">
                        <button type="button" id="applyRewardBtn" class="btn btn-outline-primary">Redeem</button>
                    </div>
                    <div class="text-muted" style="font-size:.72rem" id="rewardHint">Every 1000 points = ৳10 discount. Enter in multiples of 1000.</div>
                    @else
                    <div class="text-muted" style="font-size:.75rem">You need at least 1000 points to redeem (you have {{ number_format($balance) }}).</div>
                    @endif
                </div>
                <div class="d-flex justify-content-between mb-2" id="rewardDiscountRow" style="display:{{ $rewardDiscount > 0 ? 'flex' : 'none' }}">
                    <span class="text-muted">Reward Discount</span>
                    <span style="color:#c47be8">-৳<span id="rewardDiscountDisplay">{{ number_format($rewardDiscount) }}</span></span>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Delivery Charge</span>
                    <span id="deliveryDisplay" class="fw-bold text-warning">Select district</span>
                </div>
                <div id="deliveryNote" class="p-2 rounded mb-3" style="background:rgba(255,193,7,.08);color:#ffc107;font-size:.82rem;display:none">
                    <i class="bi bi-info-circle me-1"></i><span id="deliveryNoteText"></span>
                </div>
                <hr class="border-secondary">
                <div class="d-flex justify-content-between">
                    <span class="fw-bold fs-5">Total</span>
                    <span class="price-tag fs-4">৳<span id="grandTotal">{{ number_format($subtotal - $discount - $rewardDiscount) }}</span></span>
                </div>
                <div class="mt-3 p-2 rounded text-center small" style="background:rgba(25,135,84,.1);color:#75b798">
                    <i class="bi bi-shield-check me-1"></i>100% Authentic USA Products
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const subtotal = {{ $subtotal }};
let discount = {{ $discount }};
let rewardDiscount = {{ $rewardDiscount }};
let isGift = false;

// ── Gift toggle ──────────────────────────────────────────────
const giftToggle  = document.getElementById('giftToggle');
const giftNotice  = document.getElementById('giftNotice');
const giftBadge   = document.getElementById('giftBadge');
const codOption   = document.getElementById('codOption');
const isGiftInput = document.getElementById('isGiftInput');

giftToggle.addEventListener('change', function () {
    isGift = this.checked;
    isGiftInput.value = isGift ? '1' : '0';

    if (isGift) {
        giftNotice.classList.remove('d-none');
        giftBadge.classList.remove('d-none');
        // Hide COD & if selected, switch to bKash
        codOption.style.display = 'none';
        if (document.getElementById('pm_cod').checked) {
            selectPayment('bkash');
        }
    } else {
        giftNotice.classList.add('d-none');
        giftBadge.classList.add('d-none');
        codOption.style.display = '';
    }
});

// ── Payment selection ────────────────────────────────────────
const paymentHint = document.getElementById('paymentHint');
const btnText     = document.getElementById('btnText');

function selectPayment(method) {
    ['cod','bkash','rocket','credit_card'].forEach(m => {
        const el = document.getElementById('opt_'+m);
        el.classList.remove('border-danger');
        el.classList.add('border-secondary');
    });
    document.getElementById('pm_'+method).checked = true;
    const opt = document.getElementById('opt_'+method);
    opt.classList.remove('border-secondary');
    opt.classList.add('border-danger');

    // Update button label
    if (method === 'cod') {
        btnText.textContent = 'Place Order';
        paymentHint.textContent = 'Your order will be confirmed immediately.';
    } else {
        const labels = {bkash:'Pay with bKash', rocket:'Pay with Rocket', credit_card:'Pay with Card'};
        btnText.textContent = labels[method] || 'Pay Now';
        paymentHint.textContent = 'You will be securely redirected to SSLCommerz to complete payment.';
    }
}

// ── Delivery charge ──────────────────────────────────────────
function updateDelivery() {
    const district = document.getElementById('districtField').value;
    if (!district) {
        document.getElementById('deliveryDisplay').textContent = 'Select district';
        document.getElementById('deliveryDisplay').className = 'fw-bold text-warning';
        document.getElementById('deliveryNote').style.display = 'none';
        document.getElementById('grandTotal').textContent = formatNum(subtotal - discount - rewardDiscount);
        document.getElementById('totalDisplay').textContent = formatNum(subtotal - discount - rewardDiscount);
        return;
    }
    const isInsideDhaka   = district.toLowerCase() === 'dhaka';
    const deliveryCharge  = isInsideDhaka ? 60 : 120;
    const total           = (subtotal - discount - rewardDiscount) + deliveryCharge;

    document.getElementById('deliveryDisplay').textContent = '৳' + deliveryCharge;
    document.getElementById('deliveryDisplay').className = 'fw-bold text-success';
    document.getElementById('grandTotal').textContent = formatNum(total);
    document.getElementById('totalDisplay').textContent = formatNum(total);
    document.getElementById('deliveryNote').style.display = 'block';
    document.getElementById('deliveryNoteText').textContent = isInsideDhaka
        ? 'Inside Dhaka delivery: ৳60'
        : 'Outside Dhaka delivery: ৳120';
}

// ── Coupon apply/remove ──────────────────────────────────────
document.getElementById('applyCouponBtn')?.addEventListener('click', async function () {
    const input = document.getElementById('couponInput');
    const code = input.value.trim();
    const msgEl = document.getElementById('couponMsg');
    if (!code) { msgEl.innerHTML = '<span class="text-danger">Enter a promo code.</span>'; return; }

    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    const { ok, data } = await szfFetch('{{ route("coupon.apply") }}', {
        method: 'POST',
        body: new URLSearchParams({ code }),
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    });

    this.disabled = false;
    this.textContent = 'Apply';

    if (ok && data.success) {
        discount = data.discount;
        document.getElementById('couponInputRow').style.display = 'none';
        document.getElementById('couponAppliedRow').style.display = 'flex';
        document.getElementById('appliedCouponCode').textContent = data.code;
        document.getElementById('discountRow').style.display = 'flex';
        document.getElementById('discountDisplay').textContent = formatNum(discount);
        msgEl.innerHTML = '';
        updateDelivery();
        szfToast(data.message, 'success');
    } else {
        msgEl.innerHTML = `<span class="text-danger">${data.message || 'Invalid promo code.'}</span>`;
    }
});

document.getElementById('removeCouponBtn')?.addEventListener('click', async function () {
    const { ok } = await szfFetch('{{ route("coupon.remove") }}', { method: 'POST' });
    if (ok) {
        discount = 0;
        document.getElementById('couponInputRow').style.display = 'flex';
        document.getElementById('couponAppliedRow').style.display = 'none';
        document.getElementById('couponInput').value = '';
        document.getElementById('couponMsg').innerHTML = '';
        document.getElementById('discountRow').style.display = 'none';
        updateDelivery();
        szfToast('Promo code removed.', 'success');
    }
});

// ── Reward points redeem/remove ───────────────────────────────
document.getElementById('applyRewardBtn')?.addEventListener('click', async function () {
    const input = document.getElementById('rewardInput');
    const points = parseInt(input.value);
    const hint = document.getElementById('rewardHint');
    if (!points || points < 1000) { hint.innerHTML = '<span class="text-danger">Enter at least 1000 points.</span>'; return; }

    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    const { ok, data } = await szfFetch('{{ route("rewards.apply") }}', {
        method: 'POST',
        body: new URLSearchParams({ points }),
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    });

    this.disabled = false;
    this.textContent = 'Redeem';

    if (ok && data.success) {
        rewardDiscount = data.discount;
        document.getElementById('rewardInputRow').style.display = 'none';
        document.getElementById('rewardAppliedRow').style.display = 'flex';
        document.getElementById('appliedRewardPoints').textContent = data.points.toLocaleString();
        document.getElementById('rewardDiscountRow').style.display = 'flex';
        document.getElementById('rewardDiscountDisplay').textContent = formatNum(rewardDiscount);
        hint.innerHTML = '';
        updateDelivery();
        szfToast(data.message, 'success');
    } else {
        hint.innerHTML = `<span class="text-danger">${data.message || 'Could not redeem points.'}</span>`;
    }
});

document.getElementById('removeRewardBtn')?.addEventListener('click', async function () {
    const { ok } = await szfFetch('{{ route("rewards.remove") }}', { method: 'POST' });
    if (ok) {
        rewardDiscount = 0;
        document.getElementById('rewardInputRow').style.display = 'flex';
        document.getElementById('rewardAppliedRow').style.display = 'none';
        document.getElementById('rewardInput').value = '';
        document.getElementById('rewardDiscountRow').style.display = 'none';
        updateDelivery();
        szfToast('Reward points removed.', 'success');
    }
});

function formatNum(n) {
    return n.toLocaleString('en-BD');
}

// ── Address radio selection ──────────────────────────────────
document.querySelectorAll('.address-radio').forEach(radio => {
    radio.addEventListener('change', function () {
        document.querySelectorAll('.address-option').forEach(opt => {
            opt.classList.remove('border-danger');
            opt.classList.add('border-secondary');
        });
        this.nextElementSibling.classList.remove('border-secondary');
        this.nextElementSibling.classList.add('border-danger');

        document.getElementById('addressField').value = this.dataset.address;
        const distSelect = document.getElementById('districtField');
        distSelect.value = this.dataset.district;
        updateDelivery();

        // If gift address type selected, activate gift mode automatically
        const addrType = this.dataset.type;
        if (addrType === 'gift') {
            giftToggle.checked = true;
            giftToggle.dispatchEvent(new Event('change'));
        } else {
            giftToggle.checked = false;
            giftToggle.dispatchEvent(new Event('change'));
        }
    });

    if (radio.checked) {
        document.getElementById('addressField').value = radio.dataset.address;
        const distSelect = document.getElementById('districtField');
        distSelect.value = radio.dataset.district;
        updateDelivery();

        if (radio.dataset.type === 'gift') {
            giftToggle.checked = true;
            giftToggle.dispatchEvent(new Event('change'));
        }
    }
});

if (document.getElementById('districtField').value) updateDelivery();
else { document.getElementById('totalDisplay').textContent = formatNum(subtotal - discount - rewardDiscount); document.getElementById('grandTotal').textContent = formatNum(subtotal - discount - rewardDiscount); }

// ── Prevent double-submit ────────────────────────────────────
document.getElementById('checkoutForm').addEventListener('submit', function () {
    const btn = document.getElementById('placeOrderBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
});
</script>
@endpush
