<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminPromoCodeController extends Controller
{
    public function index()
    {
        $promoCodes = PromoCode::latest()->paginate(15);
        return view('admin.promo-codes.index', compact('promoCodes'));
    }

    public function create()
    {
        return view('admin.promo-codes.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['code']       = Str::upper($data['code']);
        $data['used_count'] = 0;
        $data['is_active']  = $request->boolean('is_active');

        PromoCode::create($data);

        return redirect()->route('admin.promo-codes.index')->with('success', 'Promo code created successfully!');
    }

    public function edit(PromoCode $promoCode)
    {
        return view('admin.promo-codes.edit', compact('promoCode'));
    }

    public function update(Request $request, PromoCode $promoCode)
    {
        $data = $this->validateData($request, $promoCode->id);
        $data['code']      = Str::upper($data['code']);
        $data['is_active'] = $request->boolean('is_active');

        $promoCode->update($data);

        return redirect()->route('admin.promo-codes.index')->with('success', 'Promo code updated successfully!');
    }

    public function destroy(PromoCode $promoCode)
    {
        $promoCode->delete();
        return back()->with('success', 'Promo code deleted.');
    }

    // AJAX: quick active/inactive toggle from the index table
    public function toggleStatus(PromoCode $promoCode)
    {
        $promoCode->update(['is_active' => !$promoCode->is_active]);

        return response()->json([
            'success'   => true,
            'is_active' => $promoCode->is_active,
            'message'   => $promoCode->is_active ? 'Promo code activated.' : 'Promo code deactivated.',
        ]);
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'code'           => 'required|string|max:50|unique:promo_codes,code' . ($ignoreId ? ",$ignoreId" : ''),
            'discount_type'  => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'min_order'      => 'nullable|integer|min:0',
            'max_uses'       => 'nullable|integer|min:1',
            'expires_at'     => 'nullable|date|after_or_equal:today',
        ]);

        if ($data['discount_type'] === 'percentage' && $data['discount_value'] > 100) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'discount_value' => 'Percentage discount cannot exceed 100.',
            ]);
        }

        $data['min_order'] = $data['min_order'] ?? 0;

        return $data;
    }
}
