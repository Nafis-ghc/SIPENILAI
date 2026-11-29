<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentEnrollment extends Model {
    protected $fillable = [
        'student_id',
        'class_group_id',
        'academic_year_id',
        'semester_id',
        'status',
    ];

    public function student(): BelongsTo {
        return $this->belongsTo(Student::class);
    }

    public function classGroup(): BelongsTo {
        return $this->belongsTo(ClassGroup::class);
    }

    public function academicYear(): BelongsTo {
        return $this->belongsTo(AcademicYear::class);
    }

    public function semester(): BelongsTo {
        return $this->belongsTo(Semester::class);
    }
}
