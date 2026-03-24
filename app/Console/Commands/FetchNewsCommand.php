<?php

namespace App\Console\Commands;

use App\Services\News\NewsFetcher;
use Illuminate\Console\Command;

class FetchNewsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'news:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '登録済みニュースソースから記事を取得します。';

    /**
     * Execute the console command.
     */
    public function handle(NewsFetcher $newsFetcher): int
    {
        $this->info('ニュース取得を開始します。');

        $result = $newsFetcher->fetchAll();

        $this->newLine();
        $this->table(
            ['ID', 'ソース', '状態', '取得件数', '追加件数', 'スキップ件数', '詳細'],
            collect($result['results'])
                ->map(fn (array $row) => [
                    $row['source_id'],
                    $row['source_name'],
                    $row['status'] === 'success' ? '成功' : '失敗',
                    $row['fetched'],
                    $row['inserted'],
                    $row['skipped'],
                    $row['error'] ?? '-',
                ])
                ->all()
        );

        $this->newLine();
        $this->info("対象ソース数: {$result['sources']}");
        $this->info("成功ソース数: {$result['succeeded']}");
        $this->info("失敗ソース数: {$result['failed']}");
        $this->info("取得記事数: {$result['fetched']}");
        $this->info("新規記事数: {$result['inserted']}");
        $this->info("重複スキップ数: {$result['skipped']}");

        return $result['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}
