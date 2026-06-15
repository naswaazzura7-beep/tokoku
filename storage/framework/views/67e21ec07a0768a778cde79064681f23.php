<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

<div class="p-6 bg-pink-50 min-h-screen">

    <div class="max-w-md mx-auto bg-white p-6 rounded-2xl shadow">

        <h1 class="text-2xl font-bold text-pink-500 mb-5">
            Tambah Produk 💖
        </h1>

        <form method="POST" action="/products">

            <?php echo csrf_field(); ?>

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

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\acer\tokoku\resources\views/products/create.blade.php ENDPATH**/ ?>