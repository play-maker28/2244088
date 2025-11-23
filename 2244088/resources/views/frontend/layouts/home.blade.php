@extends('frontend.layouts.app')

@section('content')

<!-- Hero Section / Featured Article -->
@php
    $featuredArticle = $latestArticles->first();
@endphp

@if($featuredArticle)
    <div class="mb-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="md:flex">
                <div class="md:w-1/2">
                    @if($featuredArticle->featured_image)
                        <img 
                            src="{{ asset('storage/' . $featuredArticle->featured_image) }}" 
                            alt="{{ $featuredArticle->title }}"
                            class="w-full h-64 md:h-full object-cover"
                        >
                    @else
                        <div class="w-full h-64 md:h-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-6xl opacity-50"></i>
                        </div>
                    @endif
                </div>
                <div class="md:w-1/2 p-8">
                    <div class="mb-3">
                        <span class="bg-red-500 text-white text-xs px-3 py-1 rounded-full uppercase font-semibold">
                            <i class="fas fa-fire mr-1"></i> Featured
                        </span>
                        <a href="{{ route('category.show', $featuredArticle->category->slug) }}" class="ml-2 text-blue-600 text-sm font-semibold hover:underline">
                            {{ $featuredArticle->category->name }}
                        </a>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-4 hover:text-blue-600 transition">
                        <a href="{{ route('articles.show', $featuredArticle->slug) }}">
                            {{ $featuredArticle->title }}
                        </a>
                    </h1>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        {{ $featuredArticle->excerpt ?? Str::limit(strip_tags($featuredArticle->content), 200) }}
                    </p>
                    <div class="flex items-center text-sm text-gray-500 mb-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($featuredArticle->user->name) }}&background=random" 
                             alt="{{ $featuredArticle->user->name }}" 
                             class="w-8 h-8 rounded-full mr-2">
                        <span class="mr-4">{{ $featuredArticle->user->name }}</span>
                        <i class="far fa-calendar mr-1"></i>
                        <span class="mr-4">{{ $featuredArticle->published_at->format('d M Y') }}</span>
                        <i class="far fa-eye mr-1"></i>
                        <span>{{ number_format($featuredArticle->views) }}</span>
                    </div>
                    <a href="{{ route('articles.show', $featuredArticle->slug) }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition font-medium">
                        Read More <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Latest Articles Section -->
<div class="mb-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900 flex items-center">
            <i class="fas fa-clock text-blue-600 mr-2"></i>
            Latest Articles
        </h2>
        <a href="{{ route('articles.index') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
            View All <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($latestArticles->skip(1)->take(4) as $article)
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
                    <div class="absolute top-3 left-3">
                        <a href="{{ route('category.show', $article->category->slug) }}" class="bg-blue-600 text-white text-xs px-3 py-1 rounded-full hover:bg-blue-700 transition">
                            {{ $article->category->name }}
                        </a>
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition">
                        <a href="{{ route('articles.show', $article->slug) }}">
                            {{ $article->title }}
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                        {{ $article->excerpt ?? Str::limit(strip_tags($article->content), 100) }}
                    </p>
                    <div class="flex items-center justify-between text-xs text-gray-500">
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
</div>

<!-- Categories Grid -->
@if($categories->count() > 0)
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-th-large text-blue-600 mr-2"></i>
            Browse by Category
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('category.show', $category->slug) }}" class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition text-center group">
                    <div class="text-4xl mb-3">
                        @php
                            $icons = ['fa-laptop-code', 'fa-briefcase', 'fa-heartbeat', 'fa-plane', 'fa-utensils', 'fa-book', 'fa-camera', 'fa-music'];
                            $colors = ['text-blue-500', 'text-green-500', 'text-red-500', 'text-purple-500', 'text-yellow-500', 'text-pink-500', 'text-indigo-500', 'text-orange-500'];
                        @endphp
                        <i class="fas {{ $icons[array_rand($icons)] }} {{ $colors[array_rand($colors)] }} group-hover:scale-110 transition duration-300"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1 group-hover:text-blue-600 transition">
                        {{ $category->name }}
                    </h3>
                    <p class="text-sm text-gray-500">
                        {{ $category->articles_count }} {{ Str::plural('article', $category->articles_count) }}
                    </p>
                </a>
            @endforeach
        </div>
    </div>
@endif

<!-- Popular Articles -->
@if($popularArticles->count() > 0)
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-fire text-orange-500 mr-2"></i>
            Trending Now
        </h2>
        <div class="space-y-4">
            @foreach($popularArticles as $index => $article)
                <div class="flex items-start group">
                    <div class="text-3xl font-bold text-gray-200 mr-4 group-hover:text-blue-600 transition">
                        {{ $index + 1 }}
                    </div>
                    <div class="flex-1">
                        <a href="{{ route('category.show', $article->category->slug) }}" class="text-blue-600 text-xs font-semibold hover:underline">
                            {{ $article->category->name }}
                        </a>
                        <h3 class="text-base font-bold text-gray-900 group-hover:text-blue-600 transition">
                            <a href="{{ route('articles.show', $article->slug) }}">
                                {{ $article->title }}
                            </a>
                        </h3>
                        <div class="flex items-center text-xs text-gray-500 mt-1">
                            <span class="mr-3">
                                <i class="far fa-calendar mr-1"></i>
                                {{ $article->published_at->format('d M Y') }}
                            </span>
                            <span>
                                <i class="far fa-eye mr-1"></i>
                                {{ number_format($article->views) }} views
                            </span>
                        </div>
                    </div>
                    @if($article->featured_image)
                        <img 
                            src="{{ asset('storage/' . $article->featured_image) }}" 
                            alt="{{ $article->title }}"
                            class="w-20 h-20 object-cover rounded-lg ml-4"
                        >
                    @endif
                </div>
                @if(!$loop->last)
                    <hr class="my-4">
                @endif
            @endforeach
        </div>
    </div>
@endif

@endsection