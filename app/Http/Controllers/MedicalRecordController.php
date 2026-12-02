<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function createM(){
        $appointments = Appointment::all();
        return view('admin.medical_records.createM', compact('appointments') );
    }
    public function viewM(){
        $medicalRecords = MedicalRecord::all();
        return view('admin.medical_records.viewM', compact('medicalRecords'));
    }
 public function storeM(Request $request){
    $data = $request->validate([
       'appointment_id' => ['required', 'exists:appointments,id'],
        'diagnosis'=>['required', 'string'],
        'treatment'=>['required', 'string'],
        'notes'=>['nullable', 'string'],
    ]);
    MedicalRecord::create($data);
    return redirect()->route('viewM')->with('success', 'Medical Record created Successfully!');
 }
 public function showM($id){
    $medicalRecord = MedicalRecord::with(['appointment.staff', 'appointment.patient'])->findOrFail($id);
return view('admin.medical_records.showM', compact('medicalRecord'));
 }
 public function searchM(Request $request)
{
    $search = $request->search;

    $medicalRecords = MedicalRecord::whereHas('appointment', function ($query) use ($search) {
        $query->where('appointment_code', 'LIKE', '%' . $search . '%');
    })->get();

    return view('admin.medical_records.viewM', compact('medicalRecords'));
}
}
