<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    @if(isset($seo))
        <title>{{ $seo->meta_title }}</title>
        <meta name="description" content="{{ $seo->meta_description }}">
        <meta name="keywords" content="{{ $seo->meta_keywords }}">
        <meta name="author" content="{{ $seo->meta_author }}">
        
        @if($seo->og_title)
            <meta property="og:title" content="{{ $seo->og_title }}">
        @endif
        @if($seo->og_description)
            <meta property="og:description" content="{{ $seo->og_description }}">
        @endif
        @if($seo->og_image)
            <meta property="og:image" content="{{ asset('storage/' . $seo->og_image) }}">
        @endif
        @if($seo->canonical_url)
            <link rel="canonical" href="{{ $seo->canonical_url }}">
        @endif
    @else
        <title>{{ $title ?? 'Blog - Home' }}</title>
        <meta name="description" content="{{ $description ?? 'Welcome to our blog' }}">
    @endif
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .banner-container {
            position: relative;
            overflow: hidden;
        }
        
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: fadeIn 0.3s ease-in;
        }
        
        .popup-overlay.active {
            display: flex;
        }
        
        .popup-content {
            position: relative;
            max-width: 600px;
            max-height: 80vh;
            animation: slideDown 0.4s ease-out;
        }
        
        .popup-close {
            position: absolute;
            top: -10px;
            right: -10px;
            background: white;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            z-index: 10000;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1rem 0;
        }
        
        .article-content h2 {
            font-size: 1.5rem;
            font-weight: bold;
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        .article-content h3 {
            font-size: 1.25rem;
            font-weight: bold;
            margin-top: 1.25rem;
            margin-bottom: 0.5rem;
        }
        
        .article-content p {
            margin-bottom: 1rem;
            line-height: 1.7;
        }
        
        .article-content ul, .article-content ol {
            margin-left: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .article-content blockquote {
            border-left: 4px solid #3b82f6;
            padding-left: 1rem;
            margin: 1rem 0;
            font-style: italic;
            color: #6b7280;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50">
    
    <!-- Top Banners -->
    @if(isset($topBanners) && $topBanners->count() > 0)
        <div class="bg-white border-b">
            @foreach($topBanners as $banner)
                <x-banner :banner="$banner" />
            @endforeach
        </div>
    @endif
    
    <!-- Header -->
    @include('frontend.layouts.header')
    
    <!-- Main Content -->
    <main class="min-h-screen">
        <div class="container mx-auto px-4 py-8">
            <div class="flex flex-wrap -mx-4">
                
                <!-- Left Sidebar Banners -->
                @if(isset($sidebarBanners) && $sidebarBanners->where('position', 'left')->count() > 0)
                    <aside class="w-full lg:w-1/4 px-4 mb-8">
                        <div class="sticky top-4">
                            @foreach($sidebarBanners->where('position', 'left') as $banner)
                                <div class="mb-4">
                                    <x-banner :banner="$banner" />
                                </div>
                            @endforeach
                        </div>
                    </aside>
                @endif
                
                <!-- Main Content Area -->
                <div class="w-full {{ isset($sidebarBanners) && $sidebarBanners->count() > 0 ? 'lg:w-2/4' : 'lg:w-3/4' }} px-4">
                    @yield('content')
                </div>
                
                <!-- Right Sidebar -->
                <aside class="w-full lg:w-1/4 px-4">
                    @include('frontend.layouts.sidebar')
                </aside>
                
            </div>
        </div>
    </main>
    
    <!-- Footer Banners -->
    @if(isset($footerBanners) && $footerBanners->count() > 0)
        <div class="bg-white border-t">
            @foreach($footerBanners as $banner)
                <x-banner :banner="$banner" />
            @endforeach
        </div>
    @endif
    
    <!-- Footer -->
    @include('frontend.layouts.footer')
    
    <!-- Popup Banner -->
    @if(isset($popupBanner))
        <x-popup-banner :banner="$popupBanner" />
    @endif
    
    @stack('scripts')
    
</body>
</html>