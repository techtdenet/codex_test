<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Source extends Model
{
    use HasFactory;

    /**
     * 一括代入を許可する属性。
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'type',
        'language',
        'category',
        'feed_url',
        'is_active',
        'last_fetched_at',
    ];

    /**
     * キャスト定義。
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_fetched_at' => 'datetime',
        ];
    }

    /**
     * 画面表示用の言語ラベル。
     */
    public function getLanguageLabelAttribute(): string
    {
        return match ($this->language) {
            'ja' => '日本語',
            'en' => '英語',
            default => strtoupper((string) $this->language),
        };
    }

    /**
     * 画面表示用のカテゴリラベル。
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'ai' => 'AI',
            'dev' => '開発',
            'cloud' => 'クラウド',
            'tech' => 'テック',
            default => strtoupper((string) $this->category),
        };
    }

    /**
     * ソースに紐づく記事一覧。
     */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
