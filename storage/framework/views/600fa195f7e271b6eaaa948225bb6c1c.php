<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,.1); width: 340px; }
        h2 { margin-top: 0; text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px; border-bottom: 1px solid #ddd; }
        td:first-child { font-weight: bold; width: 80px; }
        .aksi { display: flex; gap: 10px; margin-top: 18px; }
        .aksi a, .aksi button { flex: 1; text-align: center; padding: 10px; background: #2c5aa0; color: #fff; border: 0; border-radius: 5px; text-decoration: none; cursor: pointer; font-size: 14px; }
        .aksi button { background: #c0392b; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Data dari Session</h2>
        <table>
            <tr><td>Nama</td><td><?php echo e($mahasiswa->nama); ?></td></tr>
            <tr><td>NIM</td><td><?php echo e($mahasiswa->nim); ?></td></tr>
        </table>
        <div class="aksi">
            <a href="<?php echo e(route('form')); ?>">Ubah Data</a>
            <form action="<?php echo e(route('hapus')); ?>" method="POST" style="flex:1; margin:0;">
                <?php echo csrf_field(); ?>
                <button type="submit" style="width:100%;">Hapus Session</button>
            </form>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\laravel-tp\resources\views/tampil.blade.php ENDPATH**/ ?>