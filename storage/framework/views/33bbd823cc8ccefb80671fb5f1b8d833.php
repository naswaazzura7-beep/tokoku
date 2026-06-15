<nav class="bg-pink-500 p-4 shadow">

    <div class="flex justify-between items-center">

        <!-- MENU KIRI -->
        <div class="flex gap-4 items-center">

            <a href="/dashboard"
               class="text-white font-bold">
               Dashboard
            </a>

            <a href="/products"
               class="text-white font-bold">
               Produk
            </a>

            <a href="/cart"
               class="text-white font-bold">
               Keranjang 🛒
            </a>

        </div>

        <!-- LOGOUT -->
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>

            <button type="submit"
                class="bg-white text-pink-500 px-3 py-1 rounded font-bold">
                Log Out
            </button>
        </form>

    </div>

</nav>
<?php /**PATH C:\Users\acer\tokoku\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>