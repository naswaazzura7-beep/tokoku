<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-pink-100">

<div class="max-w-3xl mx-auto p-6">

    <h1 class="text-3xl font-bold text-pink-600 mb-6 text-center">
        CHECKOUT
    </h1>

    <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div class="bg-white p-4 rounded-2xl shadow-md mb-4">

        <h1 class="text-lg font-bold text-pink-500">
            <?php echo e($item['nama']); ?>

        </h1>

        <p class="text-sm text-gray-600 mt-1">
            Harga: Rp <?php echo e(number_format($item['harga'])); ?>

        </p>

        <p class="text-sm text-gray-600">
            Jumlah: <?php echo e($item['qty']); ?>

        </p>

        <p class="text-pink-600 font-bold mt-2 text-sm">
            Total: Rp <?php echo e(number_format($item['total'])); ?>

        </p>

    </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <div class="bg-pink-500 text-white p-4 rounded-xl text-lg font-bold mt-6 text-center">

        Grand Total: Rp <?php echo e(number_format($grandTotal)); ?>


    </div>

    
    <form action="<?php echo e(url('/bayar')); ?>" method="POST" class="mt-5">
        <?php echo csrf_field(); ?>

        <button type="submit"
            class="w-full bg-pink-500 hover:bg-pink-600 text-white py-2 rounded-lg text-sm font-semibold shadow">

            Bayar Sekarang 💖

        </button>

    </form>

</div>

</body>
</html><?php /**PATH C:\Users\acer\tokoku\resources\views/cart/checkout.blade.php ENDPATH**/ ?>