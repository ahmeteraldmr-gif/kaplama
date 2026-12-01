<?php

namespace App\Http\Controllers;

use App\Models\CatalogCategory;
use App\Models\CatalogItem;
use App\Models\CatalogSetting;
use App\Models\CoatingType;
use App\Models\GalleryImage;
use App\Models\Project;
use App\Models\Service;
use App\Services\SiteSourceResolver;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function __construct(
        private readonly SiteSourceResolver $sourceResolver,
    ) {
    }

    /**
     * Display the DAS KAPLAMA homepage populated from source content.
     */
    public function home(): View
    {
        return view('pages.home', [
            'source' => $this->sourceResolver->resolve(),
        ]);
    }

    /**
     * Display the Hakkımızda page.
     */
    public function about(): View
    {
        return view('pages.about', [
            'source' => $this->sourceResolver->resolve(),
        ]);
    }

    /**
     * Display the dedicated Coating Technologies page.
     */
    public function technologies(): View
    {
        return view('pages.technologies', [
            'source' => $this->sourceResolver->resolve(),
        ]);
    }

    /**
     * Display the Kaplama Çeşitleri page.
     */
    public function coatings(): View
    {
        return view('pages.coatings.index', [
            'source' => $this->sourceResolver->resolve(),
        ]);
    }

    /**
     * Display a specific coating type detail page.
     */
    public function coatingDetail(string $slug): View
    {
        $source = $this->sourceResolver->resolve();
        SiteContentSeeder::ensureSeeded();

        $dbCoating = CoatingType::query()->where('slug', $slug)->first();
        if ($dbCoating !== null) {
            $coating = $dbCoating->toTemplateArray();
            $coating['card_image'] = SiteSourceResolver::assetRelativePath($dbCoating->card_image_path);
            $coating['banner_image'] = SiteSourceResolver::assetRelativePath($dbCoating->banner_image_path);
        } else {
            $coating = collect($source['coatings'] ?? [])->firstWhere('slug', $slug);
        }

        if ($coating === null) {
            abort(404);
        }

        return view('pages.coatings.show', [
            'source' => $source,
            'coating' => $coating,
        ]);
    }

    /**
     * Display the Sektörler page.
     */
    public function sectors(): View
    {
        return view('pages.sectors.index', [
            'source' => $this->sourceResolver->resolve(),
        ]);
    }

    /**
     * Display the Evsel Ekipmanlar page.
     */
    public function evsel(): View
    {
        return view('pages.sectors.evsel', [
            'source' => $this->sourceResolver->resolve(),
        ]);
    }

    /**
     * Display the Gıda Sanayi page.
     */
    public function gida(): View
    {
        return view('pages.sectors.gida', [
            'source' => $this->sourceResolver->resolve(),
        ]);
    }

    /**
     * Display the Mutfak Ekipmanları page.
     */
    public function mutfak(): View
    {
        return view('pages.sectors.mutfak', [
            'source' => $this->sourceResolver->resolve(),
        ]);
    }

    /**
     * Display the Galeri page.
     */
    public function gallery(): View
    {
        return view('pages.gallery', [
            'source' => $this->sourceResolver->resolve(),
        ]);
    }

    /**
     * Display the web-native Digital Catalog page backed by database records.
     */
    public function catalog(): View
    {
        CatalogSeeder::ensureSeeded();

        $settings = CatalogSetting::current();

        $categories = CatalogCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->with([
                'items' => function ($query): void {
                    $query->where('is_published', true)
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->with(['images' => fn ($imgQuery) => $imgQuery->orderBy('sort_order')->orderBy('id')]);
                },
            ])
            ->get()
            ->filter(fn (CatalogCategory $cat): bool => $cat->items->isNotEmpty())
            ->values();

        $publishedItems = $categories->flatMap(fn (CatalogCategory $cat) => $cat->items)->values();

        $featuredItems = $publishedItems->where('is_featured', true)->take(4)->values();
        if ($featuredItems->count() < 4) {
            $missingCount = 4 - $featuredItems->count();
            $fallback = $publishedItems
                ->whereNotIn('id', $featuredItems->pluck('id')->all())
                ->take($missingCount);
            $featuredItems = $featuredItems->concat($fallback)->values();
        }

        $serializedCategories = $categories->map(fn (CatalogCategory $cat): array => [
            'id' => $cat->slug,
            'label' => $cat->name,
            'subtitle' => $cat->subtitle,
            'page_ref' => $cat->page_ref,
        ])->values()->all();

        $serializedItems = $publishedItems->map(function (CatalogItem $item): array {
            $gallery = $item->images
                ->map(fn ($img): array => [
                    'url' => $img->imageUrl() ?? '',
                    'caption' => $img->caption ?? $item->title,
                ])
                ->filter(fn (array $entry): bool => $entry['url'] !== '')
                ->values()
                ->all();

            $primaryUrl = $item->primaryImageUrl();
            if ($gallery === []) {
                $gallery[] = [
                    'url' => $primaryUrl,
                    'caption' => $item->title,
                ];
            }

            return [
                'id' => (string) $item->slug,
                'category' => (string) ($item->category?->slug ?? ''),
                'page_ref' => (string) ($item->page_ref ?? ''),
                'title' => (string) $item->title,
                'subtitle' => (string) ($item->subtitle ?? ''),
                'image' => $primaryUrl,
                'description' => (string) ($item->description ?? ''),
                'specs_title' => (string) ($item->specs_title ?? ''),
                'specs' => is_array($item->specs) ? array_values($item->specs) : [],
                'gallery' => $gallery,
            ];
        })->values()->all();

        return view('pages.catalog.index', [
            'source' => config('das_source', []),
            'catalogMeta' => config('digital_catalog.meta', []),
            'settings' => $settings,
            'categories' => $categories,
            'publishedItems' => $publishedItems,
            'featuredItems' => $featuredItems,
            'serializedCategories' => $serializedCategories,
            'serializedItems' => $serializedItems,
        ]);
    }

    /**
     * Display all active services (CMS compatibility).
     */
    public function services(): View
    {
        $services = Service::active()->get();
        $categories = $services->pluck('category')->filter()->unique()->values();

        return view('pages.services.index', [
            'services' => $services,
            'categories' => $categories,
        ]);
    }

    /**
     * Display a specific service detail page (CMS compatibility).
     */
    public function serviceDetail(string $slug): View
    {
        $service = Service::active()->where('slug', $slug)->firstOrFail();
        $relatedServices = Service::active()
            ->where('id', '!=', $service->id)
            ->take(3)
            ->get();

        return view('pages.services.show', [
            'service' => $service,
            'relatedServices' => $relatedServices,
        ]);
    }

    /**
     * Display all active projects (CMS compatibility).
     */
    public function projects(): View
    {
        $projects = Project::active()->get();
        $categories = $projects->pluck('category')->filter()->unique()->values();
        $galleryImages = GalleryImage::active()->with('project')->get();

        return view('pages.projects.index', [
            'projects' => $projects,
            'categories' => $categories,
            'galleryImages' => $galleryImages,
        ]);
    }

    /**
     * Display a single project detail page (CMS compatibility).
     */
    public function projectDetail(string $slug): View
    {
        $project = Project::active()
            ->with(['galleryImages' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProjects = Project::active()
            ->where('id', '!=', $project->id)
            ->take(3)
            ->get();

        return view('pages.projects.show', [
            'project' => $project,
            'relatedProjects' => $relatedProjects,
        ]);
    }
}
