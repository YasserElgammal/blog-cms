<x-admin-layout>
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold text-gray-800">Categories</h1>
                <p class="text-sm text-gray-500 mt-1">Manage and organize your categories efficiently.</p>
            </div>
            <a href="{{ route('admin.category.create') }}"
                class="shrink-0 self-start sm:self-auto inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg shadow hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i> Add Category
            </a>
        </div>

            <!-- Table -->
            <div class="bg-white shadow-sm rounded-xl overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm text-gray-700">
                        <thead class="bg-gray-100 text-gray-700 uppercase text-xs font-semibold tracking-wider">
                            <tr>
                                <th class="py-4 px-6">#</th>
                                <th class="py-4 px-6">Name</th>
                                <th class="py-4 px-6">Slug</th>
                                <th class="py-4 px-6">Parent</th>
                                <th class="py-4 px-6">Children</th>
                                <th class="py-4 px-6">Added By</th>
                                <th class="py-4 px-6 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($categories as $category)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-3 px-6 font-medium text-gray-800">{{ $category->id }}</td>
                                    <td class="py-3 px-6">{{ $category->name }}</td>
                                    <td class="py-3 px-6 text-gray-500">{{ $category->slug }}</td>
                                    <td class="py-3 px-6">{{ optional($category->parent)->name ?? '—' }}</td>
                                    <td class="py-3 px-6">
                                        <span class="inline-flex items-center text-xs font-medium px-2 py-1 bg-blue-50 text-blue-700 rounded-full">
                                            {{ $category->children_count ?? $category->children->count() }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-6">{{ optional($category->user)->name ?? '—' }}</td>
                                    <td class="py-3 px-6 text-right space-x-2">
                                        <a href="{{ route('admin.category.edit', $category->id) }}"
                                           class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-green-700 bg-green-100 rounded-md hover:bg-green-200 transition">
                                            <i class="fas fa-edit mr-1"></i> Edit
                                        </a>

                                        <form action="{{ route('admin.category.destroy', $category->id) }}"
                                              method="POST" class="inline"
                                              onsubmit="return confirm('Are you sure you want to delete this category?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-red-700 bg-red-100 rounded-md hover:bg-red-200 transition">
                                                <i class="fas fa-trash mr-1"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-6 text-center text-gray-500">No categories found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
