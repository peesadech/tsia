@extends('admin.layouts.app')

@section('title', 'Works')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-xl font-bold text-gray-800">Works</h2>
    <a href="{{ route('admin.works.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
        + Add New
    </a>
</div>

{{-- Filters --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
    <form method="GET" action="{{ route('admin.works.index') }}" class="flex flex-wrap items-center gap-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search works..."
               class="flex-1 min-w-[200px] px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">

        <select name="illustrator_id" class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            <option value="">All Illustrators</option>
            @foreach ($illustrators as $illustrator)
                <option value="{{ $illustrator->id }}" {{ request('illustrator_id') == $illustrator->id ? 'selected' : '' }}>{{ $illustrator->name }}</option>
            @endforeach
        </select>

        <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            <option value="">All Status</option>
            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
        </select>

        <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium px-4 py-2 rounded-lg transition">Filter</button>
        @if(request()->hasAny(['search', 'illustrator_id', 'status']))
            <a href="{{ route('admin.works.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Clear</a>
        @endif
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3 font-semibold text-gray-600">#</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Thumbnail</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Title</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Illustrator</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Year</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Status</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Sort</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($works as $work)
                <tr class="hover:bg-gray-50" x-data="{ confirmDelete: false }">
                    <td class="px-4 py-3 text-gray-500">{{ $loop->iteration + ($works->currentPage() - 1) * $works->perPage() }}</td>
                    <td class="px-4 py-3">
                        @if ($work->thumbnail_image)
                            <img src="{{ asset('storage/' . $work->thumbnail_image) }}" alt="{{ $work->title }}" class="w-12 h-12 rounded object-cover">
                        @else
                            <div class="w-12 h-12 rounded bg-gray-200 flex items-center justify-center text-gray-400 text-xs">N/A</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $work->title }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $work->illustrator->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $work->year }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $work->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($work->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $work->sort_order }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.works.edit', $work) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                            <a href="{{ route('admin.galleries.index', $work) }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium">Gallery</a>

                            <button @click="confirmDelete = true" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>

                            <div x-show="confirmDelete" x-cloak
                                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
                                 @click.self="confirmDelete = false">
                                <div class="bg-white rounded-xl p-6 max-w-sm mx-4 shadow-xl">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Delete Work</h3>
                                    <p class="text-sm text-gray-600 mb-4">Are you sure you want to delete "{{ $work->title }}"? This action cannot be undone.</p>
                                    <div class="flex items-center justify-end gap-3">
                                        <button @click="confirmDelete = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">Cancel</button>
                                        <form method="POST" action="{{ route('admin.works.destroy', $work) }}">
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
                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">No works found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($works->hasPages())
    <div class="mt-6">
        {{ $works->withQueryString()->links() }}
    </div>
@endif
@endsection
