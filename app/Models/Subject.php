<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
      protected $fillable = ['subject_name', 'teacher_name'];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
