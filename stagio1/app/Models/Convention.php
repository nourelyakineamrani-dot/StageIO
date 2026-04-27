<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Convention extends Model
{
    protected $table = 'convention';
    
    protected $fillable = ['internship_id', 'agreement_pdf', 'certificate_pdf'];

    public function internship() {
        return $this->belongsTo(Internship::class);
    }
}
