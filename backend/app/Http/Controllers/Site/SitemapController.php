<?php

namespace App\Http\Controllers\Site;

use App\Models\Content\Video;
use App\Models\Content\VideoTheme;
use Illuminate\Http\Response;

class SitemapController
{
    public function __invoke(): Response
    {
        $urls = collect([
            route('public.home'),
            route('public.themes.index'),
            route('public.trending'),
            route('public.about'),
            route('public.contact'),
        ]);

        VideoTheme::query()->active()->orderBy('sort_order')->each(function (VideoTheme $theme) use ($urls): void {
            $urls->push(route('public.themes.show', $theme));
        });

        Video::query()->active()->orderByDesc('published_at')->each(function (Video $video) use ($urls): void {
            $urls->push(route('public.watch', $video->youtube_id));
        });

        $entries = $urls
            ->map(fn (string $url) => '<url><loc>'.e($url).'</loc></url>')
            ->implode('');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$entries.'</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
