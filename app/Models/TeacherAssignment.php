<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherAssignment extends Model {
    protected $fillable = [
        'teacher_id',
        'school_id',
        'subject_id',
        'class_group_id',
        'academic_year_id',
        'semester_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function teacher(): BelongsTo {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function school(): BelongsTo {
        return $this->belongsTo(School::class);
    }

    public function subject(): BelongsTo {
        return $this->belongsTo(Subject::class);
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
