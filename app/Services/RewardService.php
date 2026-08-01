<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Review;
use App\Models\RewardPointTransaction;
use App\Models\User;
use Illuminate\Support\Carbon;

/**
 * Reward point rules (documented here since they live in one place):
 *  - +50 points automatically when an order is marked "delivered"
 *  - +500 bonus points the month a customer racks up 5 delivered orders (awarded once per calendar month)
 *  - +100 points when a customer submits a product review
 *  - Every 1000 points = ৳10 discount. Redeemable only in whole 1000-point blocks,
 *    and only once the balance is at least 1000.
 */
class RewardService
{
    public const POINTS_PER_ORDER = 50;
    public const POINTS_PER_REVIEW = 100;
    public const MONTHLY_ORDER_THRESHOLD = 5;
    public const MONTHLY_ORDER_BONUS = 500;
    public const REDEEM_BLOCK_POINTS = 1000;
    public const REDEEM_BLOCK_VALUE = 10; // taka per 1000 points

    public function awardForDeliveredOrder(Order $order): void
    {
        if ($order->order_points_awarded) {
            return; // already credited — avoids double awarding on repeat status saves
        }

        $user = $order->user;

        $this->credit($user, 'order', self::POINTS_PER_ORDER, "Order {$order->order_number} delivered", $order);
        $order->update(['order_points_awarded' => true]);

        $this->maybeAwardMonthlyBonus($user);
    }

    protected function maybeAwardMonthlyBonus(User $user): void
    {
        $now = Carbon::now();

        $alreadyAwarded = RewardPointTransaction::where('user_id', $user->id)
            ->where('type', 'monthly_bonus')
            ->whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->exists();

        if ($alreadyAwarded) {
            return;
        }

        $deliveredThisMonth = Order::where('user_id', $user->id)
            ->where('status', 'delivered')
            ->whereYear('updated_at', $now->year)
            ->whereMonth('updated_at', $now->month)
            ->count();

        if ($deliveredThisMonth >= self::MONTHLY_ORDER_THRESHOLD) {
            $this->credit(
                $user,
                'monthly_bonus',
                self::MONTHLY_ORDER_BONUS,
                self::MONTHLY_ORDER_THRESHOLD . ' orders delivered this month — bonus!'
            );
        }
    }

    public function awardForReview(Review $review): void
    {
        if ($review->points_awarded) {
            return;
        }

        $this->credit($review->user, 'review', self::POINTS_PER_REVIEW, 'Thanks for your review!', null, $review);
        $review->update(['points_awarded' => true]);
    }

    /**
     * Validates and applies a points redemption against an order amount.
     * Returns ['points' => int, 'discount' => float] actually applied (may be 0 if invalid).
     */
    public function calculateRedemption(User $user, int $requestedPoints, float $orderAmountAfterOtherDiscounts): array
    {
        $balance = $user->reward_points_balance;

        if ($requestedPoints < self::REDEEM_BLOCK_POINTS || $balance < self::REDEEM_BLOCK_POINTS) {
            return ['points' => 0, 'discount' => 0];
        }

        // Round down to the nearest whole block, capped by balance
        $points = min($requestedPoints, $balance);
        $points -= $points % self::REDEEM_BLOCK_POINTS;

        $discount = ($points / self::REDEEM_BLOCK_POINTS) * self::REDEEM_BLOCK_VALUE;

        // Never let the discount exceed the order amount — recompute points to match
        if ($discount > $orderAmountAfterOtherDiscounts) {
            $affordableBlocks = floor($orderAmountAfterOtherDiscounts / self::REDEEM_BLOCK_VALUE);
            $points = (int) ($affordableBlocks * self::REDEEM_BLOCK_POINTS);
            $discount = ($points / self::REDEEM_BLOCK_POINTS) * self::REDEEM_BLOCK_VALUE;
        }

        return ['points' => $points, 'discount' => round($discount, 2)];
    }

    public function redeem(User $user, int $points, float $discount, ?Order $order = null): void
    {
        if ($points <= 0) {
            return;
        }
        $this->credit($user, 'redeem', -$points, 'Redeemed for ৳' . number_format($discount) . ' discount', $order);
    }

    protected function credit(User $user, string $type, int $points, string $description, ?Order $order = null, ?Review $review = null): void
    {
        RewardPointTransaction::create([
            'user_id'     => $user->id,
            'type'        => $type,
            'points'      => $points,
            'description' => $description,
            'order_id'    => $order?->id,
            'review_id'   => $review?->id,
        ]);

        $user->increment('reward_points_balance', $points);
    }
}
