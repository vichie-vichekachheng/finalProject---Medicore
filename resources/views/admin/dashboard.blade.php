@extends('layouts.app')

@section('dashboard')

<div class="space-y-6">

    @if (session('login_success'))
        <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            <i class="bi bi-check-circle-fill text-lg"></i>
            <span>{{ session('login_success') }}</span>
        </div>
    @endif

    <!-- Dashboard Heading -->
    <div>
        <h2 class="text-2xl font-bold text-[#123047]">Dashboard Overview</h2>
        <p class="text-gray-500 text-sm mt-1">
            Welcome to MediCore Hospital Management System.
        </p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <!-- Total Staff -->
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Staff</p>
                    <h3 class="text-3xl font-bold text-[#123047] mt-2">
                        {{ $users->count() }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">Registered staff accounts</p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                    <i class="bi bi-people-fill text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <!-- Total Patients -->
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Patients</p>
                    <h3 class="text-3xl font-bold text-[#123047] mt-2">
                        {{ $patients->count() }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">Registered patients</p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-teal-50 flex items-center justify-center">
                    <i class="bi bi-person-vcard-fill text-2xl text-teal-600"></i>
                </div>
            </div>
        </div>

        <!-- Total Appointments -->
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Appointments</p>
                    <h3 class="text-3xl font-bold text-[#123047] mt-2">
                        {{ $appointments->count() }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">Total appointments</p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center">
                    <i class="bi bi-calendar-check-fill text-2xl text-purple-600"></i>
                </div>
            </div>
        </div>

        <!-- Pending Appointments -->
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Pending Appointments</p>
                    <h3 class="text-3xl font-bold text-[#123047] mt-2">
                        {{ $appointments->where('status', 'Pending')->count() }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">Waiting for confirmation</p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center">
                    <i class="bi bi-clock-history text-2xl text-orange-500"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Charts Section -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

        <div class="mb-6">
            <h2 class="text-lg font-bold text-[#123047]">
                Appointments and Patients Overview
            </h2>
            <p class="text-sm text-gray-500">
                Monthly appointments and patients for {{ date('Y') }}
            </p>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">

            <!-- Appointment Chart -->
            <div class="w-full" style="height: 350px;">
                <canvas id="appointmentChart"></canvas>
            </div>

            <!-- Patient Chart -->
            <div class="w-full" style="height: 350px;">
                <canvas id="patientChart"></canvas>
            </div>

        </div>
    </div>

    <!-- Recent Appointments -->
    <div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
            <div>
                <h2 class="text-lg font-bold text-[#123047]">
                    Recent Appointments
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Latest 5 registered appointments.
                </p>
            </div>

            <a href="{{ route('viewA') }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-teal-600 hover:text-teal-700 transition">
                View All
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left">

                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Appointment Code</th>
                        <th class="px-6 py-4">Patient</th>
                        <th class="px-6 py-4">Doctor / Staff</th>
                        <th class="px-6 py-4">Date & Time</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($recentAppointments as $appointment)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold text-teal-700">
                                    {{ $appointment->appointment_code }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $appointment->patient->patient_name ?? 'N/A' }}
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $appointment->patient->patient_code ?? 'N/A' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-700">
                                    {{ $appointment->staff->name ?? 'N/A' }}
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $appointment->staff->position ?? 'N/A' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-700">
                                    {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $appointment->appointment_time }}
                                </p>
                            </td>

                            <td class="px-6 py-4">

                                @if ($appointment->status == 'Pending')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-yellow-50 text-yellow-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                        Pending
                                    </span>

                                @elseif ($appointment->status == 'Confirmed')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        Confirmed
                                    </span>

                                @elseif ($appointment->status == 'Completed')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Completed
                                    </span>

                                @elseif ($appointment->status == 'Cancelled')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        Cancelled
                                    </span>

                                @else
                                    <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                        {{ $appointment->status }}
                                    </span>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="bi bi-calendar-x text-4xl text-gray-300 mb-3"></i>
                                    <p class="text-sm font-semibold text-gray-600">
                                        No Appointments Found
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        New appointments will appear here.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
            <p class="text-xs text-gray-400">
                Showing {{ $recentAppointments->count() }} recent appointments
            </p>

            <a href="{{ route('viewA') }}"
                class="text-xs font-semibold text-teal-600 hover:text-teal-700">
                Manage Appointments
                <i class="bi bi-arrow-right ml-1"></i>
            </a>
        </div>

    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Appointment Chart
    const ctx = document.getElementById('appointmentChart');

    new Chart(ctx, {
        type: 'line',

        data: {
            labels: @json($months),

            datasets: [{
                label: 'Appointments',
                data: @json($totals),
                borderColor: '#087E8B',
                backgroundColor: 'rgba(8, 126, 139, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#087E8B'
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Patient Chart
    const patientCtx = document.getElementById('patientChart');

    new Chart(patientCtx, {
        type: 'bar',

        data: {
            labels: @json($months),

            datasets: [{
                label: 'Patients',
                data: @json($patientTotals),
                backgroundColor: 'rgba(8, 126, 139, 0.7)',
                borderColor: '#087E8B',
                borderWidth: 1,
                borderRadius: 6
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: true
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>

@endsection