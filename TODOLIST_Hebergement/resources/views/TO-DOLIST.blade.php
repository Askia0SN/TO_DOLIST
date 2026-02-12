<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('TO-DO List') }}
            </h2>
            <a href="{{ route('todos.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                {{ __('New Task') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($todos->isEmpty())
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-500 dark:text-gray-400 text-center">
                        {{ __('No tasks yet. Create your first one!') }}
                    </div>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($todos as $todo)
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-gray-900 dark:text-gray-100">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3">
                                            <form method="POST" action="{{ route('todos.update', $todo) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="completed" value="{{ $todo->completed ? 0 : 1 }}">
                                                <button type="submit" class="flex items-center space-x-2">
                                                    <input type="checkbox" {{ $todo->completed ? 'checked' : '' }} class="rounded">
                                                </button>
                                            </form>
                                            <div>
                                                <h3 class="font-semibold text-lg {{ $todo->completed ? 'line-through text-gray-500' : '' }}">
                                                    {{ $todo->title }}
                                                </h3>
                                                @if ($todo->description)
                                                    <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">
                                                        {{ $todo->description }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="{{ route('todos.edit', $todo) }}" class="inline-flex items-center px-3 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-500 active:bg-blue-900 transition ease-in-out duration-150">
                                            {{ __('Edit') }}
                                        </a>
                                        <form method="POST" action="{{ route('todos.destroy', $todo) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:bg-red-500 active:bg-red-900 transition ease-in-out duration-150" onclick="return confirm('Are you sure?')">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>