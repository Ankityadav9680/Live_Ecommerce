<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
// use App\Models\SubCategory;
use App\Models\SubCategory;

class HomeController extends Controller
{
   public function index(Request $request)
{
    $subcategories = SubCategory::all();

    // Default paginated products (4 per page)
    $products_four = Product::paginate(5);
     $products = Product::all();

    // AJAX filter
    if ($request->ajax() && $request->action === 'search-product') {
        $query = Product::query();

        if ($request->filled('sub_cat_id')) {
            $query->where('sub_category_id', $request->sub_cat_id);
        }

        $products_four = $query->paginate(4);

        // Return only partial view with filtered products
        return view('front_product', ['products_four' => $products_four])->render();
    }

    // For normal page load, send $products_four and $subcategories
    return view('index', [
    'products_four' => $products_four,
    'products' => Product::all(),
    'subcategories' => $subcategories
]);

}



public function shop(Request $request)
{
    $query = Product::query();

    // 🔹 Sub-category filter
    if ($request->filled('sub_cat_id')) {
        $query->where('sub_category_id', $request->sub_cat_id);
    }
    

    // 🔹 Pagination
    $products = $query->paginate(9);

    $data['categories'] = Category::all();
    $data['subcategories'] = SubCategory::all();
    $data['products'] = $products;

    // 🔹 AJAX request
    if ($request->ajax()) {
        return view('shop_product', $data)->render();
    }

    // 🔹 Normal page load
    return view('shop', $data);
}

}

