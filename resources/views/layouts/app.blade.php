
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MediCore | Hospital Management</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" href="{{ asset('logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #F4F7FA;
        }
        a{
            text-decoration: none;
        }
        .sidebar {
            width: 260px;
            transition: transform 0.3s ease;
        }

        .main-content {
            margin-left: 260px;
        }

        .nav-link {
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.07);
            color: white;
        }

        .nav-link.active {
            background: #087E8B;
            color: white;
            box-shadow: 0 4px 12px rgba(8, 126, 139, 0.2);
        }

        .section-label {
            font-size: 10px;
            font-weight: 700;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 1.8px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .menu-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            color: white;
            font-size: 13px;
            font-weight: 600;
        }

        .menu-heading i {
            width: 22px;
            text-align: center;
            font-size: 17px;
            color: #2DD4BF;
        }

        .sub-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            margin-bottom: 3px;
            border-radius: 7px;
            color: #94A3B8;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sub-link i {
            font-size: 13px;
            color: #64748B;
            transition: color 0.2s ease;
        }

        .sub-link:hover {
            background: rgba(255, 255, 255, 0.07);
            color: white;
            padding-left: 16px;
        }

        .sub-link:hover i {
            color: #2DD4BF;
        }

        .sub-link.active {
            color: #5EEAD4;
            background: rgba(8, 126, 139, 0.12);
        }

        .sub-link.active i {
            color: #5EEAD4;
        }

        .submenu {
            margin-left: 24px;
            padding-left: 16px;
            border-left: 1px solid rgba(148, 163, 184, 0.25);
            margin-top: 2px;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .overlay.show {
                display: block;
            }
        }
    </style>
</head>

<body>

    <!-- Mobile Overlay -->
    <div id="overlay" onclick="toggleSidebar()"
        class="overlay hidden fixed inset-0 bg-black/40 z-40">
    </div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="sidebar fixed top-0 left-0 h-screen bg-[#123047] text-white z-50 flex flex-col">

        <!-- Brand -->
        <div class="px-6 py-6 border-b border-white/10">
            <div class="flex items-center gap-3">

                <div class="w-11 h-11 bg-[#087E8B] rounded-xl flex items-center justify-center">
                    <i class="bi bi-hospital text-2xl"></i>
                </div>

                <div>
                    <h1 class="text-xl font-extrabold tracking-wide">MediCore</h1>

                    <p class="text-[11px] text-gray-400 tracking-wider">
                        HEALTHCARE MANAGEMENT
                    </p>
                </div>

            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-6 overflow-y-auto">

            <!-- Overview -->
            <p class="section-label">Overview</p>

            <a href="{{ route('dashboard') }}"
                class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl mb-2 {{ request()->routeIs('dashboard') ? 'active' : 'text-gray-300' }}">

                <i class="bi bi-grid-1x2-fill text-lg"></i>
                <span class="text-sm font-medium">Dashboard</span>

            </a>

            <p class="section-label mt-8">Hospital Management</p>

            <!-- Staff Management -->
            <div class="mb-5">

                <div class="menu-heading">
                    <i class="bi bi-people-fill"></i>
                    <span>Staff Management</span>
                </div>

                <div class="submenu">

                    <a href="{{ route('viewStaff') }}"
                        class="sub-link {{ request()->routeIs('viewStaff') ? 'active' : '' }}">

                        <i class="bi bi-list-ul"></i>
                        View All Staff
                    </a>

                    <a href="{{ route('createStaff') }}"
                        class="sub-link {{ request()->routeIs('createStaff') ? 'active' : '' }}">

                        <i class="bi bi-person-plus"></i>
                        Add New Staff
                    </a>

                </div>
            </div>

            <!-- Patient Management -->
            <div class="mb-5">

                <div class="menu-heading">
                    <i class="bi bi-person-vcard-fill"></i>
                    <span>Patient Management</span>
                </div>

                <div class="submenu">

                    <a href="{{ route('viewP') }}" class="sub-link {{ request()->routeIs('viewP') ? 'acitve' : ''}}">
                        <i class="bi bi-list-ul"></i>
                        View All Patients
                    </a>

                    <a href="{{ route('createP') }}" class="sub-link {{ request()->routeIs('createP') ? 'active' : '' }}">
                        <i class="bi bi-person-plus"></i>
                        Add New Patient
                    </a>

                </div>
            </div>

            <!-- Appointments -->
            <div class="mb-5">

                <div class="menu-heading">
                    <i class="bi bi-calendar2-check-fill"></i>
                    <span>Appointments</span>
                </div>

                <div class="submenu">

                    <a href="{{ route('viewA') }}" class="sub-link">
                        <i class="bi bi-calendar3"></i>
                        View All Appointments
                    </a>

                    <a href="{{ route('createA') }}" class="sub-link">
                        <i class="bi bi-calendar-plus"></i>
                        Add Appointment
                    </a>

                </div>
            </div>

            <!-- Medical Records -->
            <div class="mb-5">

                <div class="menu-heading">
                    <i class="bi bi-file-earmark-medical-fill"></i>
                    <span>Medical Records</span>
                </div>

                <div class="submenu">

                    <a href="{{ route('viewM') }}" class="sub-link">
                        <i class="bi bi-folder2-open"></i>
                        View All Records
                    </a>

                    <a href="{{ route('createM') }}" class="sub-link">
                        <i class="bi bi-file-earmark-plus"></i>
                        Add Medical Record
                    </a>

                </div>
            </div>

        </nav>

        <!-- Sidebar Bottom -->
        <div class="p-4 border-t border-white/10">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-red-500/10 hover:text-red-300 transition">

                    <i class="bi bi-box-arrow-left text-lg"></i>
                    <span class="text-sm font-medium">Sign Out</span>

                </button>
            </form>

        </div>

    </aside>

    <!-- Main Area -->
    <div class="main-content min-h-screen">

        <!-- Top Navbar -->
        <header
            class="h-[75px] bg-white border-b border-gray-200 flex items-center justify-between px-6 lg:px-8 sticky top-0 z-30">

            <!-- Page Title -->
            <div class="flex items-center gap-4">

                <button onclick="toggleSidebar()"
                    class="md:hidden text-gray-600 text-2xl">

                    <i class="bi bi-list"></i>

                </button>

                <div>
                    <h2 class="font-bold text-[#123047] text-lg">
                        @yield('page-title', 'Dashboard')
                    </h2>

                    <p class="text-xs text-gray-400 hidden sm:block">
                        MediCore Healthcare Management System
                    </p>
                </div>

            </div>

            <!-- Current User -->
            <div class="flex items-center gap-3">

                <img src="{{ Auth::user()->image
                    ? asset('storage/' . Auth::user()->image)
                    : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=087E8B&color=ffffff' }}"
                    class="w-10 h-10 rounded-full object-cover border-2 border-gray-100"
                    alt="Profile">

                <div class="hidden sm:block">

                    <span
                        class="text-sm font-semibold text-[#123047] truncate block">

                        {{ Auth::user()->name }}

                </span>

                    <p class="text-xs text-gray-400">
                        {{ Auth::user()->position ?? 'Staff Member' }}
                    </p>

                </div>

            </div>

        </header>
        <main class="p-5 lg:p-8">
            @yield('dashboard')
            @yield('profile')
            @yield('viewStaff')
            @yield('createStaff')
            @yield('createP')
            @yield('viewP')
            @yield('editP')
            @yield('showP')
            @yield('createA')
            @yield('viewA')
            @yield('editA')
            @yield('showA')
            @yield('createM')
            @yield('viewM')
            @yield('editM')
            @yield('showM')
        </main>

    </div>

    <!-- JavaScript -->
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('overlay').classList.toggle('show');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>