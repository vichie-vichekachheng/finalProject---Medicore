@extends('layouts.app')

@section('page-title', 'Create Medical Record')

@section('createM')

<div class="p-2 lg:p-8 bg-gray-50 min-h-screen">

    <div class="max-w-5xl mx-auto">

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <!-- Card Header -->
            <div class="mb-8">
            <div class="flex items-center gap-3 mb-2 m-5">
                <div class="w-11 h-11 bg-teal-100 text-teal-700 rounded-xl flex items-center justify-center">
                    <i class="bi bi-file-medical-fill text-xl"></i>
                </div>

                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Create Medical Record</h1>
                    <p class="text-sm text-gray-500">Record patient diagnosis and treatment information.</p>
                </div>
            </div>
        </div>

            <form action="{{ route('storeM') }}" method="POST" class="p-6">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Appointment -->
                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Select Appointment <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">
                            <i class="bi bi-calendar-check absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                            <select name="appointment_id"
                                class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-600 bg-white focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600 transition"
                                required>

                                <option value="">Select Appointment</option>

                                @foreach ($appointments as $appointment)
                                    <option value="{{ $appointment->id }}"
                                        {{ old('appointment_id') == $appointment->id ? 'selected' : '' }}>

                                        {{ $appointment->appointment_code }}
                                        - {{ $appointment->staff->name }}
                                        - {{ $appointment->patient->patient_code }}
                                        - {{ $appointment->patient->patient_name }}

                                    </option>
                                @endforeach

                            </select>
                        </div>

                        @error('appointment_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- Diagnosis -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Diagnosis <span class="text-red-500">*</span>
                        </label>

                        <div class="bg-gray-50 border border-gray-100 rounded-xl p-4">

                            <div class="flex items-center gap-2 mb-3">
                                <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-clipboard2-pulse"></i>
                                </div>

                                <span class="text-sm font-semibold text-gray-700">Patient Diagnosis</span>
                            </div>

                            <textarea name="diagnosis" rows="7"
                                placeholder="Enter patient diagnosis..."
                                class="w-full p-3 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600 resize-none"
                                required>{{ old('diagnosis') }}</textarea>

                            @error('diagnosis')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror

                        </div>
                    </div>

                    <!-- Treatment -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Treatment <span class="text-red-500">*</span>
                        </label>

                        <div class="bg-gray-50 border border-gray-100 rounded-xl p-4">

                            <div class="flex items-center gap-2 mb-3">
                                <div class="w-8 h-8 bg-green-100 text-green-600 rounded-lg flex items-center justify-center">
                                    <i class="bi bi-prescription2"></i>
                                </div>

                                <span class="text-sm font-semibold text-gray-700">Treatment Plan</span>
                            </div>

                            <textarea name="treatment" rows="7"
                                placeholder="Enter treatment details..."
                                class="w-full p-3 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600 resize-none"
                                required>{{ old('treatment') }}</textarea>

                            @error('treatment')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror

                        </div>
                    </div>

                    <!-- Additional Notes -->
                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Additional Notes <span class="text-gray-400 font-normal">(Optional)</span>
                        </label>

                        <div class="relative">

                            <i class="bi bi-journal-text absolute left-4 top-4 text-gray-400"></i>

                            <textarea name="notes" rows="4"
                                placeholder="Enter additional notes, observations, or recommendations..."
                                class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600 resize-none">{{ old('notes') }}</textarea>

                            @error('notes')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror

                        </div>

                    </div>

                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-between gap-3 mt-8 pt-6 border-t border-gray-100">

                    <p class="hidden sm:block text-xs text-gray-400">
                        <i class="bi bi-info-circle mr-1"></i>
                        <span class="text-red-500">*</span> Required fields
                    </p>

                    <div class="flex items-center gap-3 ml-auto">

                        <a href="{{ route('viewA') }}"
                            class="px-5 py-3 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                            Cancel
                        </a>

                        <button type="submit"
                            class="px-6 py-3 text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 rounded-xl shadow-sm transition flex items-center gap-2">

                            <i class="bi bi-save"></i>
                            Save Medical Record

                        </button>

                    </div>

                </div>

            </form>
        </div>

    </div>

</div>

@endsection