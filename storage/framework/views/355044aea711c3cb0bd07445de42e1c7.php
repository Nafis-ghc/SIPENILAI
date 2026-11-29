<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-0">📄 Laporan & Rapor Siswa</h5>
        <small class="text-muted">
            <?php if($activeSemester): ?>
                Periode Aktif: <?php echo e($activeSemester->academicYear?->name); ?> · Semester <?php echo e($activeSemester->name); ?>

            <?php endif; ?>
        </small>
    </div>
    <a class="btn btn-success" href="<?php echo e(route('reports.csv')); ?>">⬇ Export CSV</a>
</div>

<div class="card p-3 mb-3">
    <form method="get" action="<?php echo e(route('reports.index')); ?>" class="row g-2 align-items-end">
        <?php if(!auth()->user()->school_id): ?>
        <div class="col-md-4">
            <label class="form-label mb-1 small fw-semibold">Jenjang / Sekolah</label>
            <select name="school_id" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Sekolah</option>
                <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($sch->id); ?>" <?php if(request('school_id') == $sch->id): echo 'selected'; endif; ?>><?php echo e($sch->name); ?> (<?php echo e($sch->level); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <?php endif; ?>
        <div class="col-md-4">
            <label class="form-label mb-1 small fw-semibold">Kelas</label>
            <select name="class_name" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                <?php $__currentLoopData = $availableClasses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cls): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cls); ?>" <?php if(request('class_name') === $cls): echo 'selected'; endif; ?>><?php echo e($cls); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Filter</button>
            <a href="<?php echo e(route('reports.index')); ?>" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Sekolah</th>
                    <th>Kelas</th>
                    <th>Status Rapor</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $rc = $latestReports->get($s->id); ?>
                <tr>
                    <td><code><?php echo e($s->nis); ?></code></td>
                    <td><strong><?php echo e($s->name); ?></strong></td>
                    <td><?php echo e($s->school->name); ?></td>
                    <td><span class="badge bg-dark"><?php echo e($s->class_name); ?></span></td>
                    <td>
                        <?php if($rc): ?>
                            <span class="badge bg-success">✅ Final v<?php echo e($rc->version); ?></span>
                            <small class="text-muted d-block"><?php echo e($rc->finalized_at?->format('d/m/Y H:i')); ?></small>
                        <?php else: ?>
                            <span class="badge bg-secondary">Draft (Live Preview)</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?php echo e(route('reports.show', $s)); ?>" class="btn btn-sm btn-primary">
                            👁️ Preview / Cetak Rapor
                        </a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Tidak ada data siswa.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo e($students->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/reports/index.blade.php ENDPATH**/ ?>