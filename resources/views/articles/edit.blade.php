<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Article
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- The Form points to the UPDATE route --}}
                    <form action="{{ route('articles.update', $article->id) }}" method="POST">
                        @csrf
                        @method('PUT') {{-- This tells Laravel to use the UPDATE method --}}
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Title</label>
                            <input type="text" name="title" value="{{ $article->title }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Content</label>
                            <textarea name="content" rows="5" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>{{ $article->content }}</textarea>
                        </div>

                        <button type="submit" style="background-color: orange; color: white; padding: 10px 20px; border-radius: 5px;">
                            Update Article
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>