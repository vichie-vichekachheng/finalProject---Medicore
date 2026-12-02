@extends('layouts.app')

@section('page-title', 'Staff Details')

@section('profile')

<div class="max-w-5xl mx-auto space-y-6">

    <!-- Back Button -->
    <a href="{{ url()->previous() }}"
        class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-[#087E8B] transition">
        <i class="bi bi-arrow-left"></i>
        Back to Staff List
    </a>

    <!-- Staff Header -->
    <div class="bg-gradient-to-r from-[#123047] to-[#1B5268] rounded-2xl p-7 sm:p-9 text-white shadow-sm">

        <div class="flex flex-col sm:flex-row sm:items-center gap-6">

            <!-- Profile Image -->
            <div class="w-28 h-28 rounded-2xl bg-white/15 border-2 border-white/20 overflow-hidden flex items-center justify-center flex-shrink-0">

                @if ($user->image)
                    <img src="{{ asset('storage/' . $user->image) }}"
                        alt="{{ $user->name }}"
                        class="w-full h-full object-cover">
                @else
                    <span class="text-4xl font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                @endif

            </div>

            <!-- Name and Position -->
            <div class="flex-1">
                <p class="text-sm text-teal-200 mb-2">Staff Profile</p>

                <h2 class="text-2xl sm:text-3xl font-bold">
                    {{ $user->name }}
                </h2>

                <p class="text-gray-200 mt-2">
                    {{ $user->position ?? 'Position Not Assigned' }}
                </p>

                <div class="mt-4">
                    @if ($user->status === 'active')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-400/20 text-green-200">
                            <i class="bi bi-check-circle-fill mr-1"></i> Active
                        </span>
                    @elseif ($user->status === 'pending')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-400/20 text-amber-200">
                            <i class="bi bi-clock-fill mr-1"></i> Pending
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-400/20 text-red-200">
                            <i class="bi bi-x-circle-fill mr-1"></i> Rejected
                        </span>
                    @endif
                </div>
            </div>

            <!-- Edit Button -->
            <a href="{{ route('editStaff', $user->id) }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white text-[#123047] text-sm font-semibold rounded-xl hover:bg-gray-100 transition">
                <i class="bi bi-pencil-square"></i>
                Edit Profile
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
                <p class="text-xs text-gray-400 mt-1">Staff member's personal details</p>
            </div>
        </div>

        <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 gap-x-10 gap-y-7">

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Full Name</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">{{ $user->name }}</p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Email Address</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">{{ $user->email }}</p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Phone Number</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">{{ $user->phone ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Gender</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">{{ $user->gender ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Position</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">{{ $user->position ?? 'Not Assigned' }}</p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Account Status</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">{{ ucfirst($user->status) }}</p>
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
                <h3 class="font-bold text-[#123047]">Account Information</h3>
                <p class="text-xs text-gray-400 mt-1">Registration and account details</p>
            </div>
        </div>

        <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 gap-7">

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Staff ID</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">#{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Registered Date</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">
                    {{ $user->created_at ? $user->created_at->format('d M Y') : 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Last Updated</p>
                <p class="text-sm font-semibold text-gray-700 mt-2">
                    {{ $user->updated_at ? $user->updated_at->format('d M Y') : 'N/A' }}
                </p>
            </div>

        </div>
    </div>

</div>

@endsection