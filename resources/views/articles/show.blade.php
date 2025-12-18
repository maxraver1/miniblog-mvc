<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $article->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Article Content --}}
                 <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 text-gray-900">
        
        {{-- Header: Title & Date --}}
        <div class="border-b border-gray-200 pb-4 mb-6">
            <h1 class="text-3xl font-bold text-gray-900">{{ $article->title }}</h1>
            <div class="flex items-center mt-2 text-sm text-gray-500">
                <span>By {{ $article->user->name }}</span>
                <span class="mx-2">&bull;</span>
                <span>{{ $article->created_at->format('M d, Y') }}</span>
            </div>
        </div>

        {{-- Body Content --}}
        <div class="prose max-w-none text-lg leading-relaxed text-gray-700">
            {{-- This preserves line breaks from the textarea --}}
            {!! nl2br(e($article->content)) !!}
        </div>

        {{-- Footer: Buttons --}}
        @if(Auth::id() === $article->user_id)
            <div class="flex gap-4 mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('articles.edit', $article->id) }}" 
                   class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">
                   Edit Article
                </a>

                <form action="{{ route('articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                        Delete Article
                    </button>
                </form>
            </div>
        @endif
        
    </div>
</div>
                        <p class="text-sm text-gray-500 mt-4">
                            Posted on: {{ $article->created_at->format('M d, Y') }}
                        </p>
                    </div>

                    {{-- Action Buttons (Only visible to the owner) --}}
                    @if(Auth::id() === $article->user_id)
                        <div class="flex gap-4 mt-6 border-t pt-4">
                            
                            {{-- Edit Button --}}
                            <a href="{{ route('articles.edit', $article->id) }}" 
                               style="background-color: orange; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none;">
                                Edit
                            </a>

                            {{-- Delete Button (Must use a form for security) --}}
                            <form action="{{ route('articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background-color: red; color: white; padding: 8px 16px; border-radius: 5px;">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @endif

                    {{-- Back Button --}}
                    <div class="mt-6">
                        <a href="{{ route('articles.index') }}" class="text-blue-500 hover:underline">
                            &larr; Back to all articles
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>