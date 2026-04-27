<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    // ✅ تحديد اسم الجدول صراحة
    protected $table = 'admin';
    
    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'department',
        'position'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}