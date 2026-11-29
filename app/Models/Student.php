<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model {
    protected $fillable = [
        'school_id',
        'nis',
        'nisn',
        'name',
        'gender',
        'class_name',
        'birth_place',
        'birth_date',
        'address',
        'parent_name',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function school(): BelongsTo {
        return $this->belongsTo(School::class);
    }

    public function user(): HasOne {
        return $this->hasOne(User::class, 'student_id');
    }

    public function parentUser(): HasOne {
        return $this->hasOne(User::class, 'parent_student_id');
    }

    public function scores(): HasMany {
        return $this->hasMany(Score::class);
    }

    public function attitudes(): HasMany {
        return $this->hasMany(Attitude::class);
    }

    public function enrollments(): HasMany {
        return $this->hasMany(StudentEnrollment::class);
    }

    // Accessors for Indonesian aliases
    public function getIdSiswaAttribute(): int {
        return $this->id;
    }

    public function getIdSekolahAttribute(): int {
        return $this->school_id;
    }

    public function getNamaAttribute(): string {
        return $this->name;
    }
}
