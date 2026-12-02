@extends('layouts.app')

@section('page-title', 'My Profile')

@section('profile')

<div class="max-w-6xl mx-auto space-y-7">
    
    <!-- Page Heading -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-[#123047]">Profile Settings</h3>
            <p class="text-sm text-gray-500 mt-1">Manage your personal details and account security.</p>
        </div>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
            <i class="bi bi-check-circle-fill text-lg"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Personal Information -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center gap-4 px-6 sm:px-8 py-5 border-b border-gray-100">
            <div class="w-11 h-11 flex items-center justify-center rounded-xl bg-teal-50 text-[#087E8B]">
                <i class="bi bi-person-lines-fill text-xl"></i>
            </div>

            <div>
                <h4 class="font-bold text-[#123047]">Personal Information</h4>
                <p class="text-xs text-gray-900 mt-1">Update your name and email address.</p>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            <div class="max-w-3xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>
    </div>

    <!-- Password Settings -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center gap-4 px-6 sm:px-8 py-5 border-b border-gray-100">
            <div class="w-11 h-11 flex items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <i class="bi bi-shield-lock-fill text-xl"></i>
            </div>

            <div>
                <h4 class="font-bold text-[#123047]">Password & Security</h4>
                <p class="text-xs text-gray-500 mt-1">Change your password to keep your account secure.</p>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            <div class="max-w-3xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>
    </div>

    <!-- Danger Zone -->
    <div class="bg-white rounded-2xl border border-red-100 shadow-sm overflow-hidden">
        <div class="flex items-center gap-4 px-6 sm:px-8 py-5 border-b border-red-100">
            <div class="w-11 h-11 flex items-center justify-center rounded-xl bg-red-50 text-red-600">
                <i class="bi bi-exclamation-triangle-fill text-xl"></i>
            </div>

            <div>
                <h4 class="font-bold text-red-600">Danger Zone</h4>
                <p class="text-xs text-gray-500 mt-1">Manage the permanent deletion of your account.</p>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            <div class="max-w-3xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>

</div>

@endsection