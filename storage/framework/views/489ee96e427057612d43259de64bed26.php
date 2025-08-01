

<?php $__env->startSection('content'); ?>
<h3>Daftar Produk</h3>
<a href="<?php echo e(route('produk.create')); ?>" class="btn btn-success mb-2">+ Tambah Produk</a>

<?php if(session('success')): ?>
<div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th><th>Jenis</th><th>Stok</th><th>Merk</th><th>Harga</th><th>Gambar</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $produks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($produk->nama); ?></td>
            <td><?php echo e($produk->jenis); ?></td>
            <td><?php echo e($produk->stok); ?></td>
            <td><?php echo e($produk->merk); ?></td>
            <td>Rp<?php echo e(number_format($produk->harga)); ?></td>
            <td>
                <?php if($produk->gambar): ?>
                    <img src="<?php echo e(asset('storage/' . $produk->gambar)); ?>" width="70">
                <?php endif; ?>
            </td>
            <td>
                <a href="<?php echo e(route('produk.edit', $produk->id)); ?>" class="btn btn-warning btn-sm">Edit</a>
                <form action="<?php echo e(route('produk.destroy', $produk->id)); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button onclick="return confirm('Hapus produk ini?')" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Semester 4\Pemrograman Web\daftar-produk\resources\views/produk/index.blade.php ENDPATH**/ ?>