<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login SIPENILAI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #172554, #2563eb);
            display: grid;
            place-items: center;
        }
        .box {
            max-width: 480px;
            width: 100%;
            border-radius: 24px;
        }
    </style>
</head>
<body>
<div class="card box p-4 shadow-lg">
    <div class="text-center mb-4">
        <div class="display-5">📚</div>
        <h2 class="fw-bold">SIPENILAI</h2>
        <p class="text-muted mb-0">Yayasan Al Fatah Gondang</p>
        <small class="text-secondary">SD · SMP · SMA · SMK</small>
    </div>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger py-2">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form method="post" action="<?php echo e(route('login.post')); ?>">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label fw-semibold">Username</label>
            <input class="form-control form-control-lg" name="username" value="<?php echo e(old('username')); ?>" placeholder="Masukkan username" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <input type="password" class="form-control form-control-lg" name="password" placeholder="Masukkan password" required>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button class="btn btn-primary btn-lg w-100 fw-bold">Masuk</button>
    </form>

    <div class="mt-4 pt-3 border-top small text-muted">
        <div class="fw-bold mb-1 text-dark">Akun Demo Pengujian:</div>
        <div><strong>Yayasan:</strong> <code>admin</code> / <code>admin123</code></div>
        <div><strong>Kepala Sekolah:</strong> <code>kepala</code> / <code>kepala123</code></div>
        <div><strong>Guru MTK:</strong> <code>guru_mtk</code> / <code>guru123</code></div>
        <div><strong>Guru B. Inggris:</strong> <code>guru_inggris</code> / <code>guru123</code></div>
        <div><strong>Guru B. Indo:</strong> <code>guru_indo</code> / <code>guru123</code></div>
        <div><strong>Siswa:</strong> <code>siswa1001</code> / <code>siswa123</code></div>
        <div><strong>Wali:</strong> <code>wali1001</code> / <code>wali123</code></div>
    </div>
</div>
</body>
</html>
<?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/auth/login.blade.php ENDPATH**/ ?>