<x-admin-layout>
    <div class="space-y-8 pb-8">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Dashboard</h1>
                <p class="text-sm text-slate-500 mt-1">Overview of your blog content, users, and recent activity.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}" target="_blank"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition shadow-sm">
                    <i class="fas fa-external-link-alt text-xs text-slate-400"></i>
                    <span>View Site</span>
                </a>
                <a href="{{ route('admin.post.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 text-sm font-semibold text-white hover:bg-blue-700 transition shadow-sm">
                    <i class="fas fa-plus text-xs"></i>
                    <span>New Post</span>
                </a>
            </div>
        </div>

        <!-- Statistics Grid -->
        @php
            $colorMap = [
                'blue' => 'bg-blue-50 text-blue-600 ring-blue-100',
                'indigo' => 'bg-indigo-50 text-indigo-600 ring-indigo-100',
                'emerald' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
                'amber' => 'bg-amber-50 text-amber-600 ring-amber-100',
                'rose' => 'bg-rose-50 text-rose-600 ring-rose-100',
            ];
        @endphp

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
            @foreach ($statistics as $stat)
                @php
                    $accent = $colorMap[$stat['color'] ?? 'blue'] ?? $colorMap['blue'];
                @endphp
                <div
                    class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md hover:border-slate-300/80 transition flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-slate-500">{{ $stat['label'] }}</span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl ring-1 {{ $accent }}">
                            <i class="{{ $stat['icon'] ?? 'fas fa-chart-bar' }} text-base"></i>
                        </span>
                    </div>
                    <div class="mt-4 flex items-baseline justify-between">
                        <span class="text-3xl font-bold text-slate-900 tracking-tight">
                            {{ number_format($stat['value']) }}
                        </span>
                        @if (!empty($stat['route']))
                            <a href="{{ $stat['route'] }}"
                                class="text-xs font-medium text-blue-600 hover:text-blue-700 inline-flex items-center gap-1">
                                <span>Manage</span>
                                <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Recent Posts & Quick Actions -->
        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Recent Posts -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <i class="fas fa-clock text-blue-600"></i>
                        <h2 class="text-base font-semibold text-slate-900">Recent Posts</h2>
                    </div>
                    <a href="{{ route('admin.post.index') }}"
                        class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                        View all
                    </a>
                </div>

                @if ($recent_posts->isEmpty())
                    <div class="p-8 text-center text-slate-500 text-sm">
                        No posts yet. <a href="{{ route('admin.post.create') }}"
                            class="text-blue-600 font-medium hover:underline">Create your first post</a>.
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($recent_posts as $post)
                            <div class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('admin.post.edit', $post) }}"
                                        class="text-sm font-semibold text-slate-800 hover:text-blue-600 truncate block">
                                        {{ $post->title }}
                                    </a>
                                    <div class="flex flex-wrap items-center gap-2 mt-1 text-xs text-slate-500">
                                        @if ($post->category)
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-medium">
                                                {{ $post->category->name }}
                                            </span>
                                        @endif
                                        @if ($post->user)
                                            <span>by {{ $post->user->name }}</span>
                                        @endif
                                        <span>&middot; {{ $post->created_at?->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <a href="{{ route('admin.post.edit', $post) }}"
                                    class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 bg-slate-100 hover:bg-blue-50 hover:text-blue-600 transition">
                                    <i class="fas fa-pen text-[10px]"></i>
                                    <span>Edit</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2.5 mb-4">
                        <i class="fas fa-bolt text-amber-500"></i>
                        <h2 class="text-base font-semibold text-slate-900">Quick Actions</h2>
                    </div>
                    <div class="space-y-2.5">
                        <a href="{{ route('admin.post.create') }}"
                            class="flex items-center justify-between p-3 rounded-xl border border-slate-200/80 hover:border-blue-300 hover:bg-blue-50/50 transition group">
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                    <i class="fas fa-plus text-sm"></i>
                                </span>
                                <div>
                                    <div class="text-sm font-semibold text-slate-800 group-hover:text-blue-700">Write a Post</div>
                                    <div class="text-xs text-slate-500">Publish new blog content</div>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-xs text-slate-400 group-hover:text-blue-600"></i>
                        </a>

                        @can('admin-only')
                            <a href="{{ route('admin.category.index') }}"
                                class="flex items-center justify-between p-3 rounded-xl border border-slate-200/80 hover:border-indigo-300 hover:bg-indigo-50/50 transition group">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                                        <i class="fas fa-folder text-sm"></i>
                                    </span>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-800 group-hover:text-indigo-700">Categories</div>
                                        <div class="text-xs text-slate-500">Organize post topics</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-xs text-slate-400 group-hover:text-indigo-600"></i>
                            </a>

                            <a href="{{ route('admin.setting.index') }}"
                                class="flex items-center justify-between p-3 rounded-xl border border-slate-200/80 hover:border-slate-300 hover:bg-slate-50 transition group">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                                        <i class="fas fa-cog text-sm"></i>
                                    </span>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-800">Site Settings</div>
                                        <div class="text-xs text-slate-500">Configure blog preferences</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right text-xs text-slate-400"></i>
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
