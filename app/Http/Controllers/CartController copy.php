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

        $qty = (int) $request->qty;

        if ($qty < 1) {
            $qty = 1;
        }

        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {

            $cart[$id]['qty'] += $qty;

        } else {

            $cart[$id] = [
                "nama" => $product->nama,
                "harga" => $product->harga,
                "qty" => $qty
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

        if(empty($cart)) {
            return redirect('/cart');
        }

        $total = 0;

        foreach($cart as $item) {

            $total += $item['total'];
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'total' => $total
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

        return redirect('/transactions');
    }
}