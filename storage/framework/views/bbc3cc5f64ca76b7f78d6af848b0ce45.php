<div class="mb-2">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control" value="<?php echo e(old('nama', $produk->nama ?? '')); ?>">
</div>
<div class="mb-2">
    <label>Jenis</label>
    <input type="text" name="jenis" class="form-control" value="<?php echo e(old('jenis', $produk->jenis ?? '')); ?>">
</div>
<div class="mb-2">
    <label>Stok</label>
    <input type="number" name="stok" class="form-control" value="<?php echo e(old('stok', $produk->stok ?? '')); ?>">
</div>
<div class="mb-2">
    <label>Merk</label>
    <input type="text" name="merk" class="form-control" value="<?php echo e(old('merk', $produk->merk ?? '')); ?>">
</div>
<div class="mb-2">
    <label>Harga</label>
    <input type="number" name="harga" class="form-control" value="<?php echo e(old('harga', $produk->harga ?? '')); ?>">
</div>
<div class="mb-2">
    <label>Gambar</label>
    <input type="file" name="gambar" class="form-control">
    <?php if(isset($produk) && $produk->gambar): ?>
        <img src="<?php echo e(asset('storage/' . $produk->gambar)); ?>" width="80" class="mt-2">
    <?php endif; ?>
</div>
<div class="mb-2">
    <label>Deskripsi</label>
    <textarea name="deskripsi" class="form-control"><?php echo e(old('deskripsi', $produk->deskripsi ?? '')); ?></textarea>
</div>
<?php /**PATH D:\Semester 4\Pemrograman Web\daftar-produk\resources\views/produk/form.blade.php ENDPATH**/ ?>