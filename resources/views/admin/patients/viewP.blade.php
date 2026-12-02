@extends('layouts.app')

@section('viewP')

    <div class="space-y-6">

        <!-- Success Message -->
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
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Patients</h2>
                <p class="text-sm text-gray-500">Manage patient information</p>
            </div>

            <a href="{{ route('createP') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg text-sm">
                <i class="bi bi-plus-lg mr-1"></i> Add Patient
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Patients</p>
                    <h3 class="text-2xl font-bold text-[#123047] mt-2">{{ $patients->count() }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-teal-50 text-[#087E8B] flex items-center justify-center">
                    <i class="bi bi-people text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Female</p>
                    <h3 class="text-2xl font-bold text-pink-500 mt-2">
                        {{ $patients->where('gender', 'Female')->count() }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-pink-50 text-pink-500 flex items-center justify-center">
                    <i class="bi bi-person text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Male</p>
                    <h3 class="text-2xl font-bold text-blue-600 mt-2">
                        {{ $patients->where('gender', 'Male')->count() }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="bi bi-person text-xl"></i>
                </div>
            </div>
        </div>
    </div>
        <!-- Search -->
        <form action="{{ route('searchP') }}" method="GET" class="w-1/2 ml-auto">
            <div class="flex gap-2">
                <input type="text" name="search" placeholder="Search patient code or name..."
                    value="{{ request('search') }}"
                    class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">

                <button type="submit" class="bg-teal-600 text-white px-5 py-2 rounded-lg hover:bg-teal-700">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
       
        <!-- Patient Table -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-100 text-gray-600">
                        <tr>
                            <th class="px-5 py-4">Patient Code</th>
                            <th class="px-5 py-4">Patient Name</th>
                            <th class="px-5 py-4">Gender</th>
                            <th class="px-5 py-4">Date of Birth</th>
                            <th class="px-5 py-4">Phone</th>
                            <th class="px-5 py-4">Address</th>
                            <th class="px-5 py-4 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($patients as $patient)
                            <tr class="hover:bg-gray-50">

                                <td class="px-5 py-4 font-medium text-gray-800">
                                    {{ $patient->patient_code }}
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    {{ $patient->patient_name }}
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    {{ $patient->gender }}
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    {{ $patient->date_of_birth ?? 'N/A' }}
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    {{ $patient->phone }}
                                </td>

                                <td class="px-5 py-4 text-gray-700">
                                    {{ $patient->address ?? 'N/A' }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <!-- View -->
                                        <a href="{{ route('showP', $patient->id) }}"
                                            class="px-3 py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100"
                                            title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('editP', $patient->id) }}"
                                            class="px-3 py-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100"
                                            title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('deleteP', $patient) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this patient?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100"
                                                title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-500">
                                    No patients found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
          {{ $patients->links() }}
    </div>
@endsection
