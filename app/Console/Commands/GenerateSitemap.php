<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\Blog;

class GenerateSitemap extends Command
{
    // php artisan sitemap:generate (Run this command to generate sitemap)
    protected $signature = 'sitemap:generate';

    protected $description = 'Generate sitemap.xml for website';

    public function handle()
    {
        $sitemap = Sitemap::create();


         /*
        |--------------------------------------------------------------------------
        | Static Pages
        |--------------------------------------------------------------------------
        */

        $staticPages = [
            '/'         => 1.0,
            // '/contact'  => 0.7,
            // '/Privacy'  => 0.6,
            // '/Terms'    => 0.6,
        ];

        foreach ($staticPages as $page => $priority) {
            $sitemap->add(
                Url::create(url($page))
                    ->setPriority($priority)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_HOURLY)
            );
        }

          /*
        |--------------------------------------------------------------------------
        | Blog Pages
        |--------------------------------------------------------------------------
        */

        $sitemap->add(
            Url::create('/frontend-blogs')
                ->setPriority(0.8)
                 ->setChangeFrequency(Url::CHANGE_FREQUENCY_HOURLY)
        );

           /*
        |--------------------------------------------------------------------------
        | Blog Details Each Page
        |--------------------------------------------------------------------------
        */

       Blog::latest()->get()->each(function ($blog) use ($sitemap) {
            $sitemap->add(
                Url::create('/detailPage/' . $blog->slug)
                    ->setLastModificationDate($blog->updated_at)
                    ->setPriority(0.9)
                     ->setChangeFrequency(Url::CHANGE_FREQUENCY_HOURLY)
            );
        });

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('✅ sitemap.xml generated successfully!');
    }
}
