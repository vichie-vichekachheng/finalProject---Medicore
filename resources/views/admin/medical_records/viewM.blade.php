@extends('layouts.app')

@section('page-title', 'Medical Records')

@section('viewM')

<div class="w-full p-6 lg:p-8 bg-gray-50 min-h-screen">
    <div class="w-full space-y-6">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-teal-100 text-teal-700 rounded-xl flex items-center justify-center">
                    <i class="bi bi-file-medical-fill text-xl"></i>
                </div>

                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Medical Records</h1>
                    <p class="text-sm text-gray-500">Manage patient medical records and treatment information.</p>
                </div>
            </div>

            <a href="{{ route('createM') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                <i class="bi bi-plus-lg"></i>
                Create Medical Record
            </a>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                <i class="bi bi-check-circle-fill text-lg"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                @foreach ($errors->all() as $error)
                    <div class="flex items-center gap-2 text-sm text-red-600">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        {{ $error }}
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Medical Records Table -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <!-- Table Header + Search -->
            <div class="px-6 py-5 border-b border-gray-100">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">

                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">All Medical Records</h2>
                        <p class="text-sm text-gray-500 mt-1">View all recorded diagnoses and treatments.</p>
                    </div>

                    <!-- Search Form -->
                    <form action="{{ route('searchM') }}" method="GET" class="w-full lg:w-auto">
                        <div class="flex items-center gap-2">

                            <div class="flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 w-full lg:w-80 focus-within:bg-white focus-within:border-teal-500 focus-within:ring-4 focus-within:ring-teal-500/10 transition">
                                <i class="bi bi-search text-gray-400"></i>

                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Search medical records..."
                                    class="w-full bg-transparent border-none outline-none ring-0 focus:ring-0 text-sm text-gray-700 placeholder-gray-400"
                                >

                                @if(request('search'))
                                    <a href="{{ route('viewM') }}" class="text-gray-400 hover:text-red-500 transition" title="Clear search">
                                        <i class="bi bi-x-circle-fill"></i>
                                    </a>
                                @endif
                            </div>

                            <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-xl transition shadow-sm">
                                <i class="bi bi-search"></i>
                                <span class="hidden sm:inline">Search</span>
                            </button>

                        </div>
                    </form>

                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Appointment Code</th>
                            <th class="px-6 py-4">Patient</th>
                            <th class="px-6 py-4">Doctor / Staff</th>
                            <th class="px-6 py-4">Diagnosis</th>
                            <th class="px-6 py-4">Created Date</th>
                            <th class="px-6 py-4 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($medicalRecords as $record)

                            <tr class="hover:bg-teal-50/30 transition">

                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 text-sm font-semibold text-teal-700">
                                    {{ $record->appointment->appointment_code }}
                                </td>

                                <td class="px-6 py-4">
                                    <p class="text-sm font-medium text-gray-800">
                                        {{ $record->appointment->patient->patient_name }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        {{ $record->appointment->patient->patient_code }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $record->appointment->staff->name }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ Str::limit($record->diagnosis, 35) }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $record->created_at->format('d M Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('showM', $record->id) }}"
                                            class="w-9 h-9 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition"
                                            title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-3">
                                            <i class="bi bi-file-medical text-3xl text-gray-400"></i>
                                        </div>

                                        <p class="text-sm font-semibold text-gray-600">
                                            No Medical Records Found
                                        </p>

                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ request('search') ? 'Try searching with different keywords.' : 'Create a medical record to get started.' }}
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

@endsection