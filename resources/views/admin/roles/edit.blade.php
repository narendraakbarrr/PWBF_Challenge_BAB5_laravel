{{-- File: resources/views/admin/roles/edit.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Role: {{ ucfirst($role->name) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('admin.roles.update', $role) }}">
                    @csrf
                    @method('PUT')

                    {{-- Nama Role --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Role</label>
                        <input type="text" name="name" value="{{ old('name', $role->name) }}"
                            class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Permissions --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Permissions</label>

                        {{-- Grouping permissions by category --}}
                        @php
                            $grouped = [
                                'USER MANAGEMENT' => ['view-users', 'edit-users', 'delete-users'],
                                'ROLE MANAGEMENT' => ['view-roles', 'create-roles', 'edit-roles', 'delete-roles'],
                                'DASHBOARD' => ['view-dashboard'],
                            ];
                        @endphp

                        @foreach ($grouped as $category => $permissionNames)
                            <div class="mb-4 p-4 border rounded bg-gray-50">
                                <h3 class="text-sm font-semibold text-gray-700 mb-3">{{ $category }}</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach ($permissionNames as $permName)
                                        @php
                                            $permission = $permissions->firstWhere('name', $permName);
                                        @endphp
                                        @if ($permission)
                                            <div class="flex items-center">
                                                <input type="checkbox" name="permissions[]"
                                                    value="{{ $permission->id }}"
                                                    id="perm_{{ $permission->id }}"
                                                    {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}
                                                    class="w-4 h-4 rounded border-gray-300">
                                                <label for="perm_{{ $permission->id }}"
                                                    class="ml-2 text-sm text-gray-700 cursor-pointer">
                                                    {{ str_replace('-', ' ', ucwords($permission->name)) }}
                                                </label>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        @error('permissions')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-3">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.roles.index') }}"
                            class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
