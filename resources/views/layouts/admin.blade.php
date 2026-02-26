<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - InDrive Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-indigo-900 text-white flex flex-col">
            <div class="p-6 border-b border-indigo-800">
                <h1 class="text-2xl font-bold">InDrive Admin</h1>
            </div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 rounded hover:bg-indigo-800 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-800' : '' }}">
                    <i class="fas fa-chart-line mr-3"></i> Dashboard
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center p-3 rounded hover:bg-indigo-800 {{ request()->routeIs('admin.users.*') ? 'bg-indigo-800' : '' }}">
                    <i class="fas fa-users mr-3"></i> Users
                </a>
                <a href="{{ route('admin.drivers.index') }}" class="flex items-center p-3 rounded hover:bg-indigo-800 {{ request()->routeIs('admin.drivers.*') ? 'bg-indigo-800' : '' }}">
                    <i class="fas fa-car mr-3"></i> Drivers
                </a>
                <a href="{{ route('admin.rides.index') }}" class="flex items-center p-3 rounded hover:bg-indigo-800 {{ request()->routeIs('admin.rides.*') ? 'bg-indigo-800' : '' }}">
                    <i class="fas fa-route mr-3"></i> Rides
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center p-3 rounded hover:bg-indigo-800 {{ request()->routeIs('admin.settings.*') ? 'bg-indigo-800' : '' }}">
                    <i class="fas fa-cog mr-3"></i> Settings
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm p-4 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">@yield('header', 'Dashboard')</h2>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
