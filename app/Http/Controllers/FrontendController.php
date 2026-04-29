<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class FrontendController extends Controller
{
    // Home page

    public function home()
    {

        // For Header Category
        // $headerCategories =  Category::with(['subcategories'])->get();
        // $mainCategories = $headerCategories->take(4);
        // $moreCategories = $headerCategories->skip(4);

        $categories = Category::with(['subcategories', 'blogs'])
            ->latest()
            ->take(5)
            ->get();


        // Step 1: Try to get users who have blogs created in the last 24 hours
        $recentUsers = User::whereHas('blogs', function ($query) {
            $query->where('created_at', '>=', Carbon::now()->subDay());
        })
            ->with(['blogs' => function ($query) {
                $query->latest()->take(6);
            }, 'blogs.category'])
            ->latest()
            ->get();

        // If no user has blogs in the last 24 hours, fallback to any 3 users with blogs
        if ($recentUsers->isEmpty()) {
            $recentUsers = User::whereHas('blogs')
                ->with(['blogs' => function ($query) {
                    $query->latest()->take(3);
                }, 'blogs.category'])
                ->latest()
                ->take(3)
                ->get();
        }

        $users = $recentUsers;
        $subscriptions = Subscription::all();


        return view('Frontend.pages.home', compact('categories', 'users', 'subscriptions'));
    }

    // Contact Us Page

    public function contact()
    {
        return view('Frontend.pages.contact-us');
    }
    public function Privacy()
    {
        return view('Frontend.pages.Privacy');
    }
    public function Terms()
    {
        return view('Frontend.pages.Terms');
    }

    public function blogs()
    {

        $userBlogs = User::whereHas('blogs')
            ->with([
                'blogs' => function ($query) {
                    $query->latest(); // no limit
                },
                'blogs.category'
            ])
            ->get();

        return view('Frontend.pages.blogs', compact('userBlogs'));
    }


    public function detailPage($slug)
    {
        $blog = Blog::with(['user', 'category', 'subcategory'])->where('slug', $slug)->firstOrFail();
        return view('frontend.pages.detail-each', compact('blog'));
    }


public function subcategory($slug)
{
    // Fetch the subcategory with related blogs, category, and users
    $subcategory = SubCategory::with(['blogs.user', 'category'])->where('slug', $slug)->firstOrFail();
    // Fetch category details
    $category = $subcategory->category;
    return view('frontend.pages.subcategory', compact('subcategory', 'category'));
}
}
