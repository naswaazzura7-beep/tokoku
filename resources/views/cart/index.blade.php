<!DOCTYPE html>
<html>
<head>
    <title>Keranjang</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-pink-100">

<div class="max-w-3xl mx-auto p-6">

    <h1 class="text-3xl font-bold text-pink-600 mb-6 text-center">
        KERANJANG BELANJA
    </h1>

    @foreach($cart as $id => $item)

    <div class="bg-white p-4 rounded-2xl shadow-md mb-4">

        <h1 class="text-lg font-bold text-pink-500">
            {{ $item['nama'] }}
        </h1>

        <p class="mt-1 text-sm text-gray-600">
            Harga: Rp {{ number_format($item['harga']) }}
        </p>

        {{-- QTY --}}
        <div class="flex items-center gap-3 mt-4">

            {{-- MINUS --}}
            <a href="/cart/decrease/{{ $id }}"
               class="bg-pink-300 hover:bg-pink-400 text-white w-7 h-7 flex items-center justify-center rounded-md text-sm">

                -

            </a>

            {{-- JUMLAH --}}
            <span class="text-lg font-bold text-pink-600 w-6 text-center">
                {{ $item['qty'] }}
            </span>

            {{-- PLUS --}}
            <a href="/cart/increase/{{ $id }}"
               class="bg-pink-400 hover:bg-pink-500 text-white w-7 h-7 flex items-center justify-center rounded-md text-sm">

                +

            </a>

        </div>

        {{-- TOTAL --}}
        <p class="mt-4 text-pink-600 font-bold text-sm">
            Total Harga: Rp {{ number_format($item['total']) }}
        </p>

    </div>

    @endforeach

    {{-- BUTTON BOTTOM --}}
    <div class="flex gap-3 mt-6 justify-center">

        <a href="/products"
           class="bg-pink-400 hover:bg-pink-500 text-white px-4 py-2 rounded-lg text-sm shadow">

            Kembali Belanja

        </a>

        <a href="/checkout"
           class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg text-sm shadow">

            Checkout 💖

        </a>

    </div>

</div>

</body>
</html>