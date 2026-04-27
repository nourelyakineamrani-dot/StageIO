<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    // العلاقة مع ملف الطالب
    public function studentProfile() {
        return $this->hasOne(StudentProfile::class);
    }

    // العلاقة مع ملف الشركة
    public function companyProfile() {
        return $this->hasOne(CompanyProfile::class);
    }

    // العلاقة مع ملف الأدمن (إذا كان جدول admins موجود)
   // في User.php
public function adminProfile()
{
    // Laravel سيفهم تلقائياً العلاقة مع جدول admin
    return $this->hasOne(Admin::class, 'user_id');
}

    // دوال مساعدة للتحقق من الصلاحيات
    public function isAdmin() {
        return $this->role === 'admin';
    }

    public function isStudent() {
        return $this->role === 'student';
    }

    public function isCompany() {
        return $this->role === 'company';
    }
}
