<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    /* The attributes that are mass assignable. */
    protected $fillable = [
        'patient_code',
        'firstname',
        'lastname',
        'gender',
        'phone',
        'residence',
        'profession',
        'entry_type',
        'hospital_id'
    ];
}
