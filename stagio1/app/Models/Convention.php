<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Convention extends Model {
    protected $table = 'convention';
    protected $fillable = ['internship_id', 'agreement_pdf', 'certificate_pdf', 'convention_data'];
    protected $casts = ['convention_data' => 'array'];
    public function internship() { return $this->belongsTo(Internship::class); }
}
