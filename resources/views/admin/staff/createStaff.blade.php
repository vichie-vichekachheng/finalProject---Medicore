@extends('layouts.app')

@section('page-title', 'Create Staff')

@section('createStaff')

<div class="max-w-5xl mx-auto space-y-6">

    <!-- Page Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        
        <a href="{{ url()->previous() }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 text-sm font-medium">
            <i class="bi bi-arrow-left"></i>
            Back
        </a>
    </div>
    <!-- Form Card -->
    <div class="bg-gray-100 rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <!-- Card Header -->
        <div class="px-6 py-5 border-b border-gray-200 flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center">
                <i class="bi bi-person-plus text-xl"></i>
            </div>

            <div>
                <h2 class="text-lg font-bold text-[#123047]">Staff Information</h2>
                <p class="text-sm text-gray-500">Enter the staff member's personal details.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('storeStaff') }}" enctype="multipart/form-data">
            @csrf

            <div class="p-6 space-y-6">

                <!-- Personal Information -->
                <div>
                    <h3 class="text-sm font-bold text-[#123047] mb-4 flex items-center gap-2">
                        <i class="bi bi-person-vcard text-teal-700"></i>
                        Personal Information
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- Full Name -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Full Name <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <i class="bi bi-person absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" id="name" name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Enter full name"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600"
                                    required>
                            </div>

                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                Email Address <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <i class="bi bi-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="email" id="email" name="email"
                                    value="{{ old('email') }}"
                                    placeholder="example@medicore.com"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600"
                                    required>
                            </div>

                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                Phone Number <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <i class="bi bi-telephone absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" id="phone" name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="Enter phone number"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600"
                                    required>
                            </div>

                            @error('phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Gender -->
                        <div>
                            <label for="gender" class="block text-sm font-semibold text-gray-700 mb-2">
                                Gender <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <i class="bi bi-gender-ambiguous absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <select id="gender" name="gender"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600"
                                    required>
                                    <option value="">Select gender</option>
                                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                            </div>

                            @error('gender')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="border-t border-gray-200"></div>

                <!-- Profile Picture -->
                <div>
                    <h3 class="text-sm font-bold text-[#123047] mb-4 flex items-center gap-2">
                        <i class="bi bi-image text-teal-700"></i>
                        Profile Picture
                    </h3>

                    <div>
                        <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                            Upload Image <span class="text-gray-400 font-normal">(Optional)</span>
                        </label>

                        <input type="file" id="image" name="image"
                            accept="image/png,image/jpeg,image/webp"
                            class="w-full text-sm text-gray-600 border border-gray-200 rounded-lg file:mr-4 file:py-3 file:px-4 file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold hover:file:bg-teal-100">

                        <p class="text-xs text-gray-400 mt-2">
                            Accepted formats: JPG, PNG, WEBP. Maximum size: 2MB.
                        </p>

                        @error('image')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="border-t border-gray-200"></div>

                <!-- Account Security -->
                <div>
                    <h3 class="text-sm font-bold text-[#123047] mb-4 flex items-center gap-2">
                        <i class="bi bi-shield-lock text-teal-700"></i>
                        Account Security
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                                Password <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <i class="bi bi-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="password" id="password" name="password"
                                    placeholder="Create password"
                                    autocomplete="new-password"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600"
                                    required>
                            </div>

                            @error('password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                                Confirm Password <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <i class="bi bi-lock-fill absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    placeholder="Confirm password"
                                    autocomplete="new-password"
                                    class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-100 focus:border-teal-600"
                                    required>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- Form Footer -->
            <div class="px-6 py-5 bg-gray-50 border-t border-gray-200 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                <button type="reset"
                    class="px-5 py-3 rounded-lg border border-gray-200 bg-white text-gray-600 text-sm font-semibold hover:bg-gray-100 transition">
                    <i class="bi bi-arrow-counterclockwise mr-1"></i>
                    Reset
                </button>

                <button type="submit"
                    class="px-6 py-3 rounded-lg bg-[#087E8B] text-white text-sm font-semibold hover:bg-[#066773] transition shadow-sm">
                    <i class="bi bi-person-plus mr-1"></i>
                    Create Staff Account
                </button>

            </div>

        </form>
    </div>

</div>

@endsection