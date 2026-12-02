@extends('layouts.app')

@section('page-title', 'Create Appointment')

@section('createA')

    <div class="max-w-5xl mx-auto space-y-6">

        <!-- Page Heading -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#123047]">Create Appointment</h2>
                <p class="text-sm text-gray-500 mt-1">Schedule a new patient appointment.</p>
            </div>

            <a href="{{ url()->previous() }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-[#087E8B]">
                <i class="bi bi-arrow-left"></i>
                Back
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="px-7 py-5 border-b border-gray-100 flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-[#E8F4F5] flex items-center justify-center text-[#087E8B]">
                    <i class="bi bi-calendar2-plus text-xl"></i>
                </div>

                <div>
                    <h3 class="font-bold text-[#123047]">Appointment Information</h3>
                    <p class="text-xs text-gray-500 mt-1">Enter the details below to schedule an appointment.</p>
                </div>
            </div>

            <form action="{{ route('storeA') }}" method="POST" class="p-7 space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Appointment Code
                        </label>

                        <div class="relative">
                            <i class="bi bi-upc-scan absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                            <input type="text" value="Auto Generated" disabled
                                class="w-full rounded-xl border border-gray-200 bg-gray-100 pl-11 pr-4 py-3 text-sm text-gray-500 cursor-not-allowed">
                        </div>
                    </div>

                    <!-- Patient -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Patient</label>

                        <div class="relative">
                            <i class="bi bi-person absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                            <select name="patient_id" required
                                class="w-full appearance-none rounded-xl border border-gray-200 bg-gray-50 pl-11 pr-10 py-3 text-sm text-gray-700 outline-none focus:border-[#087E8B] focus:bg-white focus:ring-2 focus:ring-[#087E8B]/10">
                                <option value="">Select Patient</option>
                                @foreach ($patients as $patient)
                                    <option value="{{ $patient->id }}"
                                        {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                        {{ $patient->patient_code }} - {{ $patient->patient_name }}
                                    </option>
                                @endforeach
                            </select>

                            <i
                                class="bi bi-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                        </div>

                        @error('patient_id')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- staff -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">staff</label>

                        <div class="relative">
                            <i class="bi bi-person-badge absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                            <select name="staff_id" required
                                class="w-full appearance-none rounded-xl border border-gray-200 bg-gray-50 pl-11 pr-10 py-3 text-sm text-gray-700 outline-none focus:border-[#087E8B] focus:bg-white focus:ring-2 focus:ring-[#087E8B]/10">
                                <option value="">Select staff</option>
                                @foreach ($staffs as $staff)
                                    @if ($staff->position == 'Nurse' || $staff->position == 'Doctor' || $staff->position == 'Pharmacist')
                                        <option value="{{ $staff->id }}"
                                            {{ old('staff_id') == $staff->id ? 'selected' : '' }}>
                                            {{ $staff->name }} - {{ $staff->position }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>

                            <i
                                class="bi bi-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                        </div>

                        @error('staff_id')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Appointment Date -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Appointment Date</label>

                        <div class="relative">
                            <i class="bi bi-calendar-event absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                            <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" required
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 pl-11 pr-4 py-3 text-sm text-gray-700 outline-none focus:border-[#087E8B] focus:bg-white focus:ring-2 focus:ring-[#087E8B]/10">
                        </div>

                        @error('appointment_date')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Appointment Time -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Appointment Time</label>

                        <div class="relative">
                            <i class="bi bi-clock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                            <input type="time" name="appointment_time" value="{{ old('appointment_time') }}" required
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 pl-11 pr-4 py-3 text-sm text-gray-700 outline-none focus:border-[#087E8B] focus:bg-white focus:ring-2 focus:ring-[#087E8B]/10">
                        </div>

                        @error('appointment_time')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Appointment Status</label>

                        <div class="relative">
                            <i class="bi bi-clipboard-check absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                            <select name="status" required
                                class="w-full appearance-none rounded-xl border border-gray-200 bg-gray-50 pl-11 pr-10 py-3 text-sm text-gray-700 outline-none focus:border-[#087E8B] focus:bg-white focus:ring-2 focus:ring-[#087E8B]/10">
                                <option value="Pending" {{ old('status', 'Pending') == 'Pending' ? 'selected' : '' }}>
                                    Pending</option>
                                <option value="Confirmed" {{ old('status') == 'Confirmed' ? 'selected' : '' }}>Confirmed
                                </option>
                                <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed
                                </option>
                                <option value="Cancelled" {{ old('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled
                                </option>
                            </select>

                            <i
                                class="bi bi-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                        </div>

                        @error('status')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Reason -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Reason for Appointment</label>

                        <div class="relative">
                            <i class="bi bi-chat-left-text absolute left-4 top-4 text-gray-400"></i>

                            <textarea name="reason" rows="4" required placeholder="Describe the reason for the appointment..."
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 pl-11 pr-4 py-3 text-sm text-gray-700 outline-none resize-none focus:border-[#087E8B] focus:bg-white focus:ring-2 focus:ring-[#087E8B]/10">{{ old('reason') }}</textarea>
                        </div>

                        @error('reason')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-end gap-3 pt-5 border-t border-gray-100">

                    <a href="{{ url()->previous() }}"
                        class="px-5 py-3 rounded-xl border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">
                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#087E8B] text-sm font-semibold text-white shadow-sm hover:bg-[#066875] transition">
                        <i class="bi bi-calendar-check"></i>
                        Create Appointment
                    </button>

                </div>

            </form>
        </div>

    </div>

@endsection
