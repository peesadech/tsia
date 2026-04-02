@extends('admin.layouts.app')

@section('title', 'Illustrators')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-xl font-bold text-gray-800">Illustrators</h2>
    <a href="{{ route('admin.illustrators.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
        + Add New
    </a>
</div>

{{-- Search --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
    <form method="GET" action="{{ route('admin.illustrators.index') }}" class="flex items-center gap-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search illustrators..."
               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium px-4 py-2 rounded-lg transition">Search</button>
        @if(request('search'))
            <a href="{{ route('admin.illustrators.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Clear</a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3 font-semibold text-gray-600">#</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Image</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Name</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Title</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Status</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Sort Order</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($illustrators as $illustrator)
                <tr class="hover:bg-gray-50" x-data="{ confirmDelete: false }">
                    <td class="px-4 py-3 text-gray-500">{{ $loop->iteration + ($illustrators->currentPage() - 1) * $illustrators->perPage() }}</td>
                    <td class="px-4 py-3">
                        @if ($illustrator->profile_image)
                            <img src="{{ asset('storage/' . $illustrator->profile_image) }}" alt="{{ $illustrator->name }}" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-400 text-xs">N/A</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $illustrator->name }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $illustrator->title }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $illustrator->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($illustrator->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $illustrator->sort_order }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.illustrators.edit', $illustrator) }}"
                               class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>

                            <button @click="confirmDelete = true" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>

                            {{-- Delete Confirmation Modal --}}
                            <div x-show="confirmDelete" x-cloak
                                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
                                 @click.self="confirmDelete = false">
                                <div class="bg-white rounded-xl p-6 max-w-sm mx-4 shadow-xl">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Delete Illustrator</h3>
                                    <p class="text-sm text-gray-600 mb-4">Are you sure you want to delete "{{ $illustrator->name }}"? This action cannot be undone.</p>
                                    <div class="flex items-center justify-end gap-3">
                                        <button @click="confirmDelete = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">Cancel</button>
                                        <form method="POST" action="{{ route('admin.illustrators.destroy', $illustrator) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">No illustrators found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
@if ($illustrators->hasPages())
    <div class="mt-6">
        {{ $illustrators->withQueryString()->links() }}
    </div>
@endif
@endsection
