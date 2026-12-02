@extends('layouts.app')

@section('page-title', 'Staff Management')

@section('viewStaff')

<div class="w-full space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-[#123047]">All Staff</h2>
            <p class="text-sm text-gray-500 mt-1">Manage and view all hospital staff members.</p>
        </div>

        <a href="{{ route('createStaff') }}"
            class="flex items-center gap-2 bg-[#dfecee] text-[#087E8B] px-4 py-2.5 rounded-xl hover:bg-[#cce4e7] transition">
            <i class="bi bi-person-plus"></i>
            <span class="uppercase">Add New Staff</span>
        </a>
    </div>

    <!-- Notifications -->
    @if (session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            <i class="bi bi-check-circle-fill text-lg"></i>
            {{ session('success') }}
        </div>
    @endif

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

    <!-- Staff Table -->
    <div class="w-full bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <!-- Table Header -->
        <div class="px-6 py-5 border-b border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h3 class="font-bold text-[#123047]">Staff Members</h3>
                <p class="text-xs text-gray-400 mt-1">List of registered hospital staff.</p>
            </div>

            <!-- Search -->
            <form action="{{ route('searchStaff') }}" method="GET" class="relative w-full md:w-1/2 md:ml-auto">

                <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search staff by name..."
                    class="w-full pl-11 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl outline-none focus:border-[#087E8B] focus:ring-2 focus:ring-[#087E8B]/10"
                >

            </form>

        </div>

        <!-- Table -->
        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Staff</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Phone</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Gender</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Position</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($users as $user)

                        <tr class="hover:bg-gray-50 transition">

                            <!-- Staff Information -->
                            <td class="px-6 py-4">

                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-full bg-[#E8F4F5] text-[#087E8B] flex items-center justify-center font-bold overflow-hidden">

                                        @if ($user->image)
                                            <img src="{{ asset('storage/' . $user->image) }}"
                                                class="w-full h-full object-cover" alt="Staff Image">
                                        @else
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        @endif

                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-[#123047]">
                                            {{ $user->name }}
                                        </p>

                                        <p class="text-xs text-gray-400">
                                            {{ $user->email }}
                                        </p>
                                    </div>

                                </div>

                            </td>

                            <!-- Phone -->
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $user->phone ?? 'N/A' }}
                            </td>

                            <!-- Gender -->
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $user->gender ?? 'N/A' }}
                            </td>

                            <!-- Position -->
                            <td class="px-6 py-4">

                                @if ($user->position)

                                    <span class="px-3 py-1 rounded-full text-xs text-center font-semibold bg-green-100 text-green-600">
                                        {{ $user->position }}
                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-full text-xs text-center font-semibold bg-red-50 text-red-600">
                                        Not assigned
                                    </span>

                                @endif

                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">

                                @if ($user->status === 'active')

                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-600">
                                        Active
                                    </span>

                                @elseif($user->status === 'pending')

                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600">
                                        Pending
                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-600">
                                        Rejected
                                    </span>

                                @endif

                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    <!-- View -->
                                    <a href="{{ route('showStaff', $user->id) }}"
                                        class="w-9 h-9 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition"
                                        title="View Staff">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    <!-- Edit -->
                                    <a href="{{ route('editStaff', $user->id) }}"
                                        class="w-9 h-9 flex items-center justify-center rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 transition"
                                        title="Edit Staff">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('deleteStaff', $user->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this staff member?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition"
                                            title="Delete Staff">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">

                                <i class="bi bi-people text-4xl text-gray-300"></i>

                                <p class="text-gray-500 font-medium mt-3">
                                    No staff members found.
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    Try another search keyword.
                                </p>

                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection