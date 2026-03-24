<?php

namespace App\Services\News;

use App\Models\Article;
use App\Models\Source;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class NewsFetcher
{
    public function __construct(
        protected RssNewsFetcher $rssNewsFetcher,
    ) {
    }

    /**
     * 有効なソースをまとめて取得する。
     *
     * @return array<string, mixed>
     */
    public function fetchAll(): array
    {
        $sources = Source::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $inserted = 0;
        $skipped = 0;
        $fetched = 0;
        $failed = 0;
        $results = [];

        foreach ($sources as $source) {
            try {
                $result = $this->fetchFromSource($source);

                $inserted += $result['inserted'];
                $skipped += $result['skipped'];
                $fetched += $result['fetched'];

                $results[] = [
                    'source_id' => $source->id,
                    'source_name' => $source->name,
                    'status' => 'success',
                    'fetched' => $result['fetched'],
                    'inserted' => $result['inserted'],
                    'skipped' => $result['skipped'],
                    'error' => null,
                ];
            } catch (Throwable $throwable) {
                report($throwable);
                $failed++;

                $results[] = [
                    'source_id' => $source->id,
                    'source_name' => $source->name,
                    'status' => 'failed',
                    'fetched' => 0,
                    'inserted' => 0,
                    'skipped' => 0,
                    'error' => $throwable->getMessage(),
                ];
            }
        }

        return [
            'sources' => $sources->count(),
            'succeeded' => $sources->count() - $failed,
            'failed' => $failed,
            'fetched' => $fetched,
            'inserted' => $inserted,
            'skipped' => $skipped,
            'results' => $results,
        ];
    }

    /**
     * 単一ソースから記事を取得する。
     *
     * @return array<string, int>
     */
    public function fetchFromSource(Source $source): array
    {
        $items = match ($source->type) {
            'rss' => $this->rssNewsFetcher->fetch($source),
            default => throw new \RuntimeException("未対応の取得種別です: {$source->type}"),
        };

        $fetched = $items->count();
        $inserted = 0;
        $skipped = 0;

        $items->each(function (array $item) use ($source, &$inserted, &$skipped): void {
                if (blank($item['title'] ?? null) || blank($item['original_url'] ?? null)) {
                    $skipped++;

                    return;
                }

                $urlHash = hash('sha256', Str::lower(trim($item['original_url'])));
                $contentHash = hash('sha256', Str::lower(trim(($item['title'] ?? '').'|'.($item['summary'] ?? ''))));

                $exists = Article::query()
                    ->where('url_hash', $urlHash)
                    ->orWhere('content_hash', $contentHash)
                    ->exists();

                if ($exists) {
                    $skipped++;

                    return;
                }

                DB::transaction(function () use ($source, $item, $urlHash, $contentHash, &$inserted): void {
                    Article::create([
                        'source_id' => $source->id,
                        'title' => $item['title'],
                        'summary' => $item['summary'],
                        'original_url' => $item['original_url'],
                        'published_at' => $item['published_at'],
                        'image_url' => $item['image_url'],
                        'url_hash' => $urlHash,
                        'content_hash' => $contentHash,
                    ]);

                    $inserted++;
                });
            });

        $source->forceFill([
            'last_fetched_at' => now(),
        ])->save();

        return [
            'fetched' => $fetched,
            'inserted' => $inserted,
            'skipped' => $skipped,
        ];
    }
}
