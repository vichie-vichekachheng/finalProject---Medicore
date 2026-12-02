
@extends('layouts.app')

@section('page-title', 'Appointment Details')

@section('showA')

<div class="max-w-5xl mx-auto space-y-6">

    <!-- Back Button -->
    <a href="{{ route('viewA') }}"
        class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-[#087E8B] transition">
        <i class="bi bi-arrow-left"></i>
        Back to Appointment List
    </a>

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-[#123047]">Appointment Details</h2>
            <p class="text-sm text-gray-500 mt-1">View complete appointment information.</p>
        </div>

        <a href="{{ route('editA', $appointment->id) }}"
            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#087E8B] text-white text-sm font-semibold rounded-xl hover:bg-[#066873] transition">
            <i class="bi bi-pencil-square"></i>
            Edit Appointment
        </a>
    </div>

    <!-- Appointment Information -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="bg-gradient-to-r from-[#123047] to-[#087E8B] px-6 py-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/15 flex items-center justify-center text-white text-2xl">
                    <i class="bi bi-calendar2-check"></i>
                </div>

                <div>
                    <h3 class="text-white text-lg font-bold">Appointment #{{ $appointment->id }}</h3>
                    <p class="text-white/70 text-sm">MediCore Appointment Record</p>
                </div>
            </div>
        </div>

        <div class="p-6 space-y-7">

            <!-- Patient Information -->
            <div>
                <h4 class="text-sm font-bold text-[#087E8B] uppercase tracking-wider mb-4">
                    <i class="bi bi-person-circle mr-2"></i>Patient Information
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <p class="text-xs text-gray-400 mb-1">Patient Name</p>
                        <p class="font-semibold text-[#123047]">
                            {{ $appointment->patient->patient_name ?? 'Unknown Patient' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400 mb-1">Patient Code</p>
                        <p class="font-semibold text-[#123047]">
                            {{ $appointment->patient->patient_code ?? 'N/A' }}
                        </p>
                    </div>

                </div>
            </div>

            <hr class="border-gray-100">

            <!-- Staff Information -->
            <div>
                <h4 class="text-sm font-bold text-[#087E8B] uppercase tracking-wider mb-4">
                    <i class="bi bi-person-badge mr-2"></i>Assigned Staff
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <p class="text-xs text-gray-400 mb-1">Staff Name</p>
                        <p class="font-semibold text-[#123047]">
                            {{ $appointment->staff->name ?? 'Not Assigned' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400 mb-1">Position</p>
                        <p class="font-semibold text-[#123047]">
                            {{ $appointment->staff->position ?? 'N/A' }}
                        </p>
                    </div>

                </div>
            </div>

            <hr class="border-gray-100">

            <!-- Appointment Information -->
            <div>
                <h4 class="text-sm font-bold text-[#087E8B] uppercase tracking-wider mb-4">
                    <i class="bi bi-calendar-event mr-2"></i>Appointment Information
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <p class="text-xs text-gray-400 mb-1">Appointment Date</p>
                        <p class="font-semibold text-[#123047]">
                            {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d F Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400 mb-1">Appointment Time</p>
                        <p class="font-semibold text-[#123047]">
                            {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-xs text-gray-400 mb-1">Reason for Appointment</p>
                        <p class="font-medium text-gray-700 leading-relaxed">
                            {{ $appointment->reason }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400 mb-2">Appointment Status</p>

                        @php
                            $statusColors = [
                                'Pending' => 'bg-yellow-100 text-yellow-700',
                                'Confirmed' => 'bg-blue-100 text-blue-700',
                                'Completed' => 'bg-green-100 text-green-700',
                                'Cancelled' => 'bg-red-100 text-red-700',
                            ];

                            $status = $appointment->status ?? 'Pending';
                        @endphp

                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-600' }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current mr-2"></span>
                            {{ $status }}
                        </span>
                    </div>

                </div>
            </div>

        </div>

        <!-- Footer -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
            <a href="{{ route('viewA') }}"
                class="px-5 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-white transition">
                Close
            </a>
        </div>

    </div>

</div>

@endsection