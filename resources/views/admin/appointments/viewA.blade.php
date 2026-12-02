@extends('layouts.app')

@section('page-title', 'Appointments')

@section('viewA')

<div class="w-full space-y-6">
    @if (session('success'))
            <div
                class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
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
    <!-- Page Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-[#123047]">Appointments</h2>
            <p class="text-sm text-gray-500 mt-1">Manage and monitor all patient appointments.</p>
        </div>

        <a href="{{ route('createA') }}"
            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#087E8B] text-white text-sm font-semibold hover:bg-[#066875] transition shadow-sm">
            <i class="bi bi-plus-lg"></i>
            New Appointment
        </a>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Appointments</p>
                    <h3 class="text-2xl font-bold text-[#123047] mt-2">{{ $appointments->count() }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-teal-50 text-[#087E8B] flex items-center justify-center">
                    <i class="bi bi-calendar2-week text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Pending</p>
                    <h3 class="text-2xl font-bold text-amber-500 mt-2">
                        {{ $appointments->where('status', 'Pending')->count() }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center">
                    <i class="bi bi-hourglass-split text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Confirmed</p>
                    <h3 class="text-2xl font-bold text-blue-600 mt-2">
                        {{ $appointments->where('status', 'Confirmed')->count() }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="bi bi-calendar-check text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Completed</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-2">
                        {{ $appointments->where('status', 'Completed')->count() }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                    <i class="bi bi-check-circle text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Appointment Table -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        
        <!-- Table Header -->
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="font-bold text-[#123047]">All Appointments</h3>
                <p class="text-xs text-gray-400 mt-1">A list of all scheduled patient appointments.</p>
            </div>

            <!-- Search -->
            <form action="{{ route('searchA') }}" method="GET" class="relative w-full sm:w-72">
                <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input
                    type="text"
                    name="search"
                    placeholder="Search appointments..."
                    class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-sm outline-none focus:border-[#087E8B] focus:bg-white">
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                        <th  class="px-6 py-4 font-semibold">Appointment Code</th>
                        <th class="px-6 py-4 font-semibold">Patient</th>
                        <th class="px-6 py-4 font-semibold">Staff</th>
                        <th class="px-6 py-4 font-semibold">Date & Time</th>
                        <th class="px-6 py-4 font-semibold">Reason</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($appointments as $appointment)

                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-sm text-[#123047]">
                                    {{ $appointment->appointment_code }}
                                </div>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $appointment->appointment_code }}
                                </p>
                            </td>
                            <!-- Patient -->
                            <td class="px-6 py-4">
                                <div class="font-semibold text-sm text-[#123047]">
                                    {{ $appointment->patient->patient_name ?? 'Unknown Patient' }}
                                </div>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $appointment->patient->patient_code ?? 'N/A' }}
                                </p>
                            </td>

                            <!-- Staff -->
                            <td class="px-6 py-4">
                                <div class="font-medium text-sm text-gray-700">
                                    {{ $appointment->staff->name ?? 'Unknown Staff' }}
                                </div>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $appointment->staff->position ?? 'N/A' }}
                                </p>
                            </td>

                            <!-- Date and Time -->
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-700">
                                   {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}
                                </div>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                </p>
                            </td>

                            <!-- Reason -->
                            <td class="px-6 py-4 max-w-xs">
                                <p class="text-sm text-gray-600 truncate">
                                    {{ $appointment->reason }}
                                </p>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                @if($appointment->status == 'Pending')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-50 text-amber-600 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Pending
                                    </span>
                                @elseif($appointment->status == 'Confirmed')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-blue-50 text-blue-600 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        Confirmed
                                    </span>
                                @elseif($appointment->status == 'Completed')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-green-50 text-green-600 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Completed
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-red-50 text-red-600 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        Cancelled
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('showA', $appointment->id) }}"
                                        class="w-9 h-9 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition"
                                        title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('editA', $appointment->id) }}"
                                        class="w-9 h-9 flex items-center justify-center rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 transition"
                                        title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('deleteA', $appointment) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this appointment?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition"
                                            title="Delete">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center text-gray-300 mb-3">
                                        <i class="bi bi-calendar-x text-3xl"></i>
                                    </div>
                                    <h4 class="font-semibold text-gray-600">No appointments found</h4>
                                    <p class="text-sm text-gray-400 mt-1">Create a new appointment to get started.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
{{ $appointments->links() }}
</div>

@endsection