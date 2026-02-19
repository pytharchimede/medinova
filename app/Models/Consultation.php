<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'hospital_id',
        'patient_id',
        'doctor_id',
        'symptom',
        'organ_system',
        'exam_summary',
        'ai_syndrome',
        'diagnosis',
        'treatment',
    ];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
