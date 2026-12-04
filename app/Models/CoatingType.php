<?php

namespace App\Models;

use App\Services\CatalogStorageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CoatingType extends Model
{
    use SoftDeletes;
    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'number',
        'list_title',
        'short_name',
        'name',
        'anchor',
        'home_summary',
        'paragraphs',
        'specs',
        'temperature_resistance',
        'chemical_resistance',
        'card_image_path',
        'banner_image_path',
        'sort_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'paragraphs' => 'array',
            'specs' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Public browser URL for the card image.
     */
    public function cardImageUrl(): ?string
    {
        return CatalogStorageService::url($this->card_image_path);
    }

    /**
     * Public browser URL for the banner image.
     */
    public function bannerImageUrl(): ?string
    {
        return CatalogStorageService::url($this->banner_image_path);
    }

    /**
     * Convert DB record into the array shape consumed by public Coating templates.
     *
     * @return array<string, mixed>
     */
    public function toTemplateArray(): array
    {
        return [
            'slug' => $this->slug,
            'number' => $this->number,
            'list_title' => $this->list_title,
            'short_name' => $this->short_name,
            'name' => $this->name,
            'anchor' => $this->anchor,
            'home_summary' => $this->home_summary ?? '',
            'paragraphs' => is_array($this->paragraphs) ? $this->paragraphs : [],
            'specs' => is_array($this->specs) ? $this->specs : [],
            'temperature_resistance' => $this->temperature_resistance,
            'chemical_resistance' => $this->chemical_resistance,
            'card_image' => $this->card_image_path,
            'banner_image' => $this->banner_image_path,
            'card_image_url' => $this->cardImageUrl(),
            'banner_image_url' => $this->bannerImageUrl(),
        ];
    }
}
