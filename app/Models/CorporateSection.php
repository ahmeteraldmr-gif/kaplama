<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CorporateSection extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'label',
        'eyebrow',
        'title',
        'subtitle',
        'content',
        'items',
        'image_path',
        'sort_order',
        'is_visible',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'items' => 'array',
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
        ];
    }
}
