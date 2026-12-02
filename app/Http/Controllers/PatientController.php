<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function createP(){
        return view('admin.patients.createP');
    }
    public function storeP(Request $request){
    $data = $request->validate([
        'patient_name' => ['required', 'string', 'max:100'],
        'gender' => ['required', 'in:Male,Female'],
        'date_of_birth' => ['nullable', 'date', 'before:today'],
        'phone' => ['required', 'string'],
        'address' => ['nullable', 'string']
    ]);
    $data['patient_code'] = 'PT-' . strtoupper(uniqid());
    Patient::create($data);
   return redirect()->route('viewP')->with('success', 'Patient added successfully.');
}
    public function viewP(){
        $patients = Patient::paginate(10);
        return view('admin.patients.viewP', compact('patients'));
    }
public function updateP(Request $request, Patient $patient)
{
    $data = $request->validate([
        'patient_name' => ['required', 'string', 'max:100'],
        'gender' => ['required', 'in:Male,Female'],
        'date_of_birth' => ['nullable', 'date', 'before:today'],
        'phone' => ['required', 'string'],
        'address' => ['nullable', 'string']
    ]);

    $patient->update($data);

    return redirect()->route('viewP')
        ->with('success', 'Patient information updated successfully!');
}    public function searchP(Request $request, Patient $patients){
        $patients  = Patient::where('patient_code', 'LIKE', '%'. $request->search. '%')->orWhere('patient_name', 'LIKE', '%'.$request->search.'%')->paginate(10);
         return view('admin.patients.viewP', compact('patients'));
    }
    public function deleteP(Patient $patient){
        $patient ->delete();
        return redirect()->route('viewP')->with('success', 'Patient deleted Successfully!');
    }
    public function editP($id){
        $patient = Patient::findOrFail($id);
        return view('admin.patients.editP', compact('patient'));
    }
    public function showP($id){
        $patient = Patient::findOrFail($id);
        return view('admin.patients.showP', compact('patient'));
    }
}
