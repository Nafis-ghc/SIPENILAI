<?php $__env->startSection('content'); ?>


<div class="card p-3 mb-3">
    <form method="get" action="<?php echo e(route('gradebook')); ?>" class="row g-2 align-items-end">
        <?php if(!auth()->user()->school_id): ?>
        <div class="col-md-4">
            <label class="form-label mb-1 small fw-semibold">Jenjang / Sekolah</label>
            <select name="school_id" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Sekolah</option>
                <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($sch->id); ?>" <?php if(request('school_id') == $sch->id): echo 'selected'; endif; ?>>
                        <?php echo e($sch->name); ?> (<?php echo e($sch->level); ?>)
                    </option>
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
            <a href="<?php echo e(route('gradebook')); ?>" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>


<?php if(!$weightsValid): ?>
    <div class="alert alert-warning">
        ⚠️ Total bobot penilaian tidak sama dengan 100%! Silakan perbaiki di
        <a href="<?php echo e(route('weights.index')); ?>">Bobot Nilai</a>.
    </div>
<?php endif; ?>

<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-0">📊 Gradebook</h5>
            <small class="text-muted">
                Nilai dinormalkan ke skala 0–100 × bobot. KKM ditampilkan per sekolah.
            </small>
        </div>
        <?php if(count($rows) > 0): ?>
        <div class="d-flex gap-2 flex-wrap justify-content-end">
            <span class="badge bg-success">A ≥ 90</span>
            <span class="badge bg-primary">B ≥ 80</span>
            <span class="badge bg-warning text-dark">C ≥ 70</span>
            <span class="badge bg-danger">D &lt; 70</span>
        </div>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    <?php $__currentLoopData = $displayWeights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th class="text-center">
                            <?php echo e($type); ?><br>
                            <small class="text-muted"><?php echo e($w); ?>%</small>
                        </th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <th class="text-center">Nilai Akhir</th>
                    <th class="text-center">Predikat</th>
                    <th class="text-center">KKM</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $badgeColor = match($r['predikat']) {
                        'A' => 'success',
                        'B' => 'primary',
                        'C' => 'warning',
                        default => 'danger',
                    };
                    $textColor = $r['predikat'] === 'C' ? 'text-dark' : '';
                ?>
                <tr class="<?php echo e($r['is_remedial'] ? 'table-danger' : ''); ?>">
                    <td>
                        <strong><?php echo e($r['student']->name); ?></strong>
                    </td>
                    <td>
                        <span class="badge bg-dark"><?php echo e($r['student']->class_name); ?></span>
                    </td>
                    <?php $__currentLoopData = $displayWeights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td class="text-center">
                            <?php if(isset($r['averages'][$type])): ?>
                                <?php echo e(number_format($r['averages'][$type], 1)); ?>

                            <?php else: ?>
                                <span class="text-muted">–</span>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <td class="text-center">
                        <strong class="fs-6"><?php echo e(number_format($r['final'], 2)); ?></strong>
                        <?php if($r['weight_coverage'] < 100): ?>
                            <br><small class="text-muted">(<?php echo e($r['weight_coverage']); ?>% cakupan)</small>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-<?php echo e($badgeColor); ?> <?php echo e($textColor); ?> fs-6 px-3">
                            <?php echo e($r['predikat']); ?>

                        </span>
                    </td>
                    <td class="text-center text-muted small"><?php echo e(number_format($r['kkm'], 0)); ?></td>
                    <td class="text-center">
                        <?php if($r['is_remedial']): ?>
                            <span class="badge bg-danger">⚠ Remedial</span>
                        <?php else: ?>
                            <span class="badge bg-success">✓ Tuntas</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="<?php echo e(count($displayWeights) + 6); ?>" class="text-center text-muted py-5">
                        Tidak ada data siswa untuk filter yang dipilih.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if(count($rows) > 0): ?>
    <?php
        $totalFinal    = collect($rows)->sum('final');
        $countRows     = count($rows);
        $classAvg      = $countRows > 0 ? $totalFinal / $countRows : 0;
        $remedialCount = collect($rows)->where('is_remedial', true)->count();
        $tuntasCount   = $countRows - $remedialCount;
    ?>
    <div class="row g-3 mt-2 text-center">
        <div class="col-md-3">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Total Siswa</small>
                <span class="fs-5 fw-bold"><?php echo e($countRows); ?></span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-2 border rounded bg-light">
                <small class="text-muted d-block">Rata-rata Kelas</small>
                <span class="fs-5 fw-bold text-primary"><?php echo e(number_format($classAvg, 2)); ?></span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-2 border rounded bg-success bg-opacity-10">
                <small class="text-muted d-block">Tuntas</small>
                <span class="fs-5 fw-bold text-success"><?php echo e($tuntasCount); ?></span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-2 border rounded bg-danger bg-opacity-10">
                <small class="text-muted d-block">Perlu Remedial</small>
                <span class="fs-5 fw-bold text-danger"><?php echo e($remedialCount); ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/grades/index.blade.php ENDPATH**/ ?>