<!DOCTYPE html>
<html>
<head>
    <title>Toko Cosmetic</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-gradient-to-br from-pink-100 to-pink-200 min-h-screen"
      style="font-family: 'Poppins', sans-serif;">

<div class="p-6 max-w-6xl mx-auto">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold text-pink-500 tracking-wide">
            TOKO COSMETIC 💖
        </h1>

        <div class="flex gap-3">

            <a href="/transactions"
               class="bg-pink-400 hover:bg-pink-500 text-white px-4 py-2 rounded-xl shadow transition text-sm">
                Transaksi
            </a>

            <a href="/cart"
               class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-xl shadow transition text-sm">
                Keranjang 🛒
            </a>

            @if(Auth::user()->role == 'admin')

            <a href="/products/create"
               class="bg-pink-300 hover:bg-pink-400 text-white px-4 py-2 rounded-xl shadow transition text-sm">
                + Tambah
            </a>

            @endif

        </div>

    </div>

    {{-- PRODUK --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

        @foreach($products as $product)

        <div class="bg-white p-4 rounded-2xl shadow-md hover:scale-105 transition duration-300">

            @if($product->gambar)

            <img src="{{ asset('storage/' . $product->gambar) }}"
                 class="w-full h-44 object-cover rounded-xl">

            @endif

            <h1 class="text-lg font-bold mt-3 text-pink-500">
                {{ $product->nama }}
            </h1>

            <p class="text-pink-400 text-lg font-semibold">
                Rp {{ number_format($product->harga) }}
            </p>

            <p class="text-sm text-gray-600">
                Stock: {{ $product->jumlah }}
            </p>

            <p class="mt-2 text-gray-500 text-sm line-clamp-2">
                {{ $product->deskripsi }}
            </p>

            {{-- TOMBOL --}}
            <div class="flex gap-2 mt-4">

                <form action="/cart/add/{{ $product->id }}" method="POST">
                    @csrf

                    <button
                        class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 text-sm rounded-lg shadow transition">

                        Beli 💖

                    </button>
                </form>

                @if(Auth::user()->role == 'admin')

                <a href="/products/{{ $product->id }}/edit"
                   class="bg-pink-300 hover:bg-pink-400 text-white px-3 py-1.5 text-sm rounded-lg shadow transition">
                    Edit
                </a>

                <form action="/products/{{ $product->id }}"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        class="bg-pink-400 hover:bg-pink-500 text-white px-3 py-1.5 text-sm rounded-lg shadow transition">

                        Hapus

                    </button>

                </form>

                @endif

            </div>

        </div>

        @endforeach

    </div>

</div>

</body>
</html>