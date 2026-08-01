<?php

namespace App\Http\Controllers;

use App\Models\RewardPointTransaction;
use App\Services\RewardService;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function index()
    {
        return view('account.overview');
    }

    public function rewards()
    {
        $user = Auth::user();
        $transactions = RewardPointTransaction::where('user_id', $user->id)->latest()->paginate(20);

        return view('account.rewards', [
            'balance'          => $user->reward_points_balance,
            'transactions'     => $transactions,
            'pointsPerOrder'   => RewardService::POINTS_PER_ORDER,
            'pointsPerReview'  => RewardService::POINTS_PER_REVIEW,
            'monthlyThreshold' => RewardService::MONTHLY_ORDER_THRESHOLD,
            'monthlyBonus'     => RewardService::MONTHLY_ORDER_BONUS,
            'redeemBlock'      => RewardService::REDEEM_BLOCK_POINTS,
            'redeemValue'      => RewardService::REDEEM_BLOCK_VALUE,
        ]);
    }
}
