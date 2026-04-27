<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    // إيقاف استخدام created_at و updated_at
    public $timestamps = false;

   protected $fillable = [
    'student_id',
    'offer_id',
    'status',
    'applied_at',
    'match_rate',
    'validation_date',
    'validated_by_admin',
    'rejection_reason',      // جديد
    'rejected_by_admin',     // جديد
    'rejected_at'            // جديد
];

// أضف هذه الـ casts أيضاً
protected $casts = [
    'rejected_by_admin' => 'boolean',
    'validated_by_admin' => 'boolean',
    'rejected_at' => 'datetime',
    'validation_date' => 'datetime',
];

    // تعبئة applied_at تلقائياً عند الإنشاء
    protected static function booted()
    {
        static::creating(function ($application) {
            $application->applied_at = now();
        });
    }

    // علاقة: الطلب ينتمي إلى طالب واحد
    public function student() {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    // علاقة: الطلب ينتمي إلى عرض تدريب واحد
    public function offer() {
        return $this->belongsTo(InternshipOffer::class, 'offer_id');
    }

    // ✅ أضف هذه العلاقة - الطلب له تدريب واحد (after admin validation)
    public function internship() {
        return $this->hasOne(Internship::class, 'application_id');
    }
}
