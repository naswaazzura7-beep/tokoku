<h1 style="color:#ff2d8a;">➕ Tambah Produk Admin</h1>

<form method="POST" action="/admin/products">
    @csrf

    <label>Nama Produk</label><br>
    <input name="nama" style="padding:8px; width:300px;"><br><br>

    <label>Harga</label><br>
    <input name="harga" type="number" style="padding:8px; width:300px;"><br><br>

    <button style="background:#ff2d8a; color:white; padding:10px 15px; border:none; border-radius:8px;">
        Simpan
    </button>
</form>