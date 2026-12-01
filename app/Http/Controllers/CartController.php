<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        if (!is_feature_enabled('EcommerceCore', true)) {
            return redirect()->route('home')->with('info', 'E-Commerce cart & ordering is currently running in Catalog Showcase Mode.');
        }

        try {
            // Get AI customized content
            $customPage = \App\Models\Page::where('slug', 'cart')->where('is_active', true)->first();
            $customContent = $customPage ? $customPage->content : null;

            $cart = $this->getOrCreateCart();
            $items = $cart->items()
                ->with(['product.images', 'variant', 'deliveryOption'])
                ->latest()
                ->get();

            $total = $items->sum(function ($item) {
                return $item->price_at_add * $item->quantity;
            });
        } catch (\Exception $e) {
            $items = collect();
            $total = 0;
            $cart = new Cart;
        }

        return view('cart', compact('customContent', 'items', 'total', 'cart'));
    }

    public function add(Request $request)
    {
        if (!is_feature_enabled('EcommerceCore', true)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Online ordering is currently in catalog mode.'], 403);
            }
            return redirect()->back()->with('error', 'Online ordering is currently in catalog mode.');
        }

        try {
            $product = Product::findOrFail($request->product_id);
            $quantity = $request->quantity ?? 1;
            $variant = null;
            if ($request->variant_id) {
                $variant = ProductVariant::find($request->variant_id);
            }

            $selectedFormat = $request->selected_format;

            // Calculate price
            $price = $this->getPriceForCart($product, $variant, $selectedFormat);

            $cart = $this->getOrCreateCart();

            // Check if item already in cart
            $existingItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->where('variant_id', $variant?->id)
                ->where('selected_format', $selectedFormat)
                ->first();

            if ($existingItem) {
                $existingItem->quantity += $quantity;
                $existingItem->save();
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'selected_format' => $selectedFormat,
                    'quantity' => $quantity,
                    'price_at_add' => $price,
                ]);
            }

            if ($request->ajax()) {
                $cartCount = $cart->items()->sum('quantity');

                return response()->json([
                    'success' => true,
                    'ok' => true,
                    'cart_count' => $cartCount,
                    'message' => 'Product added to cart!',
                ]);
            }

            return redirect()->route('cart.index')->with('success', 'Product added to cart!');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'ok' => false,
                    'message' => 'Error: '.$e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Could not add to cart.');
        }
    }

    public function update(Request $request)
    {
        try {
            $cart = $this->getOrCreateCart();

            if ($request->has('qty') && is_array($request->qty)) {
                foreach ($request->qty as $itemId => $quantity) {
                    CartItem::where('id', $itemId)
                        ->where('cart_id', $cart->id)
                        ->update(['quantity' => max(1, $quantity)]);
                }
            }

            $cartTotal = $cart->items()->get()->sum(function ($item) {
                return $item->price_at_add * $item->quantity;
            });

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'ok' => true,
                    'cart_total' => $cartTotal,
                    'cart_count' => $cart->items()->sum('quantity'),
                    'message' => 'Cart updated successfully!',
                ]);
            }

            return redirect()->route('cart.index')->with('success', 'Cart updated!');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'ok' => false, 'message' => $e->getMessage()], 500);
            }

            return back()->with('error', 'Could not update cart.');
        }
    }

    public function remove(Request $request, $id)
    {
        try {
            $cart = $this->getOrCreateCart();

            CartItem::where('id', $id)
                ->where('cart_id', $cart->id)
                ->delete();

            $items = $cart->items()->get();
            $cartTotal = $items->sum(function ($item) {
                return $item->price_at_add * $item->quantity;
            });

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'ok' => true,
                    'cart_total' => $cartTotal,
                    'cart_count' => $items->sum('quantity'),
                    'empty' => $items->count() === 0,
                    'message' => 'Item removed from cart!',
                ]);
            }

            return redirect()->route('cart.index')->with('success', 'Item removed!');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'ok' => false, 'message' => $e->getMessage()], 500);
            }

            return back()->with('error', 'Could not remove item.');
        }
    }

    public function getCartCount()
    {
        try {
            $cart = $this->getOrCreateCart();

            return $cart->items()->sum('quantity');
        } catch (\Exception $e) {
            return 0;
        }
    }

    protected function getOrCreateCart()
    {
        try {
            if (auth()->check()) {
                $cart = Cart::firstOrCreate(
                    ['user_id' => auth()->id()],
                    []
                );
            } else {
                $token = session()->getId();
                $cart = Cart::firstOrCreate(
                    ['guest_token' => $token],
                    []
                );
            }

            return $cart;
        } catch (\Exception $e) {
            return new Cart;
        }
    }

    protected function getPriceForCart($product, $variant = null, $selectedFormat = null)
    {
        if ($selectedFormat && $product->product_type === 'book' && is_array($product->book_pricing)) {
            foreach ($product->book_pricing as $item) {
                if (isset($item['format']) && $item['format'] === $selectedFormat) {
                    return $item['price'];
                }
            }
        }

        if ($variant) {
            return $variant->discount_price ?? $variant->price;
        }

        return $product->discount_price ?? $product->price;
    }
}
