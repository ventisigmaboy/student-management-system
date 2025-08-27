<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    // Define which attributes are mass assignable
    protected $fillable = [
    'course_code',
    'course_name',
    'description',
    'credit_hours',  // Add credit_hours here
];
public function students()
{
    return $this->belongsToMany(Student::class, 'enrollments', 'course_id', 'student_id')->withPivot('enrollment_date');
}

public function enrollments()
{
    return $this->hasMany(Enrollment::class);
}

}