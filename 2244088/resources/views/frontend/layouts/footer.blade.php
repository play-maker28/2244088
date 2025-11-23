<footer class="bg-gray-900 text-gray-300">
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            
            <!-- About -->
            <div>
                <h3 class="text-white text-xl font-bold mb-4">
                    <i class="fas fa-newspaper mr-2"></i>MyBlog
                </h3>
                <p class="text-sm leading-relaxed">
                    Your trusted source for the latest news, articles, and insights. Stay informed with our quality content.
                </p>
                <div class="flex space-x-3 mt-4">
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-400 transition">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-600 transition">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h3 class="text-white text-lg font-bold mb-4">Quick Links</h3>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i> Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('articles.index') }}" class="hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i> Articles
                        </a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i> About Us
                        </a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i> Contact
                        </a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-white transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i> Privacy Policy
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Categories -->
            <div>
                <h3 class="text-white text-lg font-bold mb-4">Categories</h3>
                <ul class="space-y-2 text-sm">
                    @php
                        $footerCategories = \App\Models\Category::where('is_active', true)
                            ->withCount(['articles' => function($q) {
                                $q->where('is_published', true);
                            }])
                            ->having('articles_count', '>', 0)
                            ->take(6)
                            ->get();
                    @endphp
                    
                    @foreach($footerCategories as $category)
                        <li>
                            <a href="{{ route('category.show', $category->slug) }}" class="hover:text-white transition flex items-center">
                                <i class="fas fa-chevron-right text-xs mr-2"></i> 
                                {{ $category->name }} 
                                <span class="ml-auto text-xs">({{ $category->articles_count }})</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            
            <!-- Newsletter -->
            <div>
                <h3 class="text-white text-lg font-bold mb-4">Newsletter</h3>
                <p class="text-sm mb-4">Subscribe to get the latest articles delivered to your inbox.</p>
                <form class="space-y-2">
                    <input 
                        type="email" 
                        placeholder="Your email address" 
                        class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded focus:outline-none focus:border-blue-500 text-sm"
                    >
                    <button 
                        type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded transition font-medium"
                    >
                        <i class="fas fa-paper-plane mr-2"></i> Subscribe
                    </button>
                </form>
            </div>
            
        </div>
    </div>
    
    <!-- Copyright -->
    <div class="border-t border-gray-800">
        <div class="container mx-auto px-4 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center text-sm">
                <p>&copy; {{ date('Y') }} MyBlog. All rights reserved.</p>
                <p class="mt-2 md:mt-0">
                    Powered by <a href="{{ url('/admin') }}" class="text-blue-500 hover:text-blue-400 transition">Laravel Filament</a>
                </p>
            </div>
        </div>
    </div>
</footer>