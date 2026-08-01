<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\PromoCode;
use App\Services\RewardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RewardController extends Controller
{
    private function cartSubtotalAfterCoupon(Request $request): float
    {
        $subtotal = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get()
            ->sum(fn($i) => $i->product->effective_price * $i->quantity);

        $discount = 0;
        $couponCode = $request->session()->get('coupon_code');
        if ($couponCode) {
            $promo = PromoCode::whereRaw('UPPER(code) = ?', [strtoupper($couponCode)])->first();
            if ($promo && $promo->validateFor($subtotal)['valid']) {
                $discount = $promo->calculateDiscount($subtotal);
            }
        }

        return max(0, $subtotal - $discount);
    }

    public function apply(Request $request, RewardService $rewards)
    {
        $request->validate(['points' => 'required|integer|min:' . RewardService::REDEEM_BLOCK_POINTS]);

        $user = Auth::user();
        if ($user->reward_points_balance < RewardService::REDEEM_BLOCK_POINTS) {
            return response()->json(['success' => false, 'message' => 'You need at least ' . number_format(RewardService::REDEEM_BLOCK_POINTS) . ' points to redeem.'], 422);
        }

        $amountAfterCoupon = $this->cartSubtotalAfterCoupon($request);
        $result = $rewards->calculateRedemption($user, (int) $request->points, $amountAfterCoupon);

        if ($result['points'] <= 0) {
            return response()->json(['success' => false, 'message' => 'Enter an amount in multiples of ' . number_format(RewardService::REDEEM_BLOCK_POINTS) . ' points.'], 422);
        }

        $request->session()->put('redeem_points', $result['points']);

        return response()->json([
            'success'  => true,
            'message'  => 'Reward discount applied!',
            'points'   => $result['points'],
            'discount' => $result['discount'],
        ]);
    }

    public function remove(Request $request)
    {
        $request->session()->forget('redeem_points');
        return response()->json(['success' => true, 'message' => 'Reward points removed.']);
    }
}
