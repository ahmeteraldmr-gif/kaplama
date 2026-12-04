<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfficialDocument extends Model
{
    use SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'eyebrow',
        'title',
        'subtitle',
        'description',
        'pdf_path',
        'pages',
        'facts',
        'results',
        'sort_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pages' => 'array',
            'facts' => 'array',
            'results' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
