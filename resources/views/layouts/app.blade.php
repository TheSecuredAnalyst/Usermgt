<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') &middot; {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="font-sans antialiased min-h-screen bg-slate-50 text-slate-800">
    <div class="min-h-screen flex" x-data="{ sidebarOpen: false }">

        {{-- Sidebar --}}
        <aside
            class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-100 flex flex-col transform transition-transform lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="h-16 flex items-center gap-2 px-5 border-b border-slate-800">
                <div class="w-8 h-8 rounded-lg bg-indigo-500 flex items-center justify-center font-bold text-sm">F</div>
                <div class="leading-tight">
                    <p class="text-xs uppercase tracking-wide text-slate-400">FOTA</p>
                    <p class="text-sm font-semibold text-white">Visitation</p>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                @auth
                    @if(auth()->user()->isAdmin())
                        @php
                            $adminNav = [
                                ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'match' => 'admin.dashboard'],
                                ['route' => 'admin.visitors.index', 'label' => 'Visitors', 'match' => 'admin.visitors.*'],
                                ['route' => 'admin.officers.index', 'label' => 'Officers', 'match' => 'admin.officers.*'],
                                ['route' => 'admin.reports.index', 'label' => 'Reports', 'match' => 'admin.reports.index'],
                                ['route' => 'admin.reports.exports.index', 'label' => 'Export History', 'match' => 'admin.reports.exports.*'],
                            ];
                        @endphp
                        @foreach($adminNav as $item)
                            @continue(! \Illuminate\Support\Facades\Route::has($item['route']))
                            <a href="{{ route($item['route']) }}"
                               class="block px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs($item['match']) ? 'bg-indigo-500/20 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    @else
                        @php
                            $officerNav = [
                                ['route' => 'officer.dashboard', 'label' => 'My Visitors', 'match' => 'officer.dashboard'],
                            ];
                        @endphp
                        @foreach($officerNav as $item)
                            <a href="{{ route($item['route']) }}"
                               class="block px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs($item['match']) ? 'bg-indigo-500/20 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    @endif
                @endauth
            </nav>

            @auth
            <div class="border-t border-slate-800 p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-xs font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="text-sm min-w-0">
                        <p class="font-medium text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ auth()->user()->isAdmin() ? 'Admin' : 'Officer' }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-xs text-slate-300 hover:text-white bg-slate-800 hover:bg-slate-700 rounded-lg py-2 transition-colors">
                        Sign out
                    </button>
                </form>
            </div>
            @endauth

            <p class="px-4 py-3 text-center text-[11px] text-slate-500 border-t border-slate-800">
                Designed by Arx Amani Technologies Limited
            </p>
        </aside>

        <div class="fixed inset-0 bg-black/40 z-30 lg:hidden" x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"></div>

        {{-- Main --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 flex items-center gap-4 px-4 lg:px-8">
                <button class="lg:hidden text-slate-500" @click="sidebarOpen = !sidebarOpen">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-lg font-semibold text-slate-800">@yield('title', 'Dashboard')</h1>
            </header>

            <main class="flex-1 p-4 lg:p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm px-4 py-3">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm px-4 py-3">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
