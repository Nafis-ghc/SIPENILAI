 <?php $__env->startSection('content'); ?>
<?php if(in_array(auth()->user()->role,['yayasan','kepala'])): ?>
<div class="card p-4 mb-4">
    <h5>Tambah Guru</h5>
    <form method="post" action="<?php echo e(route('teachers.store')); ?>" class="row g-2 align-items-center">
        <?php echo csrf_field(); ?>
        <div class="col-md-3">
            <input class="form-control" name="name" placeholder="Nama guru" required>
        </div>
        <div class="col-md-3">
            <input class="form-control" name="username" placeholder="Username" required>
        </div>
        <div class="col-md-2">
            <select class="form-select" name="school_id" required>
                <?php $__currentLoopData = App\Models\School::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s->id); ?>" <?php if(auth()->user()->school_id == $s->id): ?> selected <?php endif; ?>><?php echo e($s->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="subject_id">
                <option value="">-- Pilih Mapel Ampu (Opsional) --</option>
                <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($sb->id); ?>"><?php echo e($sb->code); ?> - <?php echo e($sb->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-1">
            <button class="btn btn-primary w-100">Tambah</button>
        </div>
    </form>
</div>
<?php endif; ?>
<div class="card p-3">
    <h5>Data Guru</h5>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Username</th>
                <th>Sekolah</th>
                <th>Mata Pelajaran Ampu</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><strong><?php echo e($t->name); ?></strong></td>
                <td><code><?php echo e($t->username); ?></code></td>
                <td><?php echo e($t->school?->name ?? '-'); ?></td>
                <td>
                    <?php if($t->subject): ?>
                        <span class="badge bg-info text-dark"><?php echo e($t->subject->code); ?> - <?php echo e($t->subject->name); ?></span>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php echo e($teachers->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/teachers/index.blade.php ENDPATH**/ ?>