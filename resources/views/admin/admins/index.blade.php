@extends('admin.layouts.app')

@section('title', 'Admins')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-xl font-bold text-gray-800">Admins</h2>
    <a href="{{ route('admin.admins.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
        + Add New
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3 font-semibold text-gray-600">#</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Name</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Email</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Role</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Status</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Last Login</th>
                <th class="px-4 py-3 font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($admins as $admin)
                <tr class="hover:bg-gray-50" x-data="{ confirmDelete: false }">
                    <td class="px-4 py-3 text-gray-500">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $admin->name }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $admin->email }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $admin->role === 'super_admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ ucfirst(str_replace('_', ' ', $admin->role)) }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $admin->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($admin->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs">
                        {{ $admin->last_login_at ? $admin->last_login_at->diffForHumans() : 'Never' }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.admins.edit', $admin) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>

                            @if (auth()->guard('admin')->id() !== $admin->id)
                                <button @click="confirmDelete = true" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>

                                <div x-show="confirmDelete" x-cloak
                                     class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
                                     @click.self="confirmDelete = false">
                                    <div class="bg-white rounded-xl p-6 max-w-sm mx-4 shadow-xl">
                                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Delete Admin</h3>
                                        <p class="text-sm text-gray-600 mb-4">Are you sure you want to delete "{{ $admin->name }}"?</p>
                                        <div class="flex items-center justify-end gap-3">
                                            <button @click="confirmDelete = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">Cancel</button>
                                            <form method="POST" action="{{ route('admin.admins.destroy', $admin) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">No admins found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
