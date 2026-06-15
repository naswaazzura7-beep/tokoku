<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-pink-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-10 rounded-3xl shadow-2xl w-[500px]">

    <h1 class="text-4xl font-bold text-center text-pink-500 mb-8">
        Edit Produk 💖
    </h1>

    <form action="<?php echo e(route('products.update', $product->id)); ?>"
          method="POST"
          enctype="multipart/form-data">

        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-5">

            <label class="block text-pink-500 font-bold mb-2">
                Nama Produk
            </label>

            <input type="text"
                   name="nama"
                   value="<?php echo e($product->nama); ?>"
                   class="w-full border-2 border-pink-300 p-3 rounded-xl focus:outline-none focus:border-pink-500">

        </div>

        <div class="mb-5">

            <label class="block text-pink-500 font-bold mb-2">
                Harga
            </label>

            <input type="number"
                   name="harga"
                   value="<?php echo e($product->harga); ?>"
                   class="w-full border-2 border-pink-300 p-3 rounded-xl focus:outline-none focus:border-pink-500">

        </div>

        <div class="mb-5">

            <label class="block text-pink-500 font-bold mb-2">
                Jumlah Barang
            </label>

            <input type="number"
                   name="jumlah"
                   value="<?php echo e($product->jumlah); ?>"
                   class="w-full border-2 border-pink-300 p-3 rounded-xl focus:outline-none focus:border-pink-500">

        </div>

        <div class="mb-5">

            <label class="block text-pink-500 font-bold mb-2">
                Deskripsi
            </label>

            <textarea name="deskripsi"
                      rows="4"
                      class="w-full border-2 border-pink-300 p-3 rounded-xl focus:outline-none focus:border-pink-500"><?php echo e($product->deskripsi); ?></textarea>

        </div>

        <div class="mb-8">

            <label class="block text-pink-500 font-bold mb-2">
                Gambar Produk
            </label>

            <input type="file"
                   name="gambar"
                   class="w-full border-2 border-pink-300 p-3 rounded-xl bg-pink-50">

        </div>

        <button type="submit"
                class="w-full bg-pink-500 hover:bg-pink-600 text-white font-bold py-3 rounded-2xl text-lg transition">

            Update Produk ✨

        </button>

    </form>

</div>

</body>
</html><?php /**PATH C:\Users\acer\tokoku\resources\views/products/edit.blade.php ENDPATH**/ ?>