<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog CMS - Admin Panel</title>
    <meta name="author" content="Yasser Elgammal">
    <meta name="description" content="Admin panel for managing blog content and settings.">
    <!-- Tailwind -->
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    @stack('head')
</head>

<body class="bg-slate-50 font-family-karla text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm md:hidden" style="display: none;"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
        class="-translate-x-full md:translate-x-0 fixed inset-y-0 left-0 w-64 z-50 flex flex-col justify-between bg-gradient-to-b from-blue-700 via-blue-700 to-indigo-800 text-white shadow-xl transition-transform duration-200 ease-in-out overflow-y-auto">
        <div>
            <div class="p-5 border-b border-white/10">
                <div class="flex items-center justify-between">
                    <a href="{{ route('admin.index') }}"
                        class="flex items-center gap-2.5 text-white text-2xl font-bold tracking-tight hover:text-blue-100 transition">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/15 text-white">
                            <i class="fas fa-feather-alt text-base"></i>
                        </span>
                        <span>
                            @can('admin-only')
                                Admin
                            @else
                                Writer
                            @endcan
                        </span>
                    </a>
                    <button @click="sidebarOpen = false"
                        class="md:hidden p-1.5 rounded-lg text-white/80 hover:text-white hover:bg-white/10 focus:outline-none">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <a href="{{ route('admin.post.create') }}"
                    class="mt-4 w-full bg-white text-blue-700 font-semibold py-2.5 px-4 rounded-xl shadow-sm hover:bg-blue-50 hover:shadow transition flex items-center justify-center gap-2 text-sm">
                    <i class="fas fa-plus"></i>
                    <span>New Post</span>
                </a>
            </div>

            <nav class="p-3 space-y-1 text-sm font-medium">
                <a href="{{ route('admin.index') }}"
                    class="{{ request()->routeIs('admin.index') ? 'bg-white/15 text-white shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition">
                    <i class="fas fa-tachometer-alt w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>
                @can('admin-only')
                    <a href="{{ route('admin.category.index') }}"
                        class="{{ request()->routeIs('*.category.*') ? 'bg-white/15 text-white shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition">
                        <i class="fas fa-folder w-5 text-center"></i>
                        <span>Categories</span>
                    </a>
                @endcan
                <a href="{{ route('admin.post.index') }}"
                    class="{{ request()->routeIs('*.post.*') ? 'bg-white/15 text-white shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition">
                    <i class="fas fa-newspaper w-5 text-center"></i>
                    <span>Posts</span>
                </a>
                <a href="{{ route('admin.tag.index') }}"
                    class="{{ request()->routeIs('*.tag.*') ? 'bg-white/15 text-white shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition">
                    <i class="fas fa-tag w-5 text-center"></i>
                    <span>Tags</span>
                </a>
                @can('admin-only')
                    <a href="{{ route('admin.page.index') }}"
                        class="{{ request()->routeIs('*.page.*') ? 'bg-white/15 text-white shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition">
                        <i class="far fa-file-alt w-5 text-center"></i>
                        <span>Pages</span>
                    </a>
                    <a href="{{ route('admin.role.index') }}"
                        class="{{ request()->routeIs('*.role.*') ? 'bg-white/15 text-white shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition">
                        <i class="fas fa-user-shield w-5 text-center"></i>
                        <span>Roles</span>
                    </a>
                    <a href="{{ route('admin.user.index') }}"
                        class="{{ request()->routeIs('*.user.*') ? 'bg-white/15 text-white shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition">
                        <i class="fas fa-users w-5 text-center"></i>
                        <span>Users</span>
                    </a>
                    <a href="{{ route('admin.setting.index') }}"
                        class="{{ request()->routeIs('*.setting.*') ? 'bg-white/15 text-white shadow-sm' : 'text-blue-100 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition">
                        <i class="fas fa-cog w-5 text-center"></i>
                        <span>Settings</span>
                    </a>
                @endcan
            </nav>
        </div>

        <div class="p-3 border-t border-white/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="w-full text-blue-100 hover:text-white hover:bg-white/10 flex items-center justify-center gap-2 py-2.5 px-3.5 rounded-xl text-sm font-medium transition">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Wrapper -->
    <div class="w-full md:pl-64 flex flex-col min-h-screen">

        <!-- Fixed Header -->
        <header
            class="sticky top-0 bg-white/95 backdrop-blur border-b border-slate-200 z-30 flex items-center justify-between py-3 px-4 sm:px-6">
            <div class="flex items-center gap-3 flex-1 max-w-lg">
                <!-- Mobile Menu Toggle -->
                <button @click="sidebarOpen = true"
                    class="md:hidden p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none">
                    <i class="fas fa-bars text-lg"></i>
                </button>

                <!-- Search -->
                <form action="{{ route('admin.post.search') }}" method="GET" class="w-full">
                    <div
                        class="flex items-center bg-slate-100 rounded-xl px-3.5 py-2 border border-transparent focus-within:bg-white focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20 transition">
                        <i class="fas fa-search text-slate-400 text-sm mr-2.5"></i>
                        <input
                            class="bg-transparent border-none text-sm text-slate-700 placeholder-slate-400 focus:outline-none w-full"
                            type="text" placeholder="Search posts..." name="search" value="{{ old('search') }}">
                    </div>
                    @error('search')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </form>
            </div>

            <!-- Profile Menu -->
            <div x-data="{ isOpen: false }" @click.away="isOpen = false" class="relative ml-4">
                <button @click="isOpen = !isOpen"
                    class="flex items-center gap-2 rounded-full p-0.5 border-2 border-slate-200 hover:border-blue-400 focus:outline-none transition">
                    <img src="{{ $user_avatar }}" alt="User avatar" class="w-9 h-9 rounded-full object-cover">
                </button>
                <div x-show="isOpen" x-transition
                    class="absolute right-0 mt-2 w-44 bg-white rounded-xl shadow-lg border border-slate-100 py-1.5 z-50"
                    style="display: none;">
                    <a href="{{ route('admin.account.index') }}"
                        class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition">
                        <i class="fas fa-user-circle w-4 text-slate-400"></i> Account
                    </a>
                    <a href="https://yasserelgammal.github.io" target="_blank"
                        class="flex items-center gap-2.5 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition">
                        <i class="fas fa-life-ring w-4 text-slate-400"></i> Support
                    </a>
                    <div class="my-1 border-t border-slate-100"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            class="flex items-center gap-2.5 px-4 py-2 text-sm text-red-600 hover:bg-red-50 w-full text-left transition">
                            <i class="fas fa-sign-out-alt w-4"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 pb-20">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="fixed bottom-0 left-0 md:left-64 right-0 bg-white border-t border-slate-200 text-xs text-slate-500 text-center md:text-right py-3 px-6 z-30">
            ControlPanel by <a target="_blank" href="https://davidgrzyb.com" class="underline hover:text-slate-700">David Grzyb</a> |
            Developed by <a target="_blank" href="https://yasserelgammal.github.io" class="underline hover:text-slate-700">Yasser Elgammal</a>.
        </footer>

    </div>

    <!-- Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/js/all.min.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"
        integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    @if (session('message'))
        <script>
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right"
            };
            toastr.success("{{ session('message') }}");
        </script>
    @endif

    @if (session('error'))
        <script>
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right"
            };
            toastr.error("{{ session('error') }}");
        </script>
    @endif
    @stack('scripts')
</body>

</html>
