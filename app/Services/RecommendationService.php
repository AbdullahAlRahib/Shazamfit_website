<?php

namespace App\Services;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductView;
use App\Models\User;
use Illuminate\Support\Collection;

class RecommendationService
{
    const PANEL_SIZE = 5;

    /**
     * Build the "Recommended For You" panel (up to 5 products) for the
     * homepage, following the tiered rules:
     *
     *  - Guest (not logged in)        -> no panel at all
     *  - No history at all            -> top 5 overall
     *  - Only searched (viewed) items -> 1 item: 2 same-cat + 3 other
     *                                    2 items: 3 same-cat + 2 other
     *                                    3+ items: 4 same-cat + 1 other
     *  - Only ordered items           -> same tiers as above, based on orders
     *  - Both searched AND ordered,
     *    in different categories      -> 2 search-cat + 2 order-cat + 1 other
     *  - Both searched AND ordered,
     *    in the same category         -> treated as one combined category
     *                                    signal (tiers above, using the
     *                                    combined distinct-product count)
     *  - Heavy buyers (15-20+ orders) still get a full panel — already
     *    seen/bought products are preferred to be excluded, but the panel
     *    always fills back up to PANEL_SIZE even if that means re-showing
     *    something they've already interacted with (better than an empty
     *    section).
     */
    public function forHome(?User $user): Collection
    {
        // Guests don't get a recommendation panel — only logged-in customers.
        if (!$user) {
            return collect();
        }

        $viewed = ProductView::where('user_id', $user->id)->pluck('category_id', 'product_id');
        $ordered = OrderItem::whereHas('order', fn ($q) => $q->where('user_id', $user->id))
            ->with('product:id,category_id')
            ->get()
            ->pluck('product.category_id', 'product_id')
            ->filter();

        $searchProductIds = $viewed->keys()->unique()->values();
        $orderProductIds  = $ordered->keys()->unique()->values();

        $excludeIds = $searchProductIds->merge($orderProductIds)->unique()->values();

        $searchCategoryId = $this->dominantCategory($viewed);
        $orderCategoryId  = $this->dominantCategory($ordered);

        $hasSearch = $searchProductIds->isNotEmpty() && $searchCategoryId;
        $hasOrder  = $orderProductIds->isNotEmpty() && $orderCategoryId;

        if (!$hasSearch && !$hasOrder) {
            return $this->topOverall(self::PANEL_SIZE);
        }

        // Both signals present, pointing at two DIFFERENT categories: 2 + 2 + 1
        if ($hasSearch && $hasOrder && $searchCategoryId !== $orderCategoryId) {
            $result = collect()
                ->merge($this->topInCategory($searchCategoryId, 2, $excludeIds))
                ->merge($this->topInCategory($orderCategoryId, 2, $excludeIds))
                ->merge($this->topOverall(1, $excludeIds));

            return $this->fillShortfall($result, $excludeIds);
        }

        // Single effective category signal (search only, order only, or both
        // pointing at the same category) — scale the split by how many
        // distinct products fed that signal.
        $categoryId = $searchCategoryId ?: $orderCategoryId;
        $signalCount = $searchProductIds->merge($orderProductIds)->unique()->count();

        [$sameCount, $otherCount] = match (true) {
            $signalCount <= 1 => [2, 3],
            $signalCount === 2 => [3, 2],
            default => [4, 1],
        };

        $result = collect()
            ->merge($this->topInCategory($categoryId, $sameCount, $excludeIds))
            ->merge($this->topOverall($otherCount, $excludeIds));

        return $this->fillShortfall($result, $excludeIds);
    }

    /**
     * Find the most-represented category among a [product_id => category_id] map.
     */
    protected function dominantCategory(Collection $productToCategory): ?int
    {
        if ($productToCategory->isEmpty()) {
            return null;
        }

        return $productToCategory->values()
            ->countBy()
            ->sortDesc()
            ->keys()
            ->first();
    }

    /**
     * Top N active, in-stock products in a category, ranked by rating then sales.
     */
    protected function topInCategory(?int $categoryId, int $limit, Collection $excludeIds): Collection
    {
        if (!$categoryId || $limit <= 0) {
            return collect();
        }

        return $this->rankedQuery($excludeIds)
            ->where('category_id', $categoryId)
            ->take($limit)
            ->get();
    }

    /**
     * Top N active, in-stock products overall, ranked by rating then sales.
     */
    protected function topOverall(int $limit, ?Collection $excludeIds = null): Collection
    {
        if ($limit <= 0) {
            return collect();
        }

        return $this->rankedQuery($excludeIds ?? collect())
            ->take($limit)
            ->get();
    }

    /**
     * Shared base query: active + in-stock products, ranked by average rating
     * (desc) then total units sold (desc), with already-seen products excluded.
     */
    protected function rankedQuery(Collection $excludeIds)
    {
        return Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->when($excludeIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $excludeIds))
            ->withAvg('reviews', 'rating')
            ->withSum('orderItems', 'quantity')
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('order_items_sum_quantity')
            ->with('category');
    }

    /**
     * If a category bucket came up short (small catalog), top it back up to
     * PANEL_SIZE using top overall sellers, without duplicating products.
     */
    protected function fillShortfall(Collection $result, Collection $excludeIds): Collection
    {
        $result = $result->unique('id')->values();

        if ($result->count() >= self::PANEL_SIZE) {
            return $result->take(self::PANEL_SIZE);
        }

        // Pass 1: top up with products the customer hasn't viewed/ordered yet.
        $needed = self::PANEL_SIZE - $result->count();
        $moreExclude = $excludeIds->merge($result->pluck('id'));
        $fill = $this->topOverall($needed, $moreExclude);
        $result = $result->merge($fill)->unique('id')->values();

        if ($result->count() >= self::PANEL_SIZE) {
            return $result->take(self::PANEL_SIZE);
        }

        // Pass 2 (heavy buyers / small catalog): not enough fresh products
        // remain after excluding everything they've already viewed/bought.
        // Rather than showing an empty or half-empty panel, top up from the
        // full catalog again (already-picked items only excluded) so the
        // customer always sees a full, useful panel.
        $needed = self::PANEL_SIZE - $result->count();
        $fill = $this->topOverall($needed, $result->pluck('id'));

        return $result->merge($fill)->unique('id')->values()->take(self::PANEL_SIZE);
    }
}
