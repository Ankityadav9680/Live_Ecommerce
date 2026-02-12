<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(10);
        return view('admin-panel.products.list', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $sub_categories = SubCategory::all();
        return view('admin-panel.products.create', compact('categories', 'sub_categories'));
    }

    public function store(Request $request)
    {
        $img_name = 'default.png';

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $img_name = time() . rand(10000, 99999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $img_name);
        }

        $product = new Product;
        $product->title = $request->title;
        $product->price = $request->price;
        $product->discount_price = $request->discount_price;
        $product->description = $request->description;
        $product->category_id = $request->category_id;
        $product->sub_category_id = $request->sub_category_id;
        $product->image = $img_name;
        $product->save();

        return redirect('products/list');
    }

    // Show product details by ID
    public function show($id)
    {
        $product = Product::find($id);
        if (!$product) {
            abort(404, 'Product not found');
        }
        $data['categories'] = Category::all();
        $data['products'] = Product::where('category_id', $product->category_id)
                                   ->where('id', '!=', $product->id)
                                   ->take(8)
                                   ->get(); // Related products
        return view('product-details', compact('product') + $data);
    }


  public function cart()
{
    $cart_prods = Cart::with('product')
        ->where('user_id', Auth::id())
        ->where('quantity', '>', 0)
        ->whereHas('product')   // 🔥 this is mandatory
        ->get();

    return view('cart', compact('cart_prods'));
}




    public function checkout(Request $request)
{
    $cart_prods = Cart::with('product')
        ->where('user_id', Auth::id())
        ->where('quantity', '>', 0)
        ->whereHas('product') // 🔥 prevents null products
        ->get();

    $total_payout = $cart_prods->sum(function ($cart) {
        $price = $cart->product->discount_price
                 ?? $cart->product->price
                 ?? 0;

        return $cart->quantity * $price;
    });

    return view('checkout', compact('cart_prods','total_payout'));
}


  public function shop_details(Request $request)
{
    $cart_prods = Cart::with('product')
        ->where('user_id', Auth::id())
        ->where('quantity', '!=', 0)
        ->whereHas('product') // 🔥 prevents null product
        ->get();

    $total_payout = $cart_prods->sum(function ($cart) {
        $price = $cart->product->discount_price ?? $cart->product->price ?? 0;
        return $cart->quantity * $price;
    });

    $products = Product::all();

    return view('shop-details', compact(
        'cart_prods',
        'total_payout',
        'products'
    ));
}




    // Add to cart
    public function addCart(Request $request)
    {
        $request->validate([
            'prod_id' => 'required|exists:products,id'
        ]);

        $cart = Cart::where('user_id', Auth::id())
                    ->where('product_id', $request->prod_id)
                    ->first();

        if ($cart) {
            $cart->quantity += 1;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->prod_id,
                'quantity' => 1
            ]);
        }

        return response()->json([
            'success' => true,
            'cart_count' => Cart::where('user_id', Auth::id())->sum('quantity'),
            'message' => 'Product added to cart'
        ]);
    }

    // Update cart quantity
    public function updateCart(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
            'quantity' => 'required|integer|min:1'
        ]);

        Cart::where('id', $request->cart_id)
            ->update(['quantity' => $request->quantity]);

        return response()->json([
            'success' => true,
            'cart_count' => Cart::where('user_id', Auth::id())->sum('quantity')
        ]);
    }

    // Remove cart item
    public function removeCart(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id'
        ]);

        Cart::find($request->cart_id)->delete();

        return response()->json([
            'success' => true,
            'cart_count' => Cart::where('user_id', Auth::id())->sum('quantity')
        ]);
    }

    // Get total payout
    public function totalPayout()
    {
        $carts = Cart::where('user_id', Auth::id())->with('product')->get();
        $total_payout = 0;

        foreach ($carts as $cart) {
            if ($cart->product) {
                $total_payout += $cart->quantity * $cart->product->discount_price;
            }
        }

        return response()->json([
            'success' => true,
            'total_payout' => $total_payout,
            'cart_count' => Cart::where('user_id', Auth::id())->sum('quantity')
        ]);
    }
}
