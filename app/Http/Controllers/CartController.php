<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $carts = auth()->user()->carts()->with('product.category')->get();
        $total = $carts->sum(fn($c) => $c->quantity * $c->product->price);

        return view('cart.index', compact('carts', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < 1) {
            return back()->with('error', 'Stok produk habis.');
        }

        $cart = Cart::where('user_id', auth()->id())
                    ->where('product_id', $product->id)
                    ->first();

        if ($cart) {
            $newQty = $cart->quantity + $request->quantity;
            if ($newQty > $product->stock) {
                return back()->with('error', 'Jumlah melebihi stok tersedia (' . $product->stock . ').');
            }
            $cart->update(['quantity' => $newQty]);
        } else {
            if ($request->quantity > $product->stock) {
                return back()->with('error', 'Jumlah melebihi stok tersedia (' . $product->stock . ').');
            }
            Cart::create([
                'user_id'    => auth()->id(),
                'product_id' => $product->id,
                'quantity'   => $request->quantity,
            ]);
        }

        return back()->with('success', '✅ ' . $product->name . ' berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

        if ($request->quantity > $cart->product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia.');
        }

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        Cart::where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}