<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $table = 'company_profiles';
    
    protected $fillable = [
        'user_id', 
        'company_name', 
        'registration_number', 
        'description', 
        'website', 
        'location',
        'logo'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function offers()
    {
        return $this->hasMany(InternshipOffer::class, 'company_id');
    }
}