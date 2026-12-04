<?php

namespace App\Models;

use App\Services\CatalogStorageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sector extends Model
{
    use SoftDeletes;
    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'number',
        'name',
        'description',
        'image_path',
        'sort_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Public browser URL for the sector cover photo.
     */
    public function imageUrl(): ?string
    {
        return CatalogStorageService::url($this->image_path);
    }

    /**
     * Convert DB record into array format used by public Sector templates.
     *
     * @return array<string, mixed>
     */
    public function toTemplateArray(): array
    {
        return [
            'slug' => $this->slug,
            'number' => $this->number,
            'name' => $this->name,
            'description' => $this->description ?? '',
            'image' => $this->image_path,
            'image_url' => $this->imageUrl(),
        ];
    }
}
