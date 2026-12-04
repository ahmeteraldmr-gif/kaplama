<?php

namespace App\Models;

use App\Services\SiteSourceResolver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MediaAsset extends Model
{
    use SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'alt_text',
        'caption',
        'type',
        'file_path',
        'poster_path',
        'mime_type',
        'file_size',
        'usage_hint',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function url(): string
    {
        return asset(SiteSourceResolver::assetRelativePath($this->file_path) ?? $this->file_path);
    }

    public function posterUrl(): ?string
    {
        if (empty($this->poster_path)) {
            return null;
        }

        return asset(SiteSourceResolver::assetRelativePath($this->poster_path) ?? $this->poster_path);
    }

    public function formattedSize(): string
    {
        if ($this->file_size >= 1048576) {
            return number_format($this->file_size / 1048576, 2) . ' MB';
        }
        if ($this->file_size >= 1024) {
            return number_format($this->file_size / 1024, 0) . ' KB';
        }

        return $this->file_size . ' B';
    }
}
