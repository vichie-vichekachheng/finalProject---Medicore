@extends('layouts.app')

@section('page-title', 'Medical Record Details')

@section('showM')

<div class="w-full p-6 lg:p-8 bg-gray-50 min-h-screen">

    <div class="w-full space-y-6">
        <a href="{{ route('viewM') }}"
            class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-teal-600 transition">
            <i class="bi bi-arrow-left"></i>
            Back to Medical Records
        </a>
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-teal-100 text-teal-700 rounded-xl flex items-center justify-center">
                <i class="bi bi-file-medical-fill text-2xl"></i>
            </div>

            <div>
                <h1 class="text-2xl font-bold text-gray-800">Medical Record Details</h1>
                <p class="text-sm text-gray-500">View complete patient diagnosis and treatment information.</p>
            </div>
        </div>

        <!-- Record Information -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Record Information</h2>
                    <p class="text-sm text-gray-500 mt-1">Medical record details and appointment information.</p>
                </div>

                <span class="px-3 py-1.5 rounded-lg bg-teal-50 text-teal-700 text-xs font-semibold">
                    Medical Record #{{ $medicalRecord->id }}
                </span>
            </div>

            <div class="p-6 space-y-8">

                <!-- Appointment Information -->
                <div>
                    <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="bi bi-calendar-check text-teal-600"></i>
                        Appointment Information
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                        <div>
                            <p class="text-xs text-gray-400 mb-1">Appointment Code</p>
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $medicalRecord->appointment->appointment_code }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400 mb-1">Appointment Date</p>
                            <p class="text-sm font-semibold text-gray-800">
                                {{ \Carbon\Carbon::parse($medicalRecord->appointment->appointment_date)->format('d M Y') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400 mb-1">Appointment Time</p>
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $medicalRecord->appointment->appointment_time }}
                            </p>
                        </div>

                    </div>
                </div>

                <hr class="border-gray-100">

                <!-- Patient and Staff Information -->
                <div>
                    <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="bi bi-people text-teal-600"></i>
                        Patient & Doctor Information
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Patient -->
                        <div class="bg-gray-50 rounded-xl p-5">
                            <div class="flex items-center gap-2 mb-4">
                                <i class="bi bi-person-circle text-teal-600 text-lg"></i>
                                <h4 class="text-sm font-semibold text-gray-800">Patient Information</h4>
                            </div>

                            <div class="space-y-3">

                                <div>
                                    <p class="text-xs text-gray-400">Patient Code</p>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $medicalRecord->appointment->patient->patient_code }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-400">Patient Name</p>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $medicalRecord->appointment->patient->patient_name }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-400">Gender</p>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $medicalRecord->appointment->patient->gender }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-400">Phone Number</p>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $medicalRecord->appointment->patient->phone }}
                                    </p>
                                </div>

                            </div>
                        </div>

                        <!-- Doctor / Staff -->
                        <div class="bg-gray-50 rounded-xl p-5">
                            <div class="flex items-center gap-2 mb-4">
                                <i class="bi bi-person-badge text-teal-600 text-lg"></i>
                                <h4 class="text-sm font-semibold text-gray-800">Doctor / Staff Information</h4>
                            </div>

                            <div class="space-y-3">

                                <div>
                                    <p class="text-xs text-gray-400">Staff Name</p>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $medicalRecord->appointment->staff->name }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-400">Email Address</p>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $medicalRecord->appointment->staff->email }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-400">Position</p>
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $medicalRecord->appointment->staff->position }}
                                    </p>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

                <hr class="border-gray-100">

                <!-- Diagnosis -->
                <div>
                    <h3 class="text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                        <i class="bi bi-clipboard2-pulse text-teal-600"></i>
                        Diagnosis
                    </h3>

                    <div class="bg-teal-50 border border-teal-100 rounded-xl p-5">
                        <p class="text-sm text-gray-700 leading-7 whitespace-pre-line">
                            {{ $medicalRecord->diagnosis }}
                        </p>
                    </div>
                </div>

                <!-- Treatment -->
                <div>
                    <h3 class="text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                        <i class="bi bi-capsule text-teal-600"></i>
                        Treatment
                    </h3>

                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-5">
                        <p class="text-sm text-gray-700 leading-7 whitespace-pre-line">
                            {{ $medicalRecord->treatment }}
                        </p>
                    </div>
                </div>

                <!-- Additional Notes -->
                <div>
                    <h3 class="text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                        <i class="bi bi-journal-text text-teal-600"></i>
                        Additional Notes
                    </h3>

                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-5">
                        <p class="text-sm text-gray-700 leading-7 whitespace-pre-line">
                            {{ $medicalRecord->notes ?: 'No additional notes provided.' }}
                        </p>
                    </div>
                </div>

                <!-- Created Date -->
                <div class="flex items-center gap-2 text-xs text-gray-400 pt-2">
                    <i class="bi bi-clock"></i>
                    Created on {{ $medicalRecord->created_at->format('d M Y, h:i A') }}
                </div>

            </div>
        </div>

    </div>
</div>

@endsection