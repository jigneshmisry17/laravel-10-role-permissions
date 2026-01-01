<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Roles / Edit') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('roles.update', $role->id) }}">
                        @csrf
                        @method('PUT')

                        <!-- Role Name -->
                        <div>
                            <x-input-label for="name" :value="__('Role Name')" />
                            <x-text-input
                                id="name"
                                class="block mt-1 w-full"
                                type="text"
                                name="name"
                                :value="old('name', $role->name)"
                                autofocus
                            />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Permissions -->
                        <div class="mt-4">
                            <x-input-label for="permissions" :value="__('Permissions')" />

                            <div class="mt-2 grid grid-cols-2 gap-2">
                                @foreach ($permissions as $permission)
                                    <label class="flex items-center">
                                        <input
                                            type="checkbox"
                                            name="permissions[]"
                                            value="{{ $permission->name }}"
                                            class="mr-2"
                                            {{ in_array($permission->name, $role->permissions->pluck('name')->toArray()) ? 'checked' : '' }}
                                        >
                                        {{ $permission->name }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-6">
                            <x-primary-button>
                                {{ __('Update Role') }}
                            </x-primary-button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
