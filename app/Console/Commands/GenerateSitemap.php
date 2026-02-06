<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Illuminate\Support\Facades\Route;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:sitemap';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $sitemap = Sitemap::create();

        $staticRoutes = [
            '/',
            '/about',
            '/inpatient-room',
            '/ask-doctor',
            '/schedule-doctor',
            '/list/article',
            '/list/partner',
            '/privacy-policy',
            '/appointment/book',
        ];

        foreach ($staticRoutes as $route) {
            $sitemap->add(Url::create($route));
        }

        // Tambahkan artikel dinamis jika perlu
        foreach (\App\Models\Article::all() as $article) {
            $sitemap->add(Url::create("/detail/article/{$article->slug}"));
        }

        // Tambahkan promo/testimoni/partner jika perlu juga

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap created successfully.');
    }
}
