<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create New Article') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('articles.store') }}" method="POST">
                        @csrf {{-- Security token required by Laravel --}}
                        
                        {{-- Title Input --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Title</label>
                            <input type="text" name="title" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                        </div>

                        {{-- Content Input --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Content</label>
                            <textarea name="content" rows="5" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required></textarea>
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit" style="background-color: green; color: white; padding: 10px 20px; border-radius: 5px;">
                            Save Article
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>