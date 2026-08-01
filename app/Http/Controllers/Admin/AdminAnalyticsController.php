<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PromoCode;
use App\Models\Review;
use App\Models\User;
use App\Models\Wishlist;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminAnalyticsController extends Controller
{
    const CHURN_DAYS = 90;

    /* =========================================================
     * 1. SALES ANALYTICS
     * ========================================================= */
    public function sales()
    {
        // ---- Promo Code Usage Report ----
        $promoStats = PromoCode::all()->map(function ($promo) {
            $baseQuery = Order::where('coupon_code', $promo->code);

            $timesUsed     = (clone $baseQuery)->where('status', '!=', 'cancelled')->count();
            $totalDiscount = (clone $baseQuery)->where('status', '!=', 'cancelled')->sum('discount_amount');

            return (object) [
                'code'           => $promo->code,
                'discount_type'  => $promo->discount_type,
                'discount_value' => $promo->discount_value,
                'times_used'     => $timesUsed,
                'total_discount' => (float) $totalDiscount,
                'max_uses'       => $promo->max_uses,
                'is_active'      => $promo->is_active,
                'is_expired'     => $promo->isExpired(),
            ];
        })->sortByDesc('times_used')->values();

        // ---- Cancellation Rate — last 6 months ----
        $months = collect(range(5, 0))->map(fn ($i) => Carbon::now()->subMonths($i)->startOfMonth());

        $cancellationTrend = $months->map(function ($monthStart) {
            $monthEnd = $monthStart->copy()->endOfMonth();

            $total = Order::whereBetween('created_at', [$monthStart, $monthEnd])->count();
            $cancelled = Order::whereBetween('created_at', [$monthStart, $monthEnd])
                ->where(function ($q) {
                    $q->where('status', 'cancelled')->orWhere('cancel_status', 'approved');
                })->count();

            return [
                'label'      => $monthStart->format('M Y'),
                'total'      => $total,
                'cancelled'  => $cancelled,
                'rate'       => $total > 0 ? round(($cancelled / $total) * 100, 1) : 0,
            ];
        });

        $overallCancellationRate = $this->cancellationRate();

        return view('admin.analytics.sales', compact('promoStats', 'cancellationTrend', 'overallCancellationRate'));
    }

    /* =========================================================
     * 2. CUSTOMER ANALYTICS
     * ========================================================= */
    public function customers()
    {
        $vipCustomers = User::where('is_admin', false)
            ->withSum(['orders as total_spent' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'total_amount')
            ->withCount(['orders as order_count' => fn ($q) => $q->where('status', '!=', 'cancelled')])
            ->withMax(['orders as last_order_at' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'created_at')
            ->having('total_spent', '>', 0)
            ->orderByDesc('total_spent')
            ->take(50)
            ->get();

        $vipTotalRevenue = $vipCustomers->sum('total_spent');

        return view('admin.analytics.customers', compact('vipCustomers', 'vipTotalRevenue'));
    }

    /* =========================================================
     * 3. DELIVERY & OPERATIONS
     * ========================================================= */
    public function delivery()
    {
        // ---- Delivery Success Rate by city/district ----
        $byDistrict = Order::selectRaw("shipping_district,
                COUNT(*) as total,
                SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered,
                SUM(CASE WHEN status = 'cancelled' OR cancel_status = 'approved' THEN 1 ELSE 0 END) as cancelled")
            ->groupBy('shipping_district')
            ->orderByDesc('total')
            ->get()
            ->map(function ($row) {
                $row->success_rate = $row->total > 0 ? round(($row->delivered / $row->total) * 100, 1) : 0;
                return $row;
            });

        // ---- Order Fulfillment Time (created_at -> delivered, using updated_at as the
        // delivered timestamp since no dedicated delivered_at column exists yet) ----
        $deliveredOrders = Order::where('status', 'delivered')->get(['created_at', 'updated_at', 'shipping_district']);

        $avgFulfillmentHours = $deliveredOrders->isNotEmpty()
            ? round($deliveredOrders->avg(fn ($o) => $o->created_at->diffInHours($o->updated_at)), 1)
            : null;

        $fulfillmentByDistrict = $deliveredOrders->groupBy('shipping_district')->map(function ($orders, $district) {
            return [
                'district'  => $district,
                'avg_hours' => round($orders->avg(fn ($o) => $o->created_at->diffInHours($o->updated_at)), 1),
                'count'     => $orders->count(),
            ];
        })->sortBy('avg_hours')->values();

        // ---- COD vs Prepaid comparison ----
        $paymentGroups = Order::selectRaw("
                CASE WHEN payment_method = 'cod' THEN 'COD' ELSE 'Prepaid' END as group_name,
                COUNT(*) as total,
                SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered,
                SUM(CASE WHEN status = 'cancelled' OR cancel_status = 'approved' THEN 1 ELSE 0 END) as cancelled,
                SUM(CASE WHEN status != 'cancelled' THEN total_amount ELSE 0 END) as revenue
            ")
            ->groupBy('group_name')
            ->get()
            ->map(function ($row) {
                $row->cancellation_rate = $row->total > 0 ? round(($row->cancelled / $row->total) * 100, 1) : 0;
                $row->delivery_rate     = $row->total > 0 ? round(($row->delivered / $row->total) * 100, 1) : 0;
                return $row;
            });

        return view('admin.analytics.delivery', compact('byDistrict', 'avgFulfillmentHours', 'fulfillmentByDistrict', 'paymentGroups'));
    }

    /* =========================================================
     * 4. CUSTOMER BEHAVIOR
     * ========================================================= */
    public function behavior()
    {
        // ---- Review Sentiment Score ----
        $totalReviews = Review::count();
        $positive = Review::where('rating', '>=', 4)->count();
        $neutral  = Review::where('rating', 3)->count();
        $negative = Review::where('rating', '<=', 2)->count();

        $sentiment = [
            'total'    => $totalReviews,
            'positive' => $totalReviews > 0 ? round($positive / $totalReviews * 100, 1) : 0,
            'neutral'  => $totalReviews > 0 ? round($neutral / $totalReviews * 100, 1) : 0,
            'negative' => $totalReviews > 0 ? round($negative / $totalReviews * 100, 1) : 0,
            'positive_count' => $positive,
            'neutral_count'  => $neutral,
            'negative_count' => $negative,
        ];

        // ---- Wishlist -> Purchase conversion ----
        $totalWishlisted = Wishlist::count();
        $convertedCount = Wishlist::get()->filter(function ($w) {
            return OrderItem::where('product_id', $w->product_id)
                ->whereHas('order', fn ($q) => $q->where('user_id', $w->user_id)->where('created_at', '>=', $w->created_at)->where('status', '!=', 'cancelled'))
                ->exists();
        })->count();
        $wishlistConversionRate = $totalWishlisted > 0 ? round($convertedCount / $totalWishlisted * 100, 1) : 0;

        // Top products by wishlist-to-purchase conversion
        $topWishlistedProducts = Wishlist::selectRaw('product_id, COUNT(*) as wishlist_count')
            ->groupBy('product_id')
            ->orderByDesc('wishlist_count')
            ->with('product:id,name,brand')
            ->take(10)
            ->get();

        // ---- "Session Replay Summary" — most-viewed product pages (proxy metric; see note below) ----
        $mostViewedProducts = DB::table('product_views')
            ->select('product_id', DB::raw('COUNT(*) as view_count'))
            ->groupBy('product_id')
            ->orderByDesc('view_count')
            ->take(10)
            ->get()
            ->map(function ($row) {
                $row->product = \App\Models\Product::find($row->product_id);
                return $row;
            })
            ->filter(fn ($row) => $row->product !== null)
            ->values();

        // ---- Customer Churn Risk (no purchase in 90+ days) ----
        $churnCutoff = Carbon::now()->subDays(self::CHURN_DAYS);

        $churnRisk = User::where('is_admin', false)
            ->withMax(['orders as last_order_at' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'created_at')
            ->withSum(['orders as total_spent' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'total_amount')
            ->having('last_order_at', '<', $churnCutoff)
            ->orderBy('last_order_at')
            ->take(50)
            ->get();

        return view('admin.analytics.behavior', compact(
            'sentiment', 'wishlistConversionRate', 'totalWishlisted', 'convertedCount',
            'topWishlistedProducts', 'mostViewedProducts', 'churnRisk'
        ));
    }

    protected function cancellationRate(): float
    {
        $total = Order::count();
        if ($total === 0) return 0;
        $cancelled = Order::where(function ($q) {
            $q->where('status', 'cancelled')->orWhere('cancel_status', 'approved');
        })->count();
        return round(($cancelled / $total) * 100, 1);
    }
}
