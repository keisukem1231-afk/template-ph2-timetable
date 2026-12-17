<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    // courses には created_at・updated_at がないので、自動で書き込ませない
    public $timestamps = false;

    public function entries(): HasMany
    {
        return $this->hasMany(TimetableEntry::class);
    }
}