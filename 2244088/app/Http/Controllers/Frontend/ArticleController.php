<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Banner;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with(['category', 'user'])
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
        
        // Filter by category
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        
        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }
        
        $articles = $query->orderBy('published_at', 'desc')->paginate(9);
        
        // Get categories for filter
        $categories = Category::where('is_active', true)
            ->withCount(['articles' => function($query) {
                $query->where('is_published', true);
            }])
            ->having('articles_count', '>', 0)
            ->get();
        
        // Get banners
        $topBanners = $this->getActiveBanners('top');
        $sidebarBanners = $this->getActiveBanners('sidebar');
        $footerBanners = $this->getActiveBanners('footer');
        
        return view('frontend.articles.index', compact(
            'articles',
            'categories',
            'topBanners',
            'sidebarBanners',
            'footerBanners'
        ));
    }
    
    public function show($slug)
    {
        $article = Article::with(['category', 'user'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();
        
        // Increment views
        $article->increment('views');
        
        // Get related articles
        $relatedArticles = Article::where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();
        
        // Get banners
        $topBanners = $this->getActiveBanners('top');
        $sidebarBanners = $this->getActiveBanners('sidebar');
        $footerBanners = $this->getActiveBanners('footer');
        
        return view('frontend.articles.show', compact(
            'article',
            'relatedArticles',
            'topBanners',
            'sidebarBanners',
            'footerBanners'
        ));
    }
    
    public function category($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
        
        $articles = Article::with(['category', 'user'])
            ->where('category_id', $category->id)
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->paginate(9);
        
        // Get categories for filter
        $categories = Category::where('is_active', true)
            ->withCount(['articles' => function($query) {
                $query->where('is_published', true);
            }])
            ->having('articles_count', '>', 0)
            ->get();
        
        // Get banners
        $topBanners = $this->getActiveBanners('top');
        $sidebarBanners = $this->getActiveBanners('sidebar');
        $footerBanners = $this->getActiveBanners('footer');
        
        return view('frontend.articles.category', compact(
            'category',
            'articles',
            'categories',
            'topBanners',
            'sidebarBanners',
            'footerBanners'
        ));
    }
    
    private function getActiveBanners($type)
    {
        return Banner::where('type', $type)
            ->where('is_active', true)
            ->orderBy('order', 'desc')
            ->get()
            ->filter(function($banner) {
                return $banner->shouldDisplay();
            });
    }
}