<?php $__env->startSection('content'); ?>

<div class="row g-3 mb-4">
    <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md">
        <div class="card p-3">
            <div class="text-muted text-capitalize small"><?php echo e($k); ?></div>
            <div class="fs-2 fw-bold"><?php echo e($v); ?></div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="card p-4">
    <h5 class="fw-bold mb-3">🏫 Monitoring Konsolidasi Unit Sekolah</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Sekolah</th>
                    <th>Jenjang</th>
                    <th class="text-center">KKM</th>
                    <th class="text-center">Jumlah Siswa</th>
                    <th class="text-center">Mapel</th>
                    <th class="text-center">Penilaian</th>
                    <th class="text-center">Dikunci</th>
                    <th class="text-center">Rapor Final</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $schools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><strong><?php echo e($s->name); ?></strong></td>
                    <td><span class="badge bg-primary"><?php echo e($s->level); ?></span></td>
                    <td class="text-center"><?php echo e(number_format($s->default_kkm ?? 70, 0)); ?></td>
                    <td class="text-center"><?php echo e($s->students_count); ?></td>
                    <td class="text-center"><?php echo e($s->subjects_count); ?></td>
                    <td class="text-center"><?php echo e($s->assessments_count); ?></td>
                    <td class="text-center"><?php echo e($s->locked_count); ?></td>
                    <td class="text-center"><?php echo e($s->reports_count); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/monitoring/index.blade.php ENDPATH**/ ?>