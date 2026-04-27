<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = ['name'];

    public function students() {
        return $this->belongsToMany(StudentProfile::class, 'student_skill', 'skill_id', 'student_id');
    }

    public function offers() {
        return $this->belongsToMany(InternshipOffer::class, 'offer_skill', 'skill_id', 'offer_id');
    }
}
