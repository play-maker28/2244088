<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <!-- Top Bar -->
        <div class="border-b py-2">
            <div class="flex justify-between items-center text-sm">
                <div class="text-gray-600">
                    <i class="far fa-calendar-alt mr-2"></i>
                    {{ now()->format('l, d F Y') }}
                </div>
                <div class="flex items-center space-x-4">
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Main Header -->
        <div class="py-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center">
                <div class="text-3xl font-bold text-blue-600">
                    <i class="fas fa-newspaper mr-2"></i>
                    <span>MyBlog</span>
                </div>
            </a>
            
            <!-- Search Form -->
            <div class="hidden md:block flex-1 max-w-md mx-8">
                <form action="{{ route('articles.index') }}" method="GET" class="relative">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Search articles..." 
                        value="{{ request('search') }}"
                        class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-full focus:outline-none focus:border-blue-500"
                    >
                    <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-blue-600">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
            
            <!-- Mobile Menu Toggle -->
            <button class="md:hidden text-gray-700" id="mobile-menu-btn">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
        
        <!-- Navigation -->
        <nav class="border-t py-3">
            <ul class="hidden md:flex space-x-8 justify-center items-center" id="desktop-menu">
                <li>
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium transition {{ request()->routeIs('home') ? 'text-blue-600' : '' }}">
                        <i class="fas fa-home mr-1"></i> Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('articles.index') }}" class="text-gray-700 hover:text-blue-600 font-medium transition {{ request()->routeIs('articles.*') ? 'text-blue-600' : '' }}">
                        <i class="fas fa-newspaper mr-1"></i> Articles
                    </a>
                </li>
                
                @php
                    $headerCategories = \App\Models\Category::where('is_active', true)
                        ->withCount(['articles' => function($q) {
                            $q->where('is_published', true);
                        }])
                        ->having('articles_count', '>', 0)
                        ->take(5)
                        ->get();
                @endphp
                
                @foreach($headerCategories as $category)
                    <li>
                        <a href="{{ route('category.show', $category->slug) }}" class="text-gray-700 hover:text-blue-600 font-medium transition">
                            {{ $category->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
            
            <!-- Mobile Menu -->
            <ul class="md:hidden hidden flex-col space-y-3" id="mobile-menu">
                <li>
                    <a href="{{ route('home') }}" class="block text-gray-700 hover:text-blue-600 font-medium transition">
                        <i class="fas fa-home mr-2"></i> Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('articles.index') }}" class="block text-gray-700 hover:text-blue-600 font-medium transition">
                        <i class="fas fa-newspaper mr-2"></i> Articles
                    </a>
                </li>
                @foreach($headerCategories as $category)
                    <li>
                        <a href="{{ route('category.show', $category->slug) }}" class="block text-gray-700 hover:text-blue-600 font-medium transition">
                            {{ $category->name }}
                        </a>
                    </li>
                @endforeach
                
                <!-- Mobile Search -->
                <li class="pt-3 border-t">
                    <form action="{{ route('articles.index') }}" method="GET">
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Search..." 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                        >
                    </form>
                </li>
            </ul>
        </nav>
    </div>
</header>

@push('scripts')
<script>
    // Mobile menu toggle
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenu.classList.toggle('hidden');
        mobileMenu.classList.toggle('flex');
    });
</script>
@endpush