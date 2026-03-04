<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Student Management System') }} - {{ $title ?? '' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
</head>

<body>
    <main class="w-full relative flex min-h-screen" x-data="{ sidebarOpen: false }">
        <div class="lg:hidden fixed top-4 left-4 z-50">
            <button @click="sidebarOpen = !sidebarOpen"
                class="p-2 bg-white border border-zinc-200 rounded-lg shadow-sm text-zinc-600">
                <svg x-show="!sidebarOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
                <svg x-show="sidebarOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-40 w-[280px] lg:static lg:w-[20%] bg-white border-r border-zinc-200 flex flex-col h-screen transition-transform duration-300 ease-in-out shadow-sm">

            <div class="p-6 border-b border-zinc-100">
                <div class="flex items-center gap-3">
                    <div
                        class="w-8 h-8 rounded bg-black flex items-center justify-center shadow-lg shadow-amber-500/20">
                        <span class="text-amber-500 font-serif italic text-lg leading-none">S</span>
                    </div>
                    <span class="font-bold text-zinc-900 tracking-tight uppercase text-xs">Management</span>
                </div>
            </div>

            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <a href="{{ route('home.dashboard-page') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl {{ Request::is('admin/dashboard') ? 'bg-amber-50 text-amber-600 font-semibold' : 'text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900' }} group transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('student.create-student-page') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl {{ Request::is('admin/students/create') ? 'bg-amber-50 text-amber-600 font-semibold' : 'text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900' }} transition-all group">
                    <svg class="w-5 h-5 group-hover:text-amber-500" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>New Student</span>
                </a>

                <a href="{{ route('student.student-table-page') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl {{ Request::is('admin/students') ? 'bg-amber-50 text-amber-600 font-semibold' : 'text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900' }} transition-all group">
                    <svg class="w-5 h-5 group-hover:text-amber-500" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span>Students List</span>
                </a>

                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 font-medium transition-all group">
                    <svg class="w-5 h-5 group-hover:text-amber-500" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>Settings</span>
                </a>
            </nav>

            <div class="mt-auto p-4 border-t border-zinc-100">
                <div class="flex items-center gap-3 p-2 bg-zinc-50 rounded-lg">
                    <div
                        class="w-10 h-10 rounded-full bg-zinc-200 flex items-center justify-center font-bold text-zinc-600">
                        {{ substr(auth()->user()->username ?? 'AD', 0, 2) }}
                    </div>
                    <div class="flex-1 overflow-hidden">
                        <p class="text-sm font-bold text-zinc-900 truncate">{{ auth()->user()->username ?? 'Admin' }}
                        </p>
                        <p class="text-xs text-zinc-500 truncate">{{ auth()->user()->email ?? 'admin@test.com' }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('auth.logout') }}" class="mt-4">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-4 py-2 text-xs font-bold text-zinc-400 hover:text-red-500 transition-colors uppercase tracking-wider">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            class="fixed inset-0 bg-zinc-900/40 backdrop-blur-sm z-30 lg:hidden"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        </div>

        <section class="flex-1 p-6 bg-zinc-50 min-w-0 overflow-x-hidden h-screen">
            {{ $slot }}
        </section>
    </main>
</body>

</html>
