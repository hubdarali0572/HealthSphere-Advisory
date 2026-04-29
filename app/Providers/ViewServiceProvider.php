<?php

namespace App\Providers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
     public function boot()
    {
        // Share categories with all views
        View::composer('*', function ($view) {
            $headerCategories = Category::with('subcategories')->get();
            $mainCategories = $headerCategories->take(4);
            $moreCategories = $headerCategories->skip(4);
             $recentBlogs = Blog::latest()->take(3)->get();

            $view->with(compact('headerCategories', 'mainCategories', 'moreCategories','recentBlogs'));
        });
    }
}
