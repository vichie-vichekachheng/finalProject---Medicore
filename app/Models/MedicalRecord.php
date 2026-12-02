<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $fillable=[
        'patient_id', 'staff_id', 'appointment_id', 'diagnosis', 'treatment', 'notes'
    ];
    public function patient(){
        return $this->belongsTo(Patient::class);
    }
    public function appointment(){
        return $this->belongsTo(Appointment::class);
    }
    public function staff(){
        return $this->belongsTo(User::class);
    }
}
