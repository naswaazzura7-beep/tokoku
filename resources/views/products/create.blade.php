<x-app-layout>

<div class="p-6 bg-pink-50 min-h-screen">

    <div class="max-w-md mx-auto bg-white p-6 rounded-2xl shadow">

        <h1 class="text-2xl font-bold text-pink-500 mb-5">
            Tambah Produk 💖
        </h1>

        <form method="POST" action="/products">

            @csrf

            <input
                type="text"
                name="nama"
                placeholder="Nama Produk"
                class="border p-3 w-full rounded mb-3">

            <input
                type="number"
                name="harga"
                placeholder="Harga"
                class="border p-3 w-full rounded mb-3">

            <input
                type="number"
                name="jumlah"
                placeholder="Jumlah Produk"
                class="border p-3 w-full rounded mb-3">

            <textarea
                name="deskripsi"
                placeholder="Deskripsi Produk"
                class="border p-3 w-full rounded mb-3"></textarea>

            <button
                class="bg-pink-500 text-white px-4 py-3 rounded w-full">

                Simpan Produk 💖

            </button>

        </form>

    </div>

</div>

</x-app-layout>