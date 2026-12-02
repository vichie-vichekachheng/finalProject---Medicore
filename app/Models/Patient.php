<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model

{
    use HasFactory;
    protected $fillable = [
        'patient_code', 'patient_name', 'gender', 'date_of_birth', 'phone', 'address'
    ];
    public function appointment(){
        return $this->hasMany(Patient::class);
    }
    
}
