<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use App\Notifications\ProductRestocked;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('brand', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        $products   = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock'          => 'required|integer|min:0',
            'brand'          => 'nullable|string|max:100',
            'weight'         => 'nullable|string|max:50',
            'flavor'         => 'nullable|string|max:100',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data           = $request->except('image');
        $data['slug']   = Str::slug($request->name) . '-' . uniqid();
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $file     = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $filename);
            $data['image'] = 'uploads/products/' . $filename;
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:255',
            'price'          => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data              = $request->except(['image', '_token', '_method']);
        $data['is_active'] = $request->has('is_active');
        $oldStock          = $product->stock;

        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }
            $file     = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $filename);
            $data['image'] = 'uploads/products/' . $filename;
        }

        $product->update($data);
        $this->notifyIfRestocked($product, $oldStock);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }
        $product->delete();
        return back()->with('success', 'Product deleted successfully!');
    }

    public function updateStock(Request $request, Product $product)
    {
        $request->validate(['stock' => 'required|integer|min:0']);
        $oldStock = $product->stock;
        $product->update(['stock' => $request->stock]);
        $this->notifyIfRestocked($product, $oldStock);

        return back()->with('success', 'Stock updated!');
    }

    /**
     * Notifies every customer who has this product wishlisted the moment it goes
     * from out-of-stock to in-stock. Resets the notified flag once it sells out
     * again so a future restock notifies them again.
     */
    private function notifyIfRestocked(Product $product, int $oldStock): void
    {
        if ($product->stock <= 0) {
            Wishlist::where('product_id', $product->id)->update(['notified_restock' => false]);
            return;
        }

        if ($oldStock > 0) {
            return; // wasn't actually out of stock before — not a restock event
        }

        Wishlist::where('product_id', $product->id)
            ->where('notified_restock', false)
            ->with('user')
            ->get()
            ->each(function ($wishlistItem) use ($product) {
                $wishlistItem->user->notify(new ProductRestocked($product));
                $wishlistItem->update(['notified_restock' => true]);
            });
    }
}
