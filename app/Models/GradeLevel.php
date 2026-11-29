<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GradeLevel extends Model {
    protected $fillable = ['school_id', 'code', 'name', 'level_order'];

    public function school(): BelongsTo {
        return $this->belongsTo(School::class);
    }

    public function classGroups(): HasMany {
        return $this->hasMany(ClassGroup::class);
    }
}
