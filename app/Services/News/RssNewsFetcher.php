<?php

namespace App\Services\News;

use App\Models\Source;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use SimpleXMLElement;

class RssNewsFetcher
{
    /**
     * RSS または Atom から記事候補を取得する。
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function fetch(Source $source): Collection
    {
        $response = Http::timeout(15)
            ->accept('application/rss+xml, application/atom+xml, application/xml, text/xml')
            ->get($source->feed_url);

        if ($response->failed()) {
            throw new RuntimeException("フィードの取得に失敗しました: {$source->feed_url}");
        }

        $xml = @simplexml_load_string($response->body(), SimpleXMLElement::class, LIBXML_NOCDATA);

        if (! $xml instanceof SimpleXMLElement) {
            throw new RuntimeException("フィードの解析に失敗しました: {$source->feed_url}");
        }

        if (isset($xml->channel->item)) {
            return collect($xml->channel->item)->map(fn (SimpleXMLElement $item) => $this->mapRssItem($item));
        }

        if (isset($xml->entry)) {
            return collect($xml->entry)->map(fn (SimpleXMLElement $item) => $this->mapAtomEntry($item));
        }

        return collect();
    }

    /**
     * RSS item を内部形式へ変換する。
     *
     * @return array<string, mixed>
     */
    protected function mapRssItem(SimpleXMLElement $item): array
    {
        $summary = $this->cleanText((string) ($item->description ?? ''));

        return [
            'title' => $this->cleanText((string) ($item->title ?? '')),
            'summary' => $summary,
            'original_url' => trim((string) ($item->link ?? '')),
            'published_at' => $this->parseDate((string) ($item->pubDate ?? '')),
            'image_url' => $this->extractRssImage($item),
        ];
    }

    /**
     * Atom entry を内部形式へ変換する。
     *
     * @return array<string, mixed>
     */
    protected function mapAtomEntry(SimpleXMLElement $entry): array
    {
        $summary = $this->cleanText((string) ($entry->summary ?? $entry->content ?? ''));

        return [
            'title' => $this->cleanText((string) ($entry->title ?? '')),
            'summary' => $summary,
            'original_url' => $this->extractAtomLink($entry),
            'published_at' => $this->parseDate((string) ($entry->published ?? $entry->updated ?? '')),
            'image_url' => null,
        ];
    }

    /**
     * 配信日時を Carbon へ変換する。
     */
    protected function parseDate(?string $date): ?CarbonImmutable
    {
        if (blank($date)) {
            return null;
        }

        try {
            return CarbonImmutable::parse($date);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * テキストを保存用に整形する。
     */
    protected function cleanText(string $value): ?string
    {
        $decoded = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $withoutDangerousTags = preg_replace('/<(script|style)[^>]*>.*?<\/\1>/isu', ' ', $decoded) ?? $decoded;
        $cleaned = trim(strip_tags($withoutDangerousTags));

        return blank($cleaned) ? null : Str::limit(preg_replace('/\s+/u', ' ', $cleaned) ?? $cleaned, 1000, '...');
    }

    /**
     * RSS 記事から画像 URL を抽出する。
     */
    protected function extractRssImage(SimpleXMLElement $item): ?string
    {
        if (isset($item->enclosure)) {
            $attributes = $item->enclosure->attributes();
            $url = (string) ($attributes['url'] ?? '');

            if (filled($url)) {
                return $url;
            }
        }

        $media = $item->children('media', true);

        if (isset($media->content)) {
            $attributes = $media->content->attributes();
            $url = (string) ($attributes['url'] ?? '');

            if (filled($url)) {
                return $url;
            }
        }

        $description = (string) ($item->description ?? '');

        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $description, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Atom entry のリンクを抽出する。
     */
    protected function extractAtomLink(SimpleXMLElement $entry): string
    {
        foreach ($entry->link as $link) {
            $attributes = $link->attributes();

            if ((string) ($attributes['rel'] ?? 'alternate') === 'alternate') {
                return trim((string) ($attributes['href'] ?? ''));
            }
        }

        return trim((string) ($entry->id ?? ''));
    }
}
