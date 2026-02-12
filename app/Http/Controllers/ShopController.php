<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\SubCategory;

class ShopController extends Controller
{
    public function shop(Request $request)
    {
        
        // Fetch all subcategories
        $subcategories = SubCategory::all();

        // Default paginated products (4 per page)
        $products = Product::paginate(4);  // use $products, not $products_four

        // AJAX filter
        if ($request->ajax() && $request->action === 'search-product') {
            $query = Product::query();

            if ($request->filled('sub_cat_id')) {
                $query->where('sub_category_id', $request->sub_cat_id);
            }

            $products = $query->paginate(4);

            // Return only partial view with filtered products
            return view('front_product', ['products' => $products])->render();
        }

        // Normal page load
        return view('shop', [
            'products' => $products,
            'subcategories' => $subcategories
        ]);
    }
    public function cart()
{
    // Example: fetch products in cart (from session or database)
    $cartProducts = Product::whereIn('id', session('cart', []))->get();

    return view('cart', compact('cartProducts'));
}
}


