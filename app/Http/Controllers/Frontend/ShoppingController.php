<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Productprice;
use App\Models\Product;
use App\Services\FacebookTrackingService;
use Toastr;
use Cart;
use DB;

class ShoppingController extends Controller
{
    public function addTocartGet($id, Request $request)
    {
        $qty = 1;
        $productInfo = DB::table('products')->where('id', $id)->first();
        $productImage = DB::table('productimages')->where('product_id', $id)->first();
        
        $cartinfo = Cart::instance('shopping')->add([
            'id' => $productInfo->id,
            'name' => $productInfo->name,
            'qty' => $qty,
            'price' => $productInfo->new_price,
            'options' => [
                'image' => $productImage->image,
                'old_price' => $productInfo->old_price,
                'slug' => $productInfo->slug,
                'purchase_price' => $productInfo->purchase_price,
            ]
        ]);

        return response()->json($cartinfo);
    }

    public function cart_store(Request $request)
    {
        $product = Product::where('id', $request->id)->first();
        if (!$product) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Product not found.', 'cart_count' => Cart::instance('shopping')->count()], 404);
            }
            return redirect()->back()->with('error', 'Product not found.');
        }

        $cartItem = Cart::instance('shopping')->content()->filter(function ($cartItem) use ($request) {
            return $cartItem->id == $request->id 
                && $cartItem->options->product_size == $request->product_size
                && $cartItem->options->product_color == $request->product_color;
        })->first();

        if ($cartItem) {
            Cart::instance('shopping')->update($cartItem->rowId, $cartItem->qty + $request->qty);
        } else {
            Cart::instance('shopping')->add([
                'id' => $product->id,
                'name' => $product->name,
                'qty' => $request->qty,
                'price' => $product->new_price,
                'options' => [
                    'slug' => $product->slug,
                    'image' => optional($product->image)->image ?? '',
                    'old_price' => $product->old_price,
                    'purchase_price' => $product->purchase_price,
                    'product_size' => $request->product_size ?? '',
                    'product_color' => $request->product_color ?? '',
                    'pro_unit' => $request->pro_unit ?? '',
                ]
            ]);
        }

        $cart_count = Cart::instance('shopping')->count();
        
        // Facebook Server-Side Tracking - AddToCart Event
        if (app(FacebookTrackingService::class)->isEnabled()) {
            $userData = [
                'email' => auth()->user()->email ?? null,
                'phone' => auth()->user()->phone ?? null,
                'first_name' => auth()->user()->name ?? null
            ];
            
            $productData = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->new_price,
                'quantity' => $request->qty
            ];
            
            app(FacebookTrackingService::class)->sendAddToCartEvent($productData, $userData);
        }
        
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully.',
                'cart_count' => $cart_count,
            ]);
        }
        
        return redirect()->route('customer.checkout');
    }

    public function cart_show()
    {
        $data = Cart::instance('shopping')->content();
        return view('frontEnd.layouts.pages.cart', compact('data'));
    }

    public function cart_store_by_now(Request $request)
    {
        $product = Product::where(['id' => $request->id])->first();
        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        $cartItem = Cart::instance('shopping')->content()->filter(function ($cartItem) use ($request) {
            return $cartItem->id == $request->id 
                && $cartItem->options->product_size == $request->product_size
                && $cartItem->options->product_color == $request->product_color;
        })->first();

        if ($cartItem) {
            Cart::instance('shopping')->update($cartItem->rowId, $cartItem->qty + $request->qty);
        } else {
            Cart::instance('shopping')->add([
                'id' => $product->id,
                'name' => $product->name,
                'qty' => $request->qty,
                'price' => $product->new_price,
                'options' => [
                    'slug' => $product->slug,
                    'image' => optional($product->image)->image ?? '',
                    'old_price' => $product->old_price,
                    'purchase_price' => $product->purchase_price,
                    'product_size' => $request->product_size ?? '',
                    'product_color' => $request->product_color ?? '',
                    'pro_unit' => $request->pro_unit ?? '',
                ]
            ]);
        }

        return redirect()->route('customer.checkout');
    }

    public function cart_remove(Request $request)
    {
        Cart::instance('shopping')->update($request->id, 0);
        $data = Cart::instance('shopping')->content();
        return view('frontEnd.layouts.ajax.cart', compact('data'));
    }

    public function cart_increment(Request $request)
    {
        $item = Cart::instance('shopping')->get($request->id);
        $qty = $item->qty + 1;
        Cart::instance('shopping')->update($request->id, $qty);
        $data = Cart::instance('shopping')->content();
        return view('frontEnd.layouts.ajax.cart', compact('data'));
    }

    public function cart_decrement(Request $request)
    {
        $item = Cart::instance('shopping')->get($request->id);
        $qty = $item->qty - 1;
        Cart::instance('shopping')->update($request->id, $qty);
        $data = Cart::instance('shopping')->content();
        return view('frontEnd.layouts.ajax.cart', compact('data'));
    }

    public function cart_count(Request $request)
    {
        $data = Cart::instance('shopping')->count();
        return view('frontEnd.layouts.ajax.cart_count', compact('data'));
    }

    public function mobilecart_qty(Request $request)
    {
        $data = Cart::instance('shopping')->count();
        return view('frontEnd.layouts.ajax.mobilecart_qty', compact('data'));
    }
}
