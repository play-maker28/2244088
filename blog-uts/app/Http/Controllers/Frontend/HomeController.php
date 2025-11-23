<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Banner;
use App\Models\Category;
use App\Models\SeoSetting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get latest published articles
        $latestArticles = Article::with(['category', 'user'])
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc')
            ->take(6)
            ->get();
        
        // Get popular articles (by views)
        $popularArticles = Article::with(['category', 'user'])
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();
        
        // Get active categories
        $categories = Category::where('is_active', true)
            ->withCount(['articles' => function($query) {
                $query->where('is_published', true);
            }])
            ->having('articles_count', '>', 0)
            ->get();
        
        // Get active banners
        $topBanners = $this->getActiveBanners('top');
        $sidebarBanners = $this->getActiveBanners('sidebar');
        $footerBanners = $this->getActiveBanners('footer');
        $popupBanner = $this->getActiveBanners('popup')->first();
        
        // Get SEO settings for home page
        $seo = SeoSetting::where('page', 'home')->first();
        
        return view('frontend.home', compact(
            'latestArticles',
            'popularArticles',
            'categories',
            'topBanners',
            'sidebarBanners',
            'footerBanners',
            'popupBanner',
            'seo'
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