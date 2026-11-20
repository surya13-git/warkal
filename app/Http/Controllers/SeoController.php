<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Menu;
use App\Models\SiteSetting;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SeoController extends Controller
{
    /**
     * Return the robots policy for crawlers.
     */
    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            '',
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ]);

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }

    /**
     * Return the XML sitemap for public pages.
     */
    public function sitemap(): Response
    {
        $lastModified = collect([
            SiteSetting::query()->max('updated_at'),
            Menu::query()->max('updated_at'),
            Gallery::query()->max('updated_at'),
        ])
            ->filter()
            ->map(fn (string $timestamp): Carbon => Carbon::parse($timestamp))
            ->sortDesc()
            ->first();

        $urls = collect([
            ['loc' => route('home'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('menu.index'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('gallery'), 'changefreq' => 'weekly', 'priority' => '0.6'],
            ['loc' => route('info'), 'changefreq' => 'monthly', 'priority' => '0.7'],
        ]);

        Menu::query()
            ->with('category')
            ->whereHas('category', fn ($query) => $query->where('categories.is_active', true))
            ->orderedByCategory()
            ->get()
            ->each(function (Menu $menu) use ($urls): void {
                $urls->push([
                    'loc' => route('menu.show', $menu),
                    'lastmod' => $menu->updated_at?->toIso8601String(),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ]);
            });

        $xml = view('sitemap', [
            'urls' => $urls->all(),
            'lastModified' => $lastModified?->toIso8601String(),
        ])->render();

        return response('<?xml version="1.0" encoding="UTF-8"?>'."\n".$xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }
}
