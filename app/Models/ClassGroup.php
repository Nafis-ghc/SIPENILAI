<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassGroup extends Model {
    protected $fillable = [
        'school_id',
        'grade_level_id',
        'academic_year_id',
        'name',
        'homeroom_teacher_id',
    ];

    public function school(): BelongsTo {
        return $this->belongsTo(School::class);
    }

    public function gradeLevel(): BelongsTo {
        return $this->belongsTo(GradeLevel::class);
    }

    public function academicYear(): BelongsTo {
        return $this->belongsTo(AcademicYear::class);
    }

    public function homeroomTeacher(): BelongsTo {
        return $this->belongsTo(User::class, 'homeroom_teacher_id');
    }

    public function enrollments(): HasMany {
        return $this->hasMany(StudentEnrollment::class);
    }

    public function teacherAssignments(): HasMany {
        return $this->hasMany(TeacherAssignment::class);
    }
}
