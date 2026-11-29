<?php $__env->startSection('content'); ?>

<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['🏫', 'Unit Sekolah', 'schools', 'primary'],
        ['👨‍🎓', 'Siswa', 'students', 'success'],
        ['👩‍🏫', 'Guru', 'teachers', 'info'],
        ['📝', 'Penilaian', 'assessments', 'warning'],
        ['📄', 'Rapor Final', 'reports', 'dark'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $key, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md">
        <div class="card p-3 h-100 border-start border-4 border-<?php echo e($color); ?>">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small"><?php echo e($label); ?></div>
                    <div class="fs-2 fw-bold"><?php echo e($stats[$key] ?? 0); ?></div>
                </div>
                <div class="fs-2"><?php echo e($icon); ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php if($u->role === 'guru'): ?>
<div class="card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h6 class="fw-bold mb-0">📚 Penugasan Mengajar Aktif</h6>
            <small class="text-muted">
                Kelas dan mata pelajaran berdasarkan penugasan resmi Anda
                <?php if($activeSemester): ?>
                    (<?php echo e($activeSemester->academicYear?->name); ?> · Semester <?php echo e($activeSemester->name); ?>)
                <?php endif; ?>
            </small>
        </div>
        <a href="<?php echo e(route('assessments.create')); ?>" class="btn btn-sm btn-primary">+ Buat Penilaian Baru</a>
    </div>

    <?php if($assignments->isEmpty()): ?>
        <div class="alert alert-warning mb-0">
            Belum ada penugasan mengajar aktif pada periode ini. Hubungi Kepala Sekolah / Admin Unit untuk pemetaan rombel dan mata pelajaran.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Unit</th>
                        <th>Rombel</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center">Siswa Terdaftar</th>
                        <th class="text-center">Penilaian</th>
                        <th class="text-end">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <span class="badge bg-primary"><?php echo e($asg->school?->level ?? '-'); ?></span>
                            <span class="text-muted small ms-1"><?php echo e($asg->school?->name); ?></span>
                        </td>
                        <td>
                            <strong><?php echo e($asg->classGroup?->name ?? '-'); ?></strong>
                            <?php if($asg->classGroup?->gradeLevel): ?>
                                <small class="text-muted d-block"><?php echo e($asg->classGroup->gradeLevel->code); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?php echo e($asg->subject?->name ?? '-'); ?></strong>
                            <small class="text-muted d-block"><?php echo e($asg->subject?->code); ?></small>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle">
                                <?php echo e($asg->student_count); ?> Siswa
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-secondary"><?php echo e($asg->assessment_count); ?></span>
                        </td>
                        <td class="text-end">
                            <a href="<?php echo e(route('assessments.create', ['subject_id' => $asg->subject_id, 'class_name' => $asg->classGroup?->name])); ?>"
                               class="btn btn-sm btn-primary">+ Nilai</a>
                            <a href="<?php echo e(route('gradebook', ['class_name' => $asg->classGroup?->name])); ?>"
                               class="btn btn-sm btn-outline-primary">Gradebook</a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-3">📊 Status Workflow Penilaian</h6>
            <div class="row g-2 text-center">
                <div class="col-6 col-sm-3">
                    <div class="p-2 border rounded bg-light">
                        <small class="text-muted d-block">Draft</small>
                        <span class="fs-4 fw-bold text-secondary"><?php echo e($workflowCounts['draft']); ?></span>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="p-2 border rounded bg-warning bg-opacity-10">
                        <small class="text-muted d-block">Diajukan</small>
                        <span class="fs-4 fw-bold text-warning"><?php echo e($workflowCounts['submitted']); ?></span>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="p-2 border rounded bg-primary bg-opacity-10">
                        <small class="text-muted d-block">Disetujui</small>
                        <span class="fs-4 fw-bold text-primary"><?php echo e($workflowCounts['approved']); ?></span>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="p-2 border rounded bg-dark bg-opacity-10">
                        <small class="text-muted d-block">Dikunci</small>
                        <span class="fs-4 fw-bold text-dark"><?php echo e($workflowCounts['locked']); ?></span>
                    </div>
                </div>
            </div>
            <div class="mt-3 d-flex gap-2 flex-wrap">
                <a href="<?php echo e(route('assessments.index')); ?>" class="btn btn-sm btn-primary">Kelola Penilaian</a>
                <a href="<?php echo e(route('gradebook')); ?>" class="btn btn-sm btn-outline-primary">Buka Gradebook</a>
                <a href="<?php echo e(route('reports.index')); ?>" class="btn btn-sm btn-outline-success">Lihat Rapor</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-3">📋 Aktivitas Audit Terbaru</h6>
            <?php $__empty_1 = true; $__currentLoopData = $recentLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex justify-content-between align-items-center border-bottom py-2 small">
                    <div>
                        <span class="badge bg-secondary"><?php echo e($log->action); ?></span>
                        <span class="ms-1"><?php echo e($log->user?->name ?? 'System'); ?></span>
                    </div>
                    <span class="text-muted"><?php echo e($log->created_at->format('d/m H:i')); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted small mb-0">Belum ada aktivitas tercatat.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/dashboard/index.blade.php ENDPATH**/ ?>