<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function createA(){
        $patients = Patient::all();
        $staffs = User::all();
        return view('admin.appointments.createA', compact('patients', 'staffs'));
    }
    public function storeA(Request $request)
{
    $data = $request->validate([
        'patient_id' => ['required', 'exists:patients,id'],
        'staff_id' => ['required', 'exists:users,id'],
        'appointment_date' => ['required', 'date'],
        'appointment_time' => ['required', 'date_format:H:i'],
        'reason' => ['required', 'string'],
        'status' => ['required', 'in:Pending,Confirmed,Completed,Cancelled'],
    ]);

    $data['appointment_code'] = 'APT-' . strtoupper(uniqid());

    Appointment::create($data);

    return redirect()->route('viewA')
        ->with('success', 'Appointment created successfully!');
}
    public function viewA(){
        $appointments = Appointment::paginate(10);
        return view('admin.appointments.viewA', compact('appointments'));
    }
    public function searchA(Request $request)
{
    $search = $request->search;

    $appointments = Appointment::with(['patient', 'staff'])
        ->whereHas('patient', function ($query) use ($search) {
            $query->where('patient_name', 'LIKE', "%{$search}%")
                  ->orWhere('patient_code', 'LIKE', "%{$search}%");
        })
        ->orWhereHas('staff', function ($query) use ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        })
        ->orWhere('reason', 'LIKE', "%{$search}%")
        ->orWhere('status', 'LIKE', "%{$search}%")
        ->paginate(10);

    return view('admin.appointments.viewA', compact('appointments'));
}
public function editA($id){
$appointment = Appointment::with(['patient', 'staff'])->findOrFail($id);
$patients = Patient::all();
$staffs = User::whereIn('position', ['Nurse', 'Doctor', 'Pharmacist'])->get();
return view('admin.appointments.editA',compact('appointment', 'patients', 'staffs'));
}
public function updateA(Request $request, Appointment $appointment){
    $data = $request->validate([
        'patient_id'=> ['required'],
        'staff_id'=> 'required',
        'appointment_date'=> ['required', 'date'],
        'appointment_time'=> ['required'],
        'reason'=>['required', 'string'],
        'status'=> ['nullable'],
        ]);
    $appointment ->update($data);
    return redirect()->route('viewA')->with('success', 'Appointment updated Successfully!');
}
public function deleteA(Appointment $appointment){
    $appointment->delete();
    return redirect()->route('viewA')->with('success', 'Appointment deleted Successfully!');
}
public function showA($id){
    $appointment = Appointment::with(['patient', 'staff'])->findOrFail($id);
    return view('admin.appointments.showA', compact('appointment'));
}
}
