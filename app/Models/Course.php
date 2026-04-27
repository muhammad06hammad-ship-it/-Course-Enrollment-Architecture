<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'instructor', 'credits'];

    // Many-to-Many: course ke saare students
    public function students()
    {
        return $this->belongsToMany(Student::class);
    }
}
