<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?php echo e($title ?? 'SIPENILAI'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; }
        .sidebar { min-height: 100vh; background: #172554; }
        .sidebar a { color: #dbeafe; text-decoration: none; display: block; padding: 10px 14px; border-radius: 10px; margin: 3px 0; font-size: 0.95rem; }
        .sidebar a:hover { background: #1e3a8a; }
        .brand { font-weight: 800; color: white; }
        .card { border: 0; box-shadow: 0 4px 18px #0f172a12; }
        .table { vertical-align: middle; }
        .badge-role { text-transform: uppercase; font-size: 0.75rem; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 sidebar p-3">
            <div class="brand fs-5 mb-4">
                📚 SIPENILAI<br>
                <small class="fw-normal">Yayasan Takhasus</small>
            </div>

            <?php if(in_array(auth()->user()->role, ['yayasan', 'kepala', 'guru'])): ?>
                <a href="<?php echo e(route('dashboard')); ?>">🏠 Dashboard</a>
                <a href="<?php echo e(route('students.index')); ?>">👨‍🎓 Data Siswa</a>
                <a href="<?php echo e(route('teachers.index')); ?>">👩‍🏫 Data Guru</a>
                <a href="<?php echo e(route('subjects.index')); ?>">📘 Mata Pelajaran</a>
                <a href="<?php echo e(route('assessments.index')); ?>">📝 Penilaian</a>
                <a href="<?php echo e(route('gradebook')); ?>">📊 Gradebook</a>
                <a href="<?php echo e(route('attitudes.index')); ?>">⭐ Sikap/Karakter</a>
                <a href="<?php echo e(route('weights.index')); ?>">⚖️ Bobot Nilai</a>
                <a href="<?php echo e(route('period_locks.index')); ?>">🔒 Kunci Periode</a>
                <a href="<?php echo e(route('reports.index')); ?>">📄 Laporan</a>
                <a href="<?php echo e(route('audit.index')); ?>">🔍 Audit Data</a>
            <?php elseif(auth()->user()->role === 'siswa'): ?>
                <a href="<?php echo e(route('student.portal')); ?>">🏠 Dashboard Siswa</a>
                <a href="<?php echo e(route('student.portal')); ?>">📊 Nilai Saya</a>
            <?php elseif(auth()->user()->role === 'wali'): ?>
                <a href="<?php echo e(route('parent.portal')); ?>">🏠 Dashboard Wali</a>
                <a href="<?php echo e(route('parent.portal')); ?>">👨‍👩‍👧 Nilai Anak</a>
            <?php endif; ?>

            <?php if(auth()->user()->role === 'yayasan'): ?>
                <a href="<?php echo e(route('monitoring')); ?>">🏫 Monitoring Yayasan</a>
            <?php endif; ?>

            <form action="<?php echo e(route('logout')); ?>" method="post" class="mt-4">
                <?php echo csrf_field(); ?>
                <button class="btn btn-outline-light w-100">Keluar</button>
            </form>
        </aside>

        <main class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1"><?php echo e($heading ?? 'SIPENILAI'); ?></h4>
                    <small class="text-muted">
                        <strong><?php echo e(auth()->user()->name); ?></strong> · 
                        <span class="badge bg-primary badge-role"><?php echo e(auth()->user()->role); ?></span>
                        <?php if(auth()->user()->subject): ?>
                            · <span class="badge bg-info text-dark"><?php echo e(auth()->user()->subject->name); ?></span>
                        <?php endif; ?>
                        <?php if(auth()->user()->school): ?>
                            · <span><?php echo e(auth()->user()->school->name); ?></span>
                        <?php endif; ?>
                        <?php if(isset($activeSemester) && $activeSemester): ?>
                            · <span class="badge bg-secondary"><?php echo e($activeSemester->academicYear?->name); ?> · Semester <?php echo e($activeSemester->name); ?></span>
                        <?php endif; ?>
                    </small>
                </div>
            </div>

            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($e); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php echo e($slot ?? ''); ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/layouts/app.blade.php ENDPATH**/ ?>