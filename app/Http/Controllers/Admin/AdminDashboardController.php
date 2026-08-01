<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    const LOW_STOCK_THRESHOLD = 10;

    public function index(Request $request)
    {
        $period = $request->get('period', 'month');
        $compare = $request->boolean('compare', true);

        [$from, $to, $prevFrom, $prevTo, $label] = $this->resolvePeriod($request, $period);

        // ---- Stat cards ----
        $revenue     = (float) Order::whereBetween('created_at', [$from, $to])->where('status', '!=', 'cancelled')->sum('total_amount');
        $ordersCount = Order::whereBetween('created_at', [$from, $to])->count();

        $prevRevenue = $compare
            ? (float) Order::whereBetween('created_at', [$prevFrom, $prevTo])->where('status', '!=', 'cancelled')->sum('total_amount')
            : null;
        $prevOrders = $compare
            ? Order::whereBetween('created_at', [$prevFrom, $prevTo])->count()
            : null;

        $customersTotal   = User::where('is_admin', false)->count();
        $customersInRange = User::where('is_admin', false)->whereBetween('created_at', [$from, $to])->count();

        $productsTotal  = Product::count();
        $lowStockCount  = Product::where('stock', '>', 0)->where('stock', '<=', self::LOW_STOCK_THRESHOLD)->count();

        $stats = [
            'revenue' => [
                'value'  => $revenue,
                'change' => $this->pctChange($revenue, $prevRevenue),
            ],
            'orders' => [
                'value'  => $ordersCount,
                'change' => $this->pctChange($ordersCount, $prevOrders),
            ],
            'customers' => [
                'value'    => $customersTotal,
                'new_in_range' => $customersInRange,
            ],
            'products' => [
                'value'         => $productsTotal,
                'low_stock'     => $lowStockCount,
            ],
        ];

        // ---- Top products (by units sold within the selected period) ----
        $topProducts = Product::withSum(['orderItems as sold_qty' => function ($q) use ($from, $to) {
                $q->whereHas('order', fn ($o) => $o->whereBetween('created_at', [$from, $to])->where('status', '!=', 'cancelled'));
            }], 'quantity')
            ->orderByDesc('sold_qty')
            ->take(5)
            ->get();

        // ---- Recent activity feed (merged from several sources) ----
        $activity = $this->recentActivity();

        return view('admin.dashboard.index', compact('stats', 'topProducts', 'activity', 'period', 'compare', 'label', 'from', 'to'));
    }

    protected function resolvePeriod(Request $request, string $period): array
    {
        $now = Carbon::now();

        switch ($period) {
            case 'today':
                $from = $now->copy()->startOfDay();
                $to   = $now->copy()->endOfDay();
                $label = 'Today';
                break;
            case '7days':
                $from = $now->copy()->subDays(6)->startOfDay();
                $to   = $now->copy()->endOfDay();
                $label = 'Last 7 Days';
                break;
            case '3months':
                $from = $now->copy()->subMonths(3)->startOfDay();
                $to   = $now->copy()->endOfDay();
                $label = 'Last 3 Months';
                break;
            case 'year':
                $from = $now->copy()->startOfYear();
                $to   = $now->copy()->endOfDay();
                $label = 'This Year';
                break;
            case 'custom':
                $from = $request->filled('from') ? Carbon::parse($request->from)->startOfDay() : $now->copy()->startOfMonth();
                $to   = $request->filled('to') ? Carbon::parse($request->to)->endOfDay() : $now->copy()->endOfDay();
                $label = 'Custom Range';
                break;
            case 'month':
            default:
                $from = $now->copy()->startOfMonth();
                $to   = $now->copy()->endOfDay();
                $label = 'This Month';
                break;
        }

        $days = $from->diffInSeconds($to);
        $prevTo   = $from->copy()->subSecond();
        $prevFrom = $prevTo->copy()->subSeconds($days);

        return [$from, $to, $prevFrom, $prevTo, $label];
    }

    protected function pctChange($current, $previous): ?float
    {
        if ($previous === null) {
            return null;
        }
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }

    /**
     * Build a merged, time-sorted activity feed from several existing tables
     * (no separate activity_log table needed).
     */
    protected function recentActivity(int $limit = 8): array
    {
        $items = collect();

        Order::with('user')->latest()->take(5)->get()->each(function ($order) use ($items) {
            $items->push([
                'type'    => 'order',
                'icon'    => 'bi-bag-check-fill',
                'color'   => '#3b82f6',
                'title'   => "New order #{$order->order_number} placed by " . ($order->user->name ?? 'Guest'),
                'subtitle'=> '৳' . number_format($order->total_amount) . ' via ' . str_replace('_', ' ', ucfirst($order->payment_method)),
                'time'    => $order->created_at,
            ]);
        });

        User::where('is_admin', false)->latest()->take(5)->get()->each(function ($user) use ($items) {
            $items->push([
                'type'    => 'customer',
                'icon'    => 'bi-person-plus-fill',
                'color'   => '#d97706',
                'title'   => 'New customer registered — ' . $user->name,
                'subtitle'=> $user->email,
                'time'    => $user->created_at,
            ]);
        });

        Order::with('user')->where('status', 'delivered')->latest('updated_at')->take(5)->get()->each(function ($order) use ($items) {
            $items->push([
                'type'    => 'delivered',
                'icon'    => 'bi-clipboard-check-fill',
                'color'   => '#3b82f6',
                'title'   => "Order #{$order->order_number} delivered — " . ($order->user->name ?? 'Guest') . ' confirmed receipt',
                'subtitle'=> null,
                'time'    => $order->updated_at,
            ]);
        });

        Order::with('user')->where('cancel_status', 'pending')->latest('cancel_requested_at')->take(5)->get()->each(function ($order) use ($items) {
            $items->push([
                'type'    => 'refund',
                'icon'    => 'bi-arrow-counterclockwise',
                'color'   => '#dc2626',
                'title'   => "Refund request #{$order->order_number} — " . ($order->user->name ?? 'Guest'),
                'subtitle'=> '৳' . number_format($order->total_amount) . ' pending approval',
                'time'    => $order->cancel_requested_at ?? $order->updated_at,
            ]);
        });

        Product::where('stock', '>', 0)->where('stock', '<=', self::LOW_STOCK_THRESHOLD)
            ->latest('updated_at')->take(3)->get()->each(function ($product) use ($items) {
                $items->push([
                    'type'    => 'low_stock',
                    'icon'    => 'bi-exclamation-triangle-fill',
                    'color'   => '#16a34a',
                    'title'   => "Low stock alert — {$product->name} only {$product->stock} units remaining",
                    'subtitle'=> null,
                    'time'    => $product->updated_at,
                ]);
            });

        return $items
            ->filter(fn ($i) => $i['time'] !== null)
            ->sortByDesc('time')
            ->take($limit)
            ->values()
            ->all();
    }
}
