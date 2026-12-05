<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @isset($title)
            {{ ucfirst($title) }} -
        @endisset
        {{ config('app.name', 'Laravel') }}
    </title>

    @vite(['resources/css/blog.css', 'resources/js/blog.js'])

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-900 antialiased min-h-screen flex flex-col">
    {{-- Top Bar --}}
    <nav x-data="{ mobileNav: false }"
        class="sticky top-0 z-40 w-full bg-blue-600/95 backdrop-blur border-b border-blue-700/30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-4">

            <div class="flex items-center gap-4 sm:gap-6">
                {{-- Mobile Menu Toggle --}}
                @if ($pages_nav->isNotEmpty())
                    <button @click="mobileNav = !mobileNav"
                        class="md:hidden p-1.5 rounded-lg text-white/90 hover:text-white hover:bg-white/10 focus:outline-none">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                @endif

                {{-- Logo --}}
                <a href="{{ route('webhome') }}"
                    class="font-bold text-white text-lg tracking-tight hover:text-blue-100 transition-colors">
                    {{ config('app.name') }}
                </a>

                {{-- Links --}}
                <ul class="hidden md:flex items-center gap-4 text-sm font-medium text-slate-100">
                    @foreach ($pages_nav as $page)
                        <li>
                            <a href="{{ route('page.show', $page->slug) }}"
                                class="px-2.5 py-1.5 rounded-lg transition-colors text-slate-100/90 hover:text-white hover:bg-white/10">
                                {{ $page->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="flex items-center gap-4">
                {{-- Social Icons --}}
                @if ($setting)
                    <div class="hidden md:flex items-center gap-3">
                        @if ($setting->url_fb)
                            <a href="{{ $setting->url_fb }}" target="_blank" class="text-white/80 hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M22 12.07C22 6.48 17.52 2 12 2S2 6.48 2 12.07C2 17.1 5.66 21.24 10.44 22v-6.99H7.9v-2.94h2.54V9.84c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.23.2 2.23.2v2.45h-1.25c-1.23 0-1.62.77-1.62 1.56v1.88h2.76l-.44 2.94h-2.32V22C18.34 21.24 22 17.1 22 12.07z" />
                                </svg>
                            </a>
                        @endif

                        @if ($setting->url_insta)
                            <a href="{{ $setting->url_insta }}" target="_blank" class="text-white/80 hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M7 2C4.243 2 2 4.243 2 7v10c0 2.757 2.243 5 5 5h10c2.757 0 5-2.243 5-5V7c0-2.757-2.243-5-5-5H7zm10 2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h10zm-5 3a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 2a3 3 0 1 1 0 6 3 3 0 0 1 0-6zm4.5-.25a1.25 1.25 0 1 0 0-2.5 1.25 1.25 0 0 0 0 2.5z" />
                                </svg>
                            </a>
                        @endif

                        @if ($setting->url_twitter)
                            <a href="{{ $setting->url_twitter }}" target="_blank"
                                class="text-white/80 hover:text-white">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M22.46 6c-.77.35-1.6.58-2.46.69A4.29 4.29 0 0 0 21.86 4a8.59 8.59 0 0 1-2.72 1.04A4.28 4.28 0 0 0 11.14 8c0 .34.04.68.12 1A12.17 12.17 0 0 1 3.16 4.9a4.28 4.28 0 0 0 1.32 5.71 4.27 4.27 0 0 1-1.94-.54v.05a4.28 4.28 0 0 0 3.43 4.2 4.29 4.29 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.97A8.59 8.59 0 0 1 2 19.54a12.1 12.1 0 0 0 6.56 1.92c7.88 0 12.2-6.53 12.2-12.2 0-.19 0-.38-.01-.57A8.72 8.72 0 0 0 22.46 6z" />
                                </svg>
                            </a>
                        @endif

                        @if ($setting->url_linkedin)
                            <a href="{{ $setting->url_linkedin }}" target="_blank"
                                class="text-white/80 hover:text-white">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M6.94 6.5A2.44 2.44 0 1 1 7 1.62a2.44 2.44 0 0 1-.06 4.88zM4.5 8h5v12h-5zm7 0h4.8v1.75h.07c.67-1.27 2.32-2.6 4.78-2.6C22.44 7.15 24 9 24 12.36V20h-5v-7.1c0-1.84-.66-3.1-2.3-3.1-1.25 0-2 .84-2.33 1.66-.12.3-.15.71-.15 1.13V20h-5z" />
                                </svg>
                            </a>
                        @endif
                    </div>
                @endif

                {{-- Auth --}}
                @auth
                    @can('admin-login')
                        <a href="{{ route('admin.index') }}"
                            class="px-3 py-1.5 sm:px-4 sm:py-2 bg-emerald-500 text-white text-xs sm:text-sm font-semibold rounded-lg shadow-sm hover:bg-emerald-600 transition">
                            Dashboard
                        </a>
                    @endcan

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button
                            class="px-3 py-1.5 sm:px-4 sm:py-2 bg-red-500 text-white text-xs sm:text-sm font-semibold rounded-lg shadow-sm hover:bg-red-600 transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('register') }}"
                        class="px-3 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-semibold rounded-lg shadow-sm transition {{ request()->routeIs('register') ? 'bg-white text-blue-700' : 'bg-blue-100 text-blue-800 hover:bg-blue-200' }}">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                        class="px-3 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-semibold rounded-lg shadow-sm transition {{ request()->routeIs('login') ? 'bg-white text-blue-700' : 'bg-blue-500 text-white hover:bg-blue-400' }}">
                        Login
                    </a>
                @endauth
            </div>
        </div>

        {{-- Mobile Nav Drawer --}}
        @if ($pages_nav->isNotEmpty())
            <div x-show="mobileNav" x-transition style="display: none;"
                class="md:hidden border-t border-white/10 bg-blue-700/95 px-4 py-3 space-y-1">
                @foreach ($pages_nav as $page)
                    <a href="{{ route('page.show', $page->slug) }}"
                        class="block px-3 py-2 rounded-lg text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white">
                        {{ $page->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </nav>

    {{-- Main Auth Card --}}
    <main class="flex-1 flex flex-col justify-center items-center px-4 sm:px-6 py-12">
        <div class="w-full max-w-md">
            <div class="text-center mb-6">
                <a href="{{ route('webhome') }}"
                    class="inline-block text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight hover:text-blue-600 transition-colors">
                    {{ $setting?->site_name ?? config('app.name') }}
                </a>
                @if ($setting?->description)
                    <p class="mt-1.5 text-sm text-slate-500">
                        {{ $setting->description }}
                    </p>
                @endif
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                {{ $slot }}
            </div>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-white border-t mt-auto">
        <div class="max-w-7xl mx-auto px-6 py-8 text-center text-sm text-gray-600">
            @if ($pages_footer->isNotEmpty())
                <p class="mb-4">
                    @foreach ($pages_footer as $page)
                        <a href="{{ route('page.show', $page->slug) }}"
                            class="px-3 transition-colors hover:text-gray-800">
                            {{ $page->name }}
                        </a>
                    @endforeach
                </p>
            @endif

            <p class="text-gray-500 text-xs">
                &copy; {{ $setting?->copy_rights ?? date('Y') . ' ' . config('app.name') }}
            </p>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/js/all.min.js"></script>
</body>

</html>
