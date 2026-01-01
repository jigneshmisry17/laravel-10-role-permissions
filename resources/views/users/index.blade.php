<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Users') }}
            </h2>

            {{-- ADD BUTTON --}}
            @can("create users")
            <a href="{{ route('users.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                + Add User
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
                                    <th class="px-6 py-3 border text-left">User Name</th>
                                    <th class="px-6 py-3 border text-left">User Email</th>
                                    <th class="px-6 py-3 border text-center w-48">Created At</th>
                                    <th class="px-6 py-3 border text-center w-48">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($users as $user)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 border">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="px-6 py-4 border">
                                            {{ $user->name }}
                                        </td>
                                        <td class="px-6 py-4 border">
                                            {{ $user->email }}
                                        </td>
                                        <td class="px-6 py-4 border text-center">
                                            {{ $user->created_at->format('Y-m-d H:i') }}
                                        </td>
                                        <td class="px-6 py-4 border">
                                            <div class="flex justify-center gap-2">
                                                @can("edit users")
                                                <a href="{{ route('users.edit', $user->id) }}"
                                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm">
                                                    Edit
                                                </a>
                                                @endcan

                                                <!-- <form method="POST"
                                                      action="{{ route('users.destroy', $user->id) }}"
                                                      class="inline-flex"
                                                      onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-md text-sm">
                                                        Delete
                                                    </button>
                                                </form> -->
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-6 text-gray-500">
                                            No permissions found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
