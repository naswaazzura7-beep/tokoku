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

            <?php if(Auth::user()->role == 'admin'): ?>

            <a href="/products/create"
               class="bg-pink-300 hover:bg-pink-400 text-white px-4 py-2 rounded-xl shadow transition text-sm">
                + Tambah
            </a>

            <?php endif; ?>

        </div>

    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div class="bg-white p-4 rounded-2xl shadow-md hover:scale-105 transition duration-300">

            <?php if($product->gambar): ?>

            <img src="<?php echo e(asset('storage/' . $product->gambar)); ?>"
                 class="w-full h-44 object-cover rounded-xl">

            <?php endif; ?>

            <h1 class="text-lg font-bold mt-3 text-pink-500">
                <?php echo e($product->nama); ?>

            </h1>

            <p class="text-pink-400 text-lg font-semibold">
                Rp <?php echo e(number_format($product->harga)); ?>

            </p>

            <p class="text-sm text-gray-600">
                Stock: <?php echo e($product->jumlah); ?>

            </p>

            <p class="mt-2 text-gray-500 text-sm line-clamp-2">
                <?php echo e($product->deskripsi); ?>

            </p>

            
            <div class="flex gap-2 mt-4">

                <form action="/cart/add/<?php echo e($product->id); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <button
                        class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 text-sm rounded-lg shadow transition">

                        Beli 💖

                    </button>
                </form>

                <?php if(Auth::user()->role == 'admin'): ?>

                <a href="/products/<?php echo e($product->id); ?>/edit"
                   class="bg-pink-300 hover:bg-pink-400 text-white px-3 py-1.5 text-sm rounded-lg shadow transition">
                    Edit
                </a>

                <form action="/products/<?php echo e($product->id); ?>"
                      method="POST">

                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>

                    <button
                        class="bg-pink-400 hover:bg-pink-500 text-white px-3 py-1.5 text-sm rounded-lg shadow transition">

                        Hapus

                    </button>

                </form>

                <?php endif; ?>

            </div>

        </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>

</div>

</body>
</html><?php /**PATH C:\Users\acer\tokoku\resources\views/products/index.blade.php ENDPATH**/ ?>