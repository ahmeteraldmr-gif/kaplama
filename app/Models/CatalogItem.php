<?php

namespace App\Models;

use App\Services\CatalogStorageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CatalogItem extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'catalog_category_id',
        'slug',
        'title',
        'subtitle',
        'page_ref',
        'primary_image_path',
        'description',
        'specs_title',
        'specs',
        'sort_order',
        'is_published',
        'is_featured',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'specs' => 'array',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Parent category for this catalog item.
     *
     * @return BelongsTo<CatalogCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CatalogCategory::class, 'catalog_category_id');
    }

    /**
     * Gallery images associated with this catalog item.
     *
     * @return HasMany<CatalogItemImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(CatalogItemImage::class, 'catalog_item_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * Public browser URL for the primary cover photo.
     */
    public function primaryImageUrl(): string
    {
        $url = CatalogStorageService::url($this->primary_image_path);

        if ($url !== null) {
            return $url;
        }

        $firstGallery = $this->images->first();
        if ($firstGallery !== null) {
            return $firstGallery->imageUrl() ?? asset('images/hero-industrial.jpg');
        }

        return asset('images/hero-industrial.jpg');
    }
}
