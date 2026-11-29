 <?php $__env->startSection('content'); ?>
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Buat Penilaian Baru</h5>
        <a href="<?php echo e(route('assessments.index')); ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <form method="post" action="<?php echo e(route('assessments.store')); ?>">
        <?php echo csrf_field(); ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Mata Pelajaran</label>
                <select class="form-select" name="subject_id" id="subjectSelect" required onchange="updateClassOptions()">
                    <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>" data-school-id="<?php echo e($s->school_id); ?>" <?php if(($selectedSubjectId ?? auth()->user()->subject_id) == $s->id): ?> selected <?php endif; ?>>
                            <?php if($s->school): ?>[<?php echo e($s->school->level); ?>] <?php endif; ?><?php echo e($s->code); ?> - <?php echo e($s->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php if(auth()->user()->role === 'guru' && auth()->user()->subject): ?>
                    <small class="text-muted">Mata pelajaran yang Anda ampu: <strong><?php echo e(auth()->user()->subject->name); ?></strong></small>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Judul Penilaian</label>
                <input name="title" class="form-control" placeholder="Contoh: Ulangan Harian 1, PTS Semester 1" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Jenis Penilaian</label>
                <select name="type" class="form-select" required>
                    <?php $__currentLoopData = ['Tugas','Kuis','Ulangan','PTS','PAS/SAS','Praktik','Proyek','Portofolio']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($x); ?>"><?php echo e($x); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="category" class="form-select" required>
                    <option value="Formatif">Formatif</option>
                    <option value="Sumatif">Sumatif</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kelas</label>
                <select name="class_name" id="classSelect" class="form-select" required></select>
                <small class="text-muted">Pilih kelas siswa yang akan dinilai</small>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal</label>
                <input type="date" name="date" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Nilai Maksimal</label>
                <input type="number" name="max_score" class="form-control" value="100" min="1" max="1000" required>
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-primary px-4">💾 Simpan & Mulai Isi Nilai</button>
            <a href="<?php echo e(route('assessments.index')); ?>" class="btn btn-outline-secondary ms-2">Batal</a>
        </div>
    </form>
</div>

<script>
const classesBySchool = <?php echo json_encode($classesBySchool, 15, 512) ?>;
const preselectedClass = <?php echo json_encode($selectedClassName ?? null, 15, 512) ?>;
function updateClassOptions() {
    const subjectSelect = document.getElementById('subjectSelect');
    const classSelect = document.getElementById('classSelect');
    const selectedOption = subjectSelect.options[subjectSelect.selectedIndex];
    const schoolId = selectedOption ? selectedOption.getAttribute('data-school-id') : null;
    const classes = (schoolId && classesBySchool[schoolId]) ? classesBySchool[schoolId] : [];

    classSelect.innerHTML = '';
    if (classes.length === 0) {
        const opt = document.createElement('option');
        opt.value = '';
        opt.textContent = '-- Belum ada siswa di sekolah ini --';
        classSelect.appendChild(opt);
    } else {
        classes.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c;
            opt.textContent = c;
            if (preselectedClass && preselectedClass === c) opt.selected = true;
            classSelect.appendChild(opt);
        });
    }
}
document.addEventListener('DOMContentLoaded', updateClassOptions);
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/salvator/Documents/penilaian/SIPENILAI/resources/views/assessments/form.blade.php ENDPATH**/ ?>