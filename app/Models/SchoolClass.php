<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'name',
        'description'
    ];

    public function students()
    {
        return $this->belongsToMany(
            Student::class,
            'student_classes',
            'class_id',
            'student_id'
        );
    }

    public function subjects()
    {
        return $this->hasMany(TeacherClassSubject::class);

    }
}
