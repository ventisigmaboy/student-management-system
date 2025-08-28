<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $course_code
 * @property string $course_name
 * @property string|null $description
 * @property int $credit_hours
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Course extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'course_code',
        'course_name',
        'description',
        'credit_hours',
    ];

    /**
     * The students that belong to the course.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<Student>
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(
            Student::class,
            'enrollments',
            'course_id',
            'student_id'
        )->withPivot('enrollment_date')
            ->withTimestamps()
            ->orderBy('enrollment_date', 'desc');
    }

    /**
     * Get all enrollments for the course.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Enrollment>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the formatted course name with code.
     *
     * @return string
     */
    public function getFormattedNameAttribute(): string
    {
        return "{$this->course_code} - {$this->course_name}";
    }
}
