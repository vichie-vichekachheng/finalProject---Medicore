@extends('layouts.app')

@section('editP')

<div class="p-6 lg:p-8 bg-gray-50 min-h-screen">

    <div class="max-w-4xl mx-auto">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-11 h-11 bg-teal-100 text-teal-700 rounded-xl flex items-center justify-center">
                    <i class="bi bi-person-plus-fill text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Update Patient</h1>
                    <p class="text-sm text-gray-500">Register a new patient into MediCore.</p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-800">Patient Information</h2>
                <p class="text-sm text-gray-500 mt-1">Enter the patient's personal details below.</p>
            </div>

            <form action="{{ route('updateP', $patient) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Patient Code -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Patient Code
                        </label>

                        <div class="relative">
                            <i class="bi bi-upc-scan absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                            <input type="text" value="{{ $patient->patient_code }}" disabled
                                class="w-full rounded-xl border border-gray-200 bg-gray-100 pl-11 pr-4 py-3 text-sm text-gray-500 cursor-not-allowed">
                        </div>
                    </div>

                    <!-- Patient Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Patient Name <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="bi bi-person absolute left-3 top-3 text-gray-400"></i>
                            <input type="text" name="patient_name"
                                value="{{ old('patient_name', $patient->patient_name) }}"
                                placeholder="Enter full name"
                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600"
                                required>
                        </div>
                    </div>

                    <!-- Gender -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Gender <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="bi bi-gender-ambiguous absolute left-3 top-3 text-gray-400"></i>
                            <select name="gender"
                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600"
                                required>
                                <option value="">Select Gender</option>
                                <option value="Male" {{ $patient->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ $patient->gender == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Date of Birth <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="bi bi-calendar3 absolute left-3 top-3 text-gray-400"></i>
                            <input type="date" name="date_of_birth"
                                value="{{ old('date_of_birth', $patient->date_of_birth) }}"
                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg text-sm text-gray-600 focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600"
                                >
                        </div>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Phone Number <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="bi bi-telephone absolute left-3 top-3 text-gray-400"></i>
                            <input type="text" name="phone"
                                value="{{ old('phone', $patient->phone) }}"
                                placeholder="Enter phone number"
                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600"
                                required>
                        </div>
                    </div>

                    <!-- Address -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Address <span class="text-gray-400">(Optional)</span>
                        </label>
                        <div class="relative">
                            <i class="bi bi-geo-alt absolute left-3 top-3 text-gray-400"></i>
                            <input type="text" name="address"
                                value="{{ old('address', $patient->address) }}"
                                placeholder="Enter patient's address"
                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600">
                        </div>
                    </div>

                </div>
                <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-100">

                    <a href="{{ url()->previous() }}"
                        class="px-5 py-3 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                        Cancel
                    </a>

                    <button type="submit"
                        class="px-6 py-3 text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 rounded-lg shadow-sm transition flex items-center gap-2">
                        <i class="bi bi-person-plus"></i>
                        Update Patient
                    </button>

                </div>

            </form>
        </div>

        <p class="text-xs text-gray-400 mt-4">
            <i class="bi bi-info-circle mr-1"></i>
            Fields marked with <span class="text-red-500">*</span> are required.
        </p>

    </div>
</div>
@endsection