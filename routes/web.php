<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffController;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    $recentAppointments = Appointment::with(['patient', 'staff'])->latest()->take(5)->get();
    $users = User::all();
    $patients = Patient::all();
    $appointments = Appointment::all();
    $monthlyAppointments = Appointment::selectRaw('MONTH(appointment_date) as month, COUNT(*) as total')
        ->whereYear('appointment_date', date('Y'))
        ->groupBy('month')
        ->pluck('total', 'month');

    $months = [];
    $totals = [];
    $monthlyPatients = Patient::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
    ->whereYear('created_at', date('Y'))
    ->groupBy('month')
    ->pluck('total', 'month');

$patientTotals = [];

for ($i = 1; $i <= 12; $i++) {
    $patientTotals[] = $monthlyPatients[$i] ?? 0;
}

    for ($i = 1; $i <= 12; $i++) {
        $months[] = date('M', mktime(0, 0, 0, $i, 1));
        $totals[] = $monthlyAppointments[$i] ?? 0;
    }

    return view('admin.dashboard', compact(
        'users',
        'patients',
        'appointments',
        'months',
        'patientTotals',
        'totals',
        'recentAppointments'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/viewStaff', [StaffController::class, 'viewStaff'])->name('viewStaff');
    Route::get('/createStaff', [StaffController::class, 'createStaff'])->name('createStaff');
    Route::post('/storeStaff', [StaffController::class, 'storeStaff'])->name('storeStaff');
    Route::delete('/deleteStaff/{user}', [StaffController::class, 'deleteStaff'])->name('deleteStaff');
    Route::get('/searchStaff', [StaffController::class, 'searchStaff'])->name('searchStaff');
    Route::put('/updateStaff/{user}', [StaffController::class, 'updateStaff'])->name('updateStaff');
    Route::get('/editStaff/{id}', [StaffController::class, 'editStaff'])->name('editStaff');
    Route::get('/showStaff/{id}', [StaffController::class, 'showStaff'])->name('showStaff');
    Route::get('/account/settings', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/createPatient', [PatientController::class, 'createP'])->name('createP');
    Route::post('/storePatient', [PatientController::class, 'storeP'])->name('storeP');
    Route::get('/viewPatient', [PatientController::class, 'viewP'])->name('viewP');
    Route::get('/searchP', [PatientController::class, 'searchP'])->name('searchP');
    Route::delete('/deleteP/{patient}', [PatientController::class, 'deleteP'])->name('deleteP');
    Route::get('/editP/{id}', [PatientController::class, 'editP'])->name('editP');
    Route::put('/updateP/{patient}', [PatientController::class, 'updateP'])->name('updateP');
    Route::get('/showP/{id}',[PatientController::class, 'showP'])->name('showP');
    Route::get('/createAppointment', [AppointmentController::class, 'createA'])->name('createA');
    Route::get('/viewAppointment', [AppointmentController::class, 'viewA'])->name('viewA');
    Route::post('/storeAppointment', [AppointmentController::class, 'storeA'])->name('storeA');
    Route::get('/serchAppointment', [AppointmentController::class, 'searchA'])->name('searchA');
    Route::get('/editAppointment/{id}', [AppointmentController::class, 'editA'])->name('editA');
    Route::delete('/deleteAppointment/{appointment}', [AppointmentController::class, 'deleteA'])->name('deleteA');
    Route::put('/updateAppointment/{appointment}', [AppointmentController::class, 'updateA'])->name('updateA');
    Route::get('/showAppointment/{id}', [AppointmentController::class, 'showA'])->name('showA');
    Route::get('/createMedicalRecords', [MedicalRecordController::class, 'createM'])->name('createM');
    Route::get('/viewMedicalRecords', [MedicalRecordController::class, 'viewM'])->name('viewM');
    Route::get('/showMedicalRecords/{id}', [MedicalRecordController::class, 'showM'])->name('showM');
    Route::get('/searchMedialRecords', [MedicalRecordController::class, 'searchM'])->name('searchM');
    Route::post('/storeMedicalRecords', [MedicalRecordController::class, 'storeM'])->name('storeM');
    Route::patch('/account/settings', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/account/settings', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
