<x-app-layout>

<div class="p-6 bg-pink-50 min-h-screen">

    <h1 class="text-3xl font-bold text-pink-500 mb-6">
        Riwayat Transaksi 💖
    </h1>

    @forelse($orders as $order)

    <div class="bg-white p-5 rounded-xl shadow mb-4 border border-pink-200">

        <h2 class="font-bold text-pink-500 text-xl">
            Order #{{ $order->id }}
        </h2>

        <p class="mt-2 text-gray-600">
            Total Bayar
        </p>

        <p class="text-2xl font-bold text-pink-600">
            Rp {{ number_format($order->total) }}
        </p>

    </div>

    @empty

    <div class="bg-white p-5 rounded-xl shadow border border-pink-200">
        <p class="text-gray-500">
            Belum ada transaksi 😢
        </p>
    </div>

    @endforelse

</div>

</x-app-layout>