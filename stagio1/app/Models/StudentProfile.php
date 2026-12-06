<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'university',
        'speciality',
        'level',
        'phone',
        'github_link',
        'portfolio_link',
        'cv_file',
        'projects'  // Add this line
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'student_skill', 'student_id', 'skill_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'student_id');
    }

    public function skill() {
        return $this->belongsToMany(Skill::class, 'student_skill', 'student_id', 'skill_id');
    }
}
