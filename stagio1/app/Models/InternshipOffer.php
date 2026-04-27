<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternshipOffer extends Model
{
    protected $fillable = [
        'company_id', 'title', 'description', 'internship_type', 
        'wilaya', 'start_date', 'end_date', 'status'
    ];

   // أضف هذه الدالة داخل الموديل
public function company()
{
    return $this->belongsTo(CompanyProfile::class, 'company_id');
}
    public function skills() {
        return $this->belongsToMany(Skill::class, 'offer_skill', 'offer_id', 'skill_id');
    }

    public function applications() {
        return $this->hasMany(Application::class, 'offer_id');
    }

}
