<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,.1); width: 340px; }
        h2 { margin-top: 0; text-align: center; }
        label { display: block; margin: 12px 0 4px; font-weight: bold; }
        input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #bbb; border-radius: 5px; }
        button { margin-top: 18px; width: 100%; padding: 10px; background: #2c5aa0; color: #fff; border: 0; border-radius: 5px; cursor: pointer; }
        button:hover { background: #1f4075; }
        .error { color: #c0392b; font-size: 13px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Input Data Mahasiswa</h2>
        <form action="<?php echo e(route('simpan')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="<?php echo e(old('nama')); ?>">
            <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <label for="nim">NIM</label>
            <input type="text" id="nim" name="nim" value="<?php echo e(old('nim')); ?>">
            <?php $__errorArgs = ['nim'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\laravel-tp\resources\views/form.blade.php ENDPATH**/ ?>