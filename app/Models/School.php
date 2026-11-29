<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model {
    protected $fillable = ['name', 'level', 'address', 'default_kkm'];

    protected $casts = ['default_kkm' => 'float'];

    public function students(): HasMany {
        return $this->hasMany(Student::class);
    }

    public function teachers(): HasMany {
        return $this->hasMany(User::class);
    }

    public function subjects(): HasMany {
        return $this->hasMany(Subject::class);
    }

    public function weights(): HasMany {
        return $this->hasMany(Weight::class);
    }
}