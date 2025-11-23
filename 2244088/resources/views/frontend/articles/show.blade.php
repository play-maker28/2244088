@extends('frontend.layouts.app')

@section('content')

<!-- Article Header -->
<article class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
    
    <!-- Category & Meta -->
    <div class="px-8 pt-8 pb-4">
        <div class="flex items-center gap-2 mb-4">
            <a href="{{ route('category.show', $article->category->slug) }}" class="bg-blue-600 text-white text-sm px-4 py-1 rounded-full hover:bg-blue-700 transition">
                {{ $article->category->name }}
            </a>
            <span class="text-gray-500 text-sm">
                <i class="far fa-calendar mr-1"></i>
                {{ $article->published_at->format('d F Y') }}
            </span>
            <span class="text-gray-500 text-sm">
                <i class="far fa-eye mr-1"></i>
                {{ number_format($article->views) }} views
            </span>
        </div>
        
        <!-- Title -->
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            {{ $article->title }}
        </h1>
        
        <!-- Excerpt -->
        @if($article->excerpt)
            <p class="text-xl text-gray-600 leading-relaxed mb-6">
                {{ $article->excerpt }}
            </p>
        @endif
        
        <!-- Author Info -->
        <div class="flex items-center justify-between pb-6 border-b">
            <div class="flex items-center">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($article->user->name) }}&background=random&size=50" 
                     alt="{{ $article->user->name }}" 
                     class="w-12 h-12 rounded-full mr-3">
                <div>
                    <div class="font-semibold text-gray-900">{{ $article->user->name }}</div>
                    <div class="text-sm text-gray-500">Author</div>
                </div>
            </div>
            
            <!-- Share Buttons -->
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-600 mr-2">Share:</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('articles.show', $article->slug)) }}" target="_blank" class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('articles.show', $article->slug)) }}&text={{ urlencode($article->title) }}" target="_blank" class="w-10 h-10 bg-blue-400 text-white rounded-full flex items-center justify-center hover:bg-blue-500 transition">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . route('articles.show', $article->slug)) }}" target="_blank" class="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center hover:bg-green-600 transition">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(route('articles.show', $article->slug)) }}&title={{ urlencode($article->title) }}" target="_blank" class="w-10 h-10 bg-blue-700 text-white rounded-full flex items-center justify-center hover:bg-blue-800 transition">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Featured Image -->
    @if($article->featured_image)
        <div class="px-8">
            <img 
                src="{{ asset('storage/' . $article->featured_image) }}" 
                alt="{{ $article->title }}"
                class="w-full h-auto rounded-lg"
            >
        </div>
    @endif
    
    <!-- Article Content -->
    <div class="px-8 py-8 article-content prose prose-lg max-w-none">
        {!! $article->content !!}
    </div>
    
    <!-- Article Footer -->
    <div class="px-8 pb-8 border-t pt-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-2">Published on {{ $article->published_at->format('d F Y') }}</p>
            </div>
            <a href="{{ route('articles.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                <i class="fas fa-arrow-left mr-2"></i> Back to Articles
            </a>
        </div>
    </div>
    
</article>

<!-- Related Articles -->
@if($relatedArticles->count() > 0)
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Articles</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedArticles as $related)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                    <div class="relative overflow-hidden">
                        @if($related->featured_image)
                            <img 
                                src="{{ asset('storage/' . $related->featured_image) }}" 
                                alt="{{ $related->title }}"
                                class="w-full h-40 object-cover group-hover:scale-110 transition duration-300"
                            >
                        @else
                            <div class="w-full h-40 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                                <i class="fas fa-image text-white text-3xl opacity-50"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="text-base font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition">
                            <a href="{{ route('articles.show', $related->slug) }}">
                                {{ $related->title }}
                            </a>
                        </h3>
                        <div class="flex items-center text-xs text-gray-500">
                            <span class="mr-3">
                                <i class="far fa-calendar mr-1"></i>
                                {{ $related->published_at->format('d M') }}
                            </span>
                            <span>
                                <i class="far fa-eye mr-1"></i>
                                {{ number_format($related->views) }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- SEO Meta Tags -->
@if($article->meta_title || $article->meta_description)
    @push('head')
        @if($article->meta_title)
            <title>{{ $article->meta_title }}</title>
            <meta property="og:title" content="{{ $article->meta_title }}">
        @endif
        
        @if($article->meta_description)
            <meta name="description" content="{{ $article->meta_description }}">
            <meta property="og:description" content="{{ $article->meta_description }}">
        @endif
        
        @if($article->meta_keywords)
            <meta name="keywords" content="{{ $article->meta_keywords }}">
        @endif
        
        @if($article->featured_image)
            <meta property="og:image" content="{{ asset('storage/' . $article->featured_image) }}">
        @endif
        
        <meta property="og:url" content="{{ route('articles.show', $article->slug) }}">
        <meta property="og:type" content="article">
        <link rel="canonical" href="{{ route('articles.show', $article->slug) }}">
    @endpush
@endif

@endsection