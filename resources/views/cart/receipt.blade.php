<h2 style="color:pink;">Transaksi Berhasil</h2>

<h3>Total: Rp {{ $order->total }}</h3>

@foreach($order->items as $item)
    <p>{{ $item->nama }} - {{ $item->qty }} pcs</p>
@endforeach