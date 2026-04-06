<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function checkout()
    {
        $carts = auth()->user()->carts()->with('product')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kamu kosong. Tambahkan produk dulu!');
        }

        // Cek stok sebelum checkout
        foreach ($carts as $cart) {
            if ($cart->quantity > $cart->product->stock) {
                return redirect()->route('cart.index')
                    ->with('error', 'Stok ' . $cart->product->name . ' tidak mencukupi.');
            }
        }

        $total = $carts->sum(fn($c) => $c->quantity * $c->product->price);

        return view('orders.checkout', compact('carts', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_name'    => 'required|string|max:100',
            'shipping_address' => 'required|string|min:10',
            'shipping_phone'   => 'required|string|max:20',
            'notes'            => 'nullable|string|max:500',
        ], [
            'shipping_name.required'    => 'Nama penerima wajib diisi.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'shipping_address.min'      => 'Alamat terlalu singkat, mohon isi dengan lengkap.',
            'shipping_phone.required'   => 'Nomor telepon penerima wajib diisi.',
        ]);

        $carts = auth()->user()->carts()->with('product')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kosong.');
        }

        // Validasi stok sekali lagi
        foreach ($carts as $cart) {
            if ($cart->quantity > $cart->product->stock) {
                return redirect()->route('cart.index')
                    ->with('error', 'Stok ' . $cart->product->name . ' tidak mencukupi. Silakan perbarui keranjang.');
            }
        }

        $total = $carts->sum(fn($c) => $c->quantity * $c->product->price);

        DB::beginTransaction();
        try {
            // Buat order
            $order = Order::create([
                'user_id'          => auth()->id(),
                'invoice_number'   => Order::generateInvoice(),
                'total_amount'     => $total,
                'status'           => 'pending',
                'shipping_name'    => $request->shipping_name,
                'shipping_address' => $request->shipping_address,
                'shipping_phone'   => $request->shipping_phone,
                'notes'            => $request->notes,
            ]);

            // Buat order items & kurangi stok
            foreach ($carts as $cart) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $cart->product_id,
                    'quantity'   => $cart->quantity,
                    'price'      => $cart->product->price,
                    'subtotal'   => $cart->quantity * $cart->product->price,
                ]);

                $cart->product->decrement('stock', $cart->quantity);
            }

            // Hapus keranjang
            auth()->user()->carts()->delete();

            DB::commit();

            return redirect()->route('payment', $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lanjutkan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
        }
    }

    public function payment(Order $order)
    {
        if ($order->user_id !== auth()->id()) abort(403);

        if ($order->status !== 'pending') {
            return redirect()->route('orders.show', $order->invoice_number)
                ->with('error', 'Pesanan ini sudah diproses.');
        }

        return view('orders.payment', compact('order'));
    }

    public function uploadProof(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) abort(403);

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'payment_proof.required' => 'Bukti pembayaran wajib diupload.',
            'payment_proof.image'    => 'File harus berupa gambar.',
            'payment_proof.max'      => 'Ukuran file maksimal 2MB.',
        ]);

        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        $order->update([
            'payment_proof' => $path,
            'status'        => 'diproses',
        ]);

        return redirect()->route('orders.show', $order->invoice_number)
            ->with('success', '✅ Bukti pembayaran berhasil diupload! Pesanan sedang diverifikasi admin.');
    }

    public function history()
    {
        $orders = auth()->user()->orders()
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return view('orders.history', compact('orders'));
    }

    public function show(string $invoice)
    {
        $order = Order::with('items.product', 'user')
            ->where('invoice_number', $invoice)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('orders.show', compact('order'));
    }

    public function profile()
    {
        $user   = auth()->user();
        $orders = $user->orders()->latest()->take(5)->get();
        return view('profile', compact('user', 'orders'));
    }
}