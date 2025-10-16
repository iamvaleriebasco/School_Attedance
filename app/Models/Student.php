<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
        protected $fillable = ['name', 'section', 'year_level'];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}

