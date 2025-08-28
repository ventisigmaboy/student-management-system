<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property Carbon $date_of_birth
 * @property int|null $course_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read string|null $formatted_date_of_birth
 * @property-read Course|null $course
 * @property-read \Illuminate\Database\Eloquent\Collection<Course> $courses
 * @property-read int|null $courses_count
 * @property-read \Illuminate\Database\Eloquent\Collection<Enrollment> $enrollments
 * @property-read int|null $enrollments_count
 */
class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name', 
        'email', 
        'phone', 
        'date_of_birth', 
        'course_id'
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_of_birth' => 'date',
    ];
    
    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = ['formatted_date_of_birth'];
    
    /**
     * Get all enrollments for the student.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Enrollment>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the student's primary course.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Course, Student>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
    
    /**
     * The courses that belong to the student.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<Course>
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(
            Course::class, 
            'enrollments', 
            'student_id', 
            'course_id'
        )->withPivot('enrollment_date')
         ->withTimestamps()
         ->orderBy('enrollment_date', 'desc');
    }
    
    /**
     * Get the student's formatted date of birth.
     *
     * @return string|null
     */
    public function getFormattedDateOfBirthAttribute(): ?string
    {
        return $this->date_of_birth ? $this->date_of_birth->format('F d, Y') : null;
    }
}
