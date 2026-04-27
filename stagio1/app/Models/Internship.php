<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Internship extends Model
{
    protected $fillable = ['application_id', 'validated_by_admin', 'validation_date'];

    public function application() {
        return $this->belongsTo(Application::class);
    }

    // تغيير من documents إلى convention (مفرد)
    public function convention() {
        return $this->hasOne(Convention::class);
    }
}