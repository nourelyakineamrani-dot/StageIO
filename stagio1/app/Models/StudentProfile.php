<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    use HasFactory;

    // تحديد الحقول التي يمكن ملؤها (Mass Assignment)
    protected $fillable = [
        'user_id',
        'university',
        'speciality',
        'level',
        'phone',
        'github_link',
        'portfolio_link',
        'cv_file'
    ];

    /**
     * علاقة الملف الشخصي بالمستخدم (كل ملف ينتمي لمستخدم واحد)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * علاقة الطالب بالمهارات (علاقة متعدد لمتعدد)
     */
    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'student_skill', 'student_id', 'skill_id');
    }

    /**
     * علاقة الطالب بطلبات التقديم (الطالب يمكنه التقديم على عدة عروض)
     */
    public function applications()
    {
        return $this->hasMany(Application::class, 'student_id');
    }

    // App\Models\StudentProfile.php
public function skill() {
    return $this->belongsToMany(Skill::class, 'student_skill', 'student_id', 'skill_id');
}
}
