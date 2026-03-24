<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する属性。
     *
     * @var list<string>
     */
    protected $fillable = [
        'source_id',
        'title',
        'summary',
        'original_url',
        'published_at',
        'image_url',
        'url_hash',
        'content_hash',
    ];

    /**
     * キャスト定義。
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    /**
     * 記事の配信元。
     */
    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    /**
     * 記事に紐づくコメント一覧。
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
