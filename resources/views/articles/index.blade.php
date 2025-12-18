<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Articles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Button to create a new article --}}
                    <a href="{{ route('articles.create') }}" style="background-color: blue; color: white; padding: 10px; border-radius: 5px; text-decoration: none;">
                        + Create New Article
                    </a>
                    <br><br>

                    {{-- Loop through the articles --}}
                   <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @forelse ($articles as $article)
        {{-- YOUR EXISTING CARD CODE GOES HERE --}}
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition">
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2">{{ $article->title }}</h3>
                <p class="text-gray-600 mb-4">{{ Str::limit($article->content, 100) }}</p>
                <a href="{{ route('articles.show', $article->id) }}" class="text-blue-500 hover:underline">Read more</a>
            </div>
        </div>
    @empty
        {{-- This shows only if there are 0 articles --}}
        <div class="col-span-2 text-center py-12 bg-white rounded-lg shadow-sm">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No articles yet</h3>
            <p class="mt-1 text-sm text-gray-500">Get started by creating a new article.</p>
            <div class="mt-6">
                <a href="{{ route('articles.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                    + Create New Article
                </a>
            </div>
        </div>
    @endforelse
</div>
                    {{-- Pagination Links --}}
<div class="mt-4">
    {{ $articles->links() }}
</div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>