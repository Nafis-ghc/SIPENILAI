<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable {
    use Notifiable;

    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
        'school_id',
        'subject_id',
        'student_id',
        'parent_student_id',
        'email',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array {
        return [
            'password' => 'hashed',
        ];
    }

    public function school(): BelongsTo {
        return $this->belongsTo(School::class);
    }

    public function subject(): BelongsTo {
        return $this->belongsTo(Subject::class);
    }

    public function student(): BelongsTo {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function child(): BelongsTo {
        return $this->belongsTo(Student::class, 'parent_student_id');
    }

    public function assessments(): HasMany {
        return $this->hasMany(Assessment::class, 'teacher_id');
    }

    public function attitudes(): HasMany {
        return $this->hasMany(Attitude::class, 'teacher_id');
    }

    // Accessors for standardized Indonesian aliases
    public function getIdPenggunaAttribute(): int {
        return $this->id;
    }

    public function getIdGuruAttribute(): int {
        return $this->id;
    }

    public function getIdSekolahAttribute(): ?int {
        return $this->school_id;
    }

    public function getIdSiswaAttribute(): ?int {
        return $this->student_id;
    }

    public function getIdRoleAttribute(): int {
        return match ($this->role) {
            'yayasan' => 1,
            'kepala' => 2,
            'guru' => 3,
            'siswa' => 4,
            'wali' => 5,
            default => 0,
        };
    }

    public function getNamaRoleAttribute(): string {
        return match ($this->role) {
            'yayasan' => 'Admin Yayasan',
            'kepala' => 'Kepala Sekolah',
            'guru' => 'Guru',
            'siswa' => 'Siswa',
            'wali' => 'Wali Siswa',
            default => (string) $this->role,
        };
    }

    public function getGuruAttribute(): self {
        return $this;
    }

    public function getSiswaAttribute(): ?Student {
        return $this->student;
    }

    public function getWaliSiswaAttribute(): self {
        return $this;
    }

    public function getSiswaWaliAttribute(): ?Student {
        return $this->child;
    }

    // Role helper checks
    public function is($model): bool {
        if (is_string($model)) {
            return $this->role === $model;
        }
        return parent::is($model);
    }

    public function hasRole(string ...$roles): bool {
        return in_array($this->role, $roles, true);
    }

    public function isGuru(): bool {
        return $this->role === 'guru';
    }

    public function isKepala(): bool {
        return $this->role === 'kepala';
    }

    public function isYayasan(): bool {
        return $this->role === 'yayasan';
    }

    public function isSiswa(): bool {
        return $this->role === 'siswa';
    }

    public function isWali(): bool {
        return $this->role === 'wali';
    }

    /**
     * Get classes taught by this teacher
     */
    public function taughtClasses(): array {
        return Assessment::where('teacher_id', $this->id)
            ->pluck('class_name')
            ->unique()
            ->values()
            ->all();
    }
}
