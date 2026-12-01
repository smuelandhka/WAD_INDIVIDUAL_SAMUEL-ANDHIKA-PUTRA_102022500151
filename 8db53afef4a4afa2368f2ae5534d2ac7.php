<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengelolaan Event & Workshop</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>"/>
</head>
<body>

    <header class="navbar">
        <div class="logo">Sistem Pengelolaan Event & Workshop</div>

        <nav class="nav-links" style="display: flex; align-items: center; gap: 15px;">
            <a href="<?php echo e(route('peserta.index')); ?>" class="active">Daftar Peserta</a>
            <a href="<?php echo e(route('peserta.create')); ?>">Tambah Peserta</a>

            <span style="color: white; font-weight: bold;">
                <?php echo e(auth()->user()->name); ?> (<?php echo e(ucfirst(auth()->user()->role)); ?>)
            </span>

            <form action="<?php echo e(route('logout')); ?>" method="POST" style="display: inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 14px;">
                    Logout
                </button>
            </form>
        </nav>
    </header>

    <main class="container">
        <div class="header-section">
            <h2>Manajemen Data Peserta</h2>

            <a href="<?php echo e(route('peserta.create')); ?>" class="btn btn-primary">
                + Tambah Peserta Baru
            </a>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success" style="margin-bottom: 15px; padding: 10px; background: #d4edda; color: #155724; border-radius: 5px;">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <table class="data-table">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>PROFIL PESERTA (NAMA)</th>
                    <th>ASAL INSTANSI / KAMPUS</th>
                    <th>NOMOR KONTAK</th>
                    <th>EMAIL AKTIF</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $peserta; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td><?php echo e($item->nama_lengkap); ?></td>
                        <td><?php echo e($item->instansi); ?></td>
                        <td><?php echo e($item->nomor_kontak); ?></td>
                        <td><?php echo e($item->email); ?></td>
                        <td>
                            <a href="<?php echo e(route('peserta.edit', $item->id)); ?>" class="btn btn-small">
                                Edit
                            </a>

                            <?php if(auth()->user()->role === 'admin'): ?>
                                <form action="<?php echo e(route('peserta.destroy', $item->id)); ?>"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>

                                    <button type="submit" class="btn btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" align="center">Belum ada data peserta.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <div class="footer-content">
            <p><strong>Nama:</strong> Samuel Andhika Putra Tirtasoekatja</p>
            <p><strong>NIM:</strong> 102022500151</p>
            <p><strong>Kelas:</strong> SI-49-06</p>
            <p><strong>Kelompok:</strong> Kelompok 8</p>
            <p><strong>Modul:</strong> Modul Peserta & Biodata (Individu D)</p>
        </div>
    </footer>

</body>
</html><?php /**PATH C:\xampp\htdocs\WAD_Samuel\crud-peserta\resources\views/peserta/index.blade.php ENDPATH**/ ?>