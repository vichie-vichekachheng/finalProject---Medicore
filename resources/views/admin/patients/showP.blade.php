@extends('layouts.app')

@section('showP')

<div class="max-w-5xl mx-auto space-y-6">

    <!-- Back Button -->
    <a href="{{ url()->previous() }}"
        class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-[#087E8B] transition">
        <i class="bi bi-arrow-left"></i>
        Back to Patient List
    </a>

    <!-- Patient Header -->
    <div class="bg-gradient-to-r from-[#123047] to-[#1B5268] rounded-2xl p-7 sm:p-9 text-white shadow-sm">

        <div class="flex flex-col sm:flex-row sm:items-center gap-6">

            <!-- Patient Information -->
            <div class="flex-1">

                <p class="text-sm text-teal-200 mb-2">Patient Profile</p>

                <h2 class="text-2xl sm:text-3xl font-bold">
                    {{ $patient->patient_name }}
                </h2>

                <p class="text-gray-200 mt-2">
                    Patient ID: #{{ $patient->patient_code }}
                </p>

            </div>

            <!-- Edit Button -->
            <a href="{{ route('editP', $patient->id) }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white text-[#123047] text-sm font-semibold rounded-xl hover:bg-gray-100 transition">
                <i class="bi bi-pencil-square"></i>
                Edit Patient
            </a>

        </div>
    </div>

    <!-- Personal Information -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="px-6 sm:px-8 py-5 border-b border-gray-100 flex items-center gap-3">

            <div class="w-10 h-10 rounded-xl bg-teal-50 text-[#087E8B] flex items-center justify-center">
                <i class="bi bi-person-vcard text-xl"></i>
            </div>

            <div>
                <h3 class="font-bold text-[#123047]">Personal Information</h3>
                <p class="text-xs text-gray-400 mt-1">Patient's personal details</p>
            </div>

        </div>

        <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 gap-x-10 gap-y-7">

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Patient Code</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">
                    {{ $patient->patient_code }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Full Name</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">
                    {{ $patient->patient_name }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Gender</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">
                    {{ $patient->gender }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Date of Birth</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">
                    {{ $patient->date_of_birth ? \Carbon\Carbon::parse($patient->date_of_birth)->format('d M Y') : 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Phone Number</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">
                    {{ $patient->phone ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Address</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">
                    {{ $patient->address ?? 'N/A' }}
                </p>
            </div>

        </div>
    </div>

    <!-- Account Information -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="px-6 sm:px-8 py-5 border-b border-gray-100 flex items-center gap-3">

            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <i class="bi bi-shield-check text-xl"></i>
            </div>

            <div>
                <h3 class="font-bold text-[#123047]">Registration Information</h3>
                <p class="text-xs text-gray-400 mt-1">Patient registration details</p>
            </div>

        </div>

        <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 gap-7">

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Patient ID</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">
                    #{{ str_pad($patient->id, 5, '0', STR_PAD_LEFT) }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Registered Date</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">
                    {{ $patient->created_at ? $patient->created_at->format('d M Y') : 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Last Updated</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">
                    {{ $patient->updated_at ? $patient->updated_at->format('d M Y') : 'N/A' }}
                </p>
            </div>

        </div>
    </div>

</div>

@endsection