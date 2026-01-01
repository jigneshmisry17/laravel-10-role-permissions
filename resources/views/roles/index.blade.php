<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Roles') }}
            </h2>

            {{-- ADD BUTTON --}}
            @can("create roles")
            <a href="{{ route('roles.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                + Add Roles
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <div class="overflow-x-auto">
                        <table class="min-w-full w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 border w-16">#</th>
                                    <th class="px-6 py-3 border text-left">Role Name</th>
                                    <th class="px-6 py-3 border text-left">Permissions</th>
                                    <th class="px-6 py-3 border text-left">Created At</th>
                                    <th class="px-6 py-3 border text-center w-48">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($roles as $role)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 border">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="px-6 py-4 border">
                                            {{ $role->name }}
                                        </td>
                                        <td class="px-6 py-4 border">
                                            @foreach($role->permissions as $permission)
                                                <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full mr-1 mb-1">
                                                    {{ $permission->name }}
                                                </span>
                                            @endforeach
                                        </td>

                                        <td class="px-6 py-4 border">
                                            {{ $role->created_at->format('Y-m-d h:i A') }}
                                        </td>

                                        <td class="px-6 py-4 border">
                                            <div class="flex justify-center gap-2">
                                                @can("edit roles")
                                                <a href="{{ route('roles.edit', $role->id) }}"
                                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md text-sm font-medium">
                                                    Edit
                                                </a>
                                                @endcan
                                                @can("delete roles")
                                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this role?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-md text-sm font-medium">
                                                        Delete
                                                    </button>
                                                </form>
                                                @endcan
                                               
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-6 text-gray-500">
                                            No Roles found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $roles->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
