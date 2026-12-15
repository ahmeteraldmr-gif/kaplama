<?php

namespace App\Http\Controllers;

use App\Models\CoatingType;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    /**
     * Render dynamic XML sitemap for all indexable public pages.
     */
    public function __invoke(): Response
    {
        $base = rtrim((string) config('app.url', url('/')), '/');
        $today = now()->toAtomString();

        $urls = [
            ['loc' => $base . '/', 'changefreq' => 'weekly', 'priority' => '1.0', 'lastmod' => $today],
            ['loc' => $base . '/hakkimizda', 'changefreq' => 'monthly', 'priority' => '0.9', 'lastmod' => $today],
            ['loc' => $base . '/kaplama-teknolojileri', 'changefreq' => 'monthly', 'priority' => '0.9', 'lastmod' => $today],
            ['loc' => $base . '/kaplama-cesitleri', 'changefreq' => 'monthly', 'priority' => '0.9', 'lastmod' => $today],
            ['loc' => $base . '/sektorler', 'changefreq' => 'monthly', 'priority' => '0.9', 'lastmod' => $today],
            ['loc' => $base . '/gida-sanayi', 'changefreq' => 'monthly', 'priority' => '0.8', 'lastmod' => $today],
            ['loc' => $base . '/evsel-ekipmanlar', 'changefreq' => 'monthly', 'priority' => '0.8', 'lastmod' => $today],
            ['loc' => $base . '/mutfak-ekipmanlari', 'changefreq' => 'monthly', 'priority' => '0.8', 'lastmod' => $today],
            ['loc' => $base . '/galeri', 'changefreq' => 'weekly', 'priority' => '0.8', 'lastmod' => $today],
            ['loc' => $base . '/katalog', 'changefreq' => 'monthly', 'priority' => '0.8', 'lastmod' => $today],
            ['loc' => $base . '/iletisim', 'changefreq' => 'monthly', 'priority' => '0.8', 'lastmod' => $today],
        ];

        if (Schema::hasTable('coating_types')) {
            CoatingType::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['slug', 'updated_at'])
                ->each(function (CoatingType $c) use (&$urls, $base, $today): void {
                    $urls[] = [
                        'loc' => $base . '/kaplama-cesitleri/' . $c->slug,
                        'changefreq' => 'monthly',
                        'priority' => '0.8',
                        'lastmod' => $c->updated_at?->toAtomString() ?? $today,
                    ];
                });
        } else {
            foreach (config('das_source.coatings', []) as $coating) {
                if (! empty($coating['slug'])) {
                    $urls[] = [
                        'loc' => $base . '/kaplama-cesitleri/' . $coating['slug'],
                        'changefreq' => 'monthly',
                        'priority' => '0.8',
                        'lastmod' => $today,
                    ];
                }
            }
        }

        if (Schema::hasTable('services')) {
            Service::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['slug', 'updated_at'])
                ->each(function (Service $s) use (&$urls, $base, $today): void {
                    $urls[] = [
                        'loc' => $base . '/hizmetler/' . $s->slug,
                        'changefreq' => 'monthly',
                        'priority' => '0.7',
                        'lastmod' => $s->updated_at?->toAtomString() ?? $today,
                    ];
                });
        }

        if (Schema::hasTable('projects')) {
            Project::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['slug', 'updated_at'])
                ->each(function (Project $p) use (&$urls, $base, $today): void {
                    $urls[] = [
                        'loc' => $base . '/projeler/' . $p->slug,
                        'changefreq' => 'monthly',
                        'priority' => '0.7',
                        'lastmod' => $p->updated_at?->toAtomString() ?? $today,
                    ];
                });
        }

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>', '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'];
        foreach ($urls as $item) {
            $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $lastmod = htmlspecialchars($item['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $xml[] = "  <url>";
            $xml[] = "    <loc>{$loc}</loc>";
            $xml[] = "    <lastmod>{$lastmod}</lastmod>";
            $xml[] = "    <changefreq>{$item['changefreq']}</changefreq>";
            $xml[] = "    <priority>{$item['priority']}</priority>";
            $xml[] = "  </url>";
        }
        $xml[] = '</urlset>';

        return response(implode("\n", $xml) . "\n", 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
