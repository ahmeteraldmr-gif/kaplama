<?php

namespace App\Models;

use App\Services\CatalogStorageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatalogItemImage extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'catalog_item_id',
        'image_path',
        'caption',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * Parent catalog item.
     *
     * @return BelongsTo<CatalogItem, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(CatalogItem::class, 'catalog_item_id');
    }

    /**
     * Public browser URL for this gallery image.
     */
    public function imageUrl(): ?string
    {
        return CatalogStorageService::url($this->image_path);
    }
}
