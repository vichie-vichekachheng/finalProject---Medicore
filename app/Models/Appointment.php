<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;
    protected $fillable = [
        'appointment_code','patient_id', 'staff_id', 'appointment_date', 'appointment_time', 'reason', 'status'
    ];
    public function patient(){
        return $this->belongsTo(Patient::class);
    }
    public function staff(){
        return $this->belongsTo(User::class);
    }
    use HasFactory;
    public function medicalRecord(){
        return $this->hasMany(MedicalRecord::class);
    }
}
