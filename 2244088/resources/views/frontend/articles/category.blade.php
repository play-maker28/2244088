@extends('frontend.layouts.app')

@section('content')

<!-- Category Header -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg p-8 mb-8 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold mb-2">{{ $category->name }}</h1>
            @if($category->description)
                <p class="text-blue-100 text-lg">{{ $category->description }}</p>
            @endif
            <p class="mt-3 text-blue-100">
                <i class="fas fa-newspaper mr-2"></i>
                {{ $articles->total() }} {{ Str::plural('article', $articles->total()) }} in this category
            </p>
        </div>
        <div class="text-6xl opacity-20">
            <i class="fas fa-folder-open"></i>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="bg-white rounded-lg shadow-md p-4 mb-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <!-- Search in Category -->
        <form action="{{ route('category.show', $category->slug) }}" method="GET" class="flex-1 min-w-[200px]">
            <div class="relative">
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Search in {{ $category->name }}..." 
                    value="{{ request('search') }}"
                    class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                >
                <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-blue-600">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
        
        <!-- Other Categories -->
        <div class="flex flex-wrap gap-2">
            @foreach($categories as $cat)
                @if($cat->id !== $category->id)
                    <a href="{{ route('category.show', $cat->slug) }}" class="px-3 py-1 bg-gray-100 text-gray-700 hover:bg-blue-100 rounded-lg text-sm transition">
                        {{ $cat->name }}
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</div>

<!-- Articles Grid -->
@if($articles->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @foreach($articles as $article)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                <div class="relative overflow-hidden">
                    @if($article->featured_image)
                        <img 
                            src="{{ asset('storage/' . $article->featured_image) }}" 
                            alt="{{ $article->title }}"
                            class="w-full h-48 object-cover group-hover:scale-110 transition duration-300"
                        >
                    @else
                        <div class="w-full h-48 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                            <i class="fas fa-image text-white text-4xl opacity-50"></i>
                        </div>
                    @endif
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition">
                        <a href="{{ route('articles.show', $article->slug) }}">
                            {{ $article->title }}
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-3">
                        {{ $article->excerpt ?? Str::limit(strip_tags($article->content), 120) }}
                    </p>
                    <div class="flex items-center justify-between text-xs text-gray-500 pt-3 border-t">
                        <div class="flex items-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($article->user->name) }}&background=random&size=32" 
                                 alt="{{ $article->user->name }}" 
                                 class="w-6 h-6 rounded-full mr-2">
                            <span>{{ $article->user->name }}</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span>
                                <i class="far fa-calendar mr-1"></i>
                                {{ $article->published_at->format('d M') }}
                            </span>
                            <span>
                                <i class="far fa-eye mr-1"></i>
                                {{ number_format($article->views) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="flex justify-center">
        {{ $articles->links() }}
    </div>
@else
    <!-- No Results -->
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
        <h3 class="text-xl font-bold text-gray-900 mb-2">No Articles Yet</h3>
        <p class="text-gray-600 mb-4">
            There are no published articles in this category yet.
        </p>
        <a href="{{ route('articles.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
            <i class="fas fa-arrow-left mr-2"></i> Browse All Articles
        </a>
    </div>
@endif

@endsection