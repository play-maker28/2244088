<div class="space-y-6">
    
    <!-- Right Sidebar Banners -->
    @if(isset($sidebarBanners) && $sidebarBanners->where('position', 'right')->count() > 0)
        <div class="space-y-4">
            @foreach($sidebarBanners->where('position', 'right') as $banner)
                <x-banner :banner="$banner" />
            @endforeach
        </div>
    @endif
    
    <!-- Popular Posts -->
    @php
        $popularPosts = \App\Models\Article::where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();
    @endphp
    
    @if($popularPosts->count() > 0)
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4 flex items-center">
                <i class="fas fa-fire text-orange-500 mr-2"></i>
                Popular Posts
            </h3>
            <div class="space-y-4">
                @foreach($popularPosts as $post)
                    <a href="{{ route('articles.show', $post->slug) }}" class="flex group">
                        @if($post->featured_image)
                            <img 
                                src="{{ asset('storage/' . $post->featured_image) }}" 
                                alt="{{ $post->title }}"
                                class="w-20 h-20 object-cover rounded-lg mr-3"
                            >
                        @else
                            <div class="w-20 h-20 bg-gray-200 rounded-lg mr-3 flex items-center justify-center">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        @endif
                        <div class="flex-1">
                            <h4 class="text-sm font-semibold text-gray-800 group-hover:text-blue-600 transition line-clamp-2">
                                {{ $post->title }}
                            </h4>
                            <div class="flex items-center text-xs text-gray-500 mt-1">
                                <i class="far fa-eye mr-1"></i>
                                <span>{{ number_format($post->views) }} views</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
    
    <!-- Categories Widget -->
    @php
        $sidebarCategories = \App\Models\Category::where('is_active', true)
            ->withCount(['articles' => function($q) {
                $q->where('is_published', true);
            }])
            ->having('articles_count', '>', 0)
            ->orderBy('articles_count', 'desc')
            ->get();
    @endphp
    
    @if($sidebarCategories->count() > 0)
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4 flex items-center">
                <i class="fas fa-folder text-blue-500 mr-2"></i>
                Categories
            </h3>
            <div class="space-y-2">
                @foreach($sidebarCategories as $category)
                    <a href="{{ route('category.show', $category->slug) }}" class="flex items-center justify-between py-2 px-3 rounded hover:bg-gray-50 transition group">
                        <span class="text-gray-700 group-hover:text-blue-600 transition">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            {{ $category->name }}
                        </span>
                        <span class="bg-blue-100 text-blue-600 text-xs px-2 py-1 rounded-full">
                            {{ $category->articles_count }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
    
    <!-- Tags Cloud (Optional) -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4 flex items-center">
            <i class="fas fa-tags text-green-500 mr-2"></i>
            Tags
        </h3>
        <div class="flex flex-wrap gap-2">
            <a href="#" class="px-3 py-1 bg-gray-100 hover:bg-blue-500 hover:text-white rounded-full text-sm transition">
                Technology
            </a>
            <a href="#" class="px-3 py-1 bg-gray-100 hover:bg-blue-500 hover:text-white rounded-full text-sm transition">
                Business
            </a>
            <a href="#" class="px-3 py-1 bg-gray-100 hover:bg-blue-500 hover:text-white rounded-full text-sm transition">
                Lifestyle
            </a>
            <a href="#" class="px-3 py-1 bg-gray-100 hover:bg-blue-500 hover:text-white rounded-full text-sm transition">
                Health
            </a>
            <a href="#" class="px-3 py-1 bg-gray-100 hover:bg-blue-500 hover:text-white rounded-full text-sm transition">
                Travel
            </a>
            <a href="#" class="px-3 py-1 bg-gray-100 hover:bg-blue-500 hover:text-white rounded-full text-sm transition">
                Food
            </a>
        </div>
    </div>
    
</div>