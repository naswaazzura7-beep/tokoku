<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class CartController extends Controller
{
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {

            $cart[$id]['qty']++;

        } else {

            $cart[$id] = [
                'nama' => $product->nama,
                'harga' => $product->harga,
                'qty' => 1,
                'total' => $product->harga
            ];
        }

        $cart[$id]['total'] =
            $cart[$id]['qty'] * $cart[$id]['harga'];

        session()->put('cart', $cart);

        return redirect('/cart');
    }

    public function index()
    {
        $cart = session()->get('cart', []);

        return view('cart.index', compact('cart'));
    }

    public function increase($id)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {

            $cart[$id]['qty']++;

            $cart[$id]['total'] =
                $cart[$id]['qty'] * $cart[$id]['harga'];
        }

        session()->put('cart', $cart);

        return redirect('/cart');
    }

    public function decrease($id)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {

            $cart[$id]['qty']--;

            if($cart[$id]['qty'] <= 0) {

                unset($cart[$id]);

            } else {

                $cart[$id]['total'] =
                    $cart[$id]['qty'] * $cart[$id]['harga'];
            }
        }

        session()->put('cart', $cart);

        return redirect('/cart');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        $grandTotal = 0;

        foreach($cart as $item) {

            $grandTotal += $item['total'];
        }

        return view('cart.checkout', compact('cart', 'grandTotal'));
    }

    public function bayar()
    {
        $cart = session()->get('cart', []);

        if(empty($cart)) {

            return redirect('/cart');
        }

        $grandTotal = 0;

        foreach($cart as $item) {

            $grandTotal += $item['total'];
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'total' => $grandTotal
        ]);

        foreach($cart as $item) {

            OrderItem::create([
                'order_id' => $order->id,
                'nama' => $item['nama'],
                'harga' => $item['harga'],
                'qty' => $item['qty'],
                'total' => $item['total']
            ]);
        }

        session()->forget('cart');

        return redirect('/transactions')
            ->with('success', 'Pembayaran Berhasil');
    }

    public function transactions()
    {
        if(auth()->user()->role == 'admin') {

            $orders = Order::latest()
                        ->get();

        } else {

            $orders = Order::where('user_id', auth()->id())
                        ->latest()
                        ->get();
        }

        return view('transactions.index', compact('orders'));
    }
}