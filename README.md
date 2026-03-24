# Tech AI News MVP

Laravel 12 + MySQL を前提にした、テック・AI ニュースにコメントできる Web アプリです。Blade ベースで構成し、日本語のテック・AI ニュースを主軸に、RSS ベースのニュース収集、記事一覧、記事詳細、コメント投稿、管理者向けソース管理、定期取得までを MVP としてまとめています。

## 主な機能

- RSS / Atom からニュースソースを取得
- 記事一覧ページ
- 記事詳細ページ
- ログイン済みユーザのみコメント投稿可能
- 管理者向けニュースソース管理
- `news:fetch` による一括取得
- Laravel Scheduler による定期実行
- URL ハッシュ / コンテンツハッシュによる重複除去
- SourceSeeder による初期 RSS ソース投入

## データ設計

### `users`

- `id`
- `name`
- `email`
- `password`
- `is_admin`
- timestamps

### `sources`

- `id`
- `name`
- `type`
- `language`
- `category`
- `feed_url`
- `is_active`
- `last_fetched_at`
- timestamps

### `articles`

- `id`
- `source_id`
- `title`
- `summary`
- `original_url`
- `published_at`
- `image_url`
- `url_hash`
- `content_hash`
- timestamps

本文は保持せず、タイトル・要約・元記事 URL・公開日時・画像 URL のみ保存します。

### `comments`

- `id`
- `article_id`
- `user_id`
- `body`
- timestamps

## ローカル起動手順

### 1. 依存関係をインストール

```bash
composer install
```

### 2. `.env` を作成

```bash
copy .env.example .env
php artisan key:generate
```

`.env` の例:

```env
APP_NAME="Tech AI News"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

APP_LOCALE=ja
APP_FALLBACK_LOCALE=ja
APP_FAKER_LOCALE=ja_JP

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=news_laravel
DB_USERNAME=root
DB_PASSWORD=secret
```

### 3. MySQL データベースを作成

```sql
CREATE DATABASE news_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. マイグレーションを実行

```bash
php artisan migrate
```

追加 migration で以下も安全側に反映されます。

- `users.is_admin`
- `sources.feed_url` の unique
- `articles.url_hash` / `articles.content_hash` の unique

### 5. 初期 RSS ソースを seed

```bash
php artisan db:seed --class=SourceSeeder
```

登録される初期ソース:

- ITmedia AI+
- ITmedia NEWS
- ＠IT
- CodeZine
- Publickey
- 窓の杜

初期状態では、上記 6 ソースはすべて `language=ja` かつ `is_active=true` で登録されます。
カテゴリは `ai`, `dev`, `cloud`, `tech` の簡易分類を設定しています。

### 6. 管理者ユーザを作成

通常の新規登録画面からユーザを 1 人作成し、その後 `is_admin` を更新してください。

```sql
UPDATE users SET is_admin = 1 WHERE email = 'admin@example.com';
```

### 7. ニュース取得を実行

```bash
php artisan news:fetch
```

コマンドではソースごとの以下を確認できます。

- 成功 / 失敗
- 取得件数
- 追加件数
- スキップ件数
- 失敗時の詳細メッセージ

### 8. アプリを起動

```bash
php artisan serve
```

ブラウザで `http://localhost:8000/articles` を開きます。

## RSS 動作確認手順

1. `php artisan db:seed --class=SourceSeeder` を実行
2. `php artisan news:fetch` を実行
3. 成功ソース数 / 失敗ソース数 / 追加件数を確認
4. `/articles` に記事が表示されることを確認
5. 一覧と管理画面でソース言語とカテゴリが期待どおり表示されることを確認
6. `/articles/{id}` で要約が HTML ではなく安全なテキストとして表示されることを確認
7. ログイン後にコメント投稿できることを確認

失敗ソースがあっても `news:fetch` 全体は継続し、他のソースの取得は止まりません。

## 日本語ソース運用

- SourceSeeder は日本語ソース中心です
- `sources.language` で `ja`, `en`, `other` を管理します
- `sources.category` で `ai`, `dev`, `cloud`, `tech`, `other` を管理します
- 管理画面ではソースの追加だけでなく、URL 編集と有効/無効切り替えができます
- RSS URL 変更時は `/admin/sources` から編集してください
- 初期運用では 6 ソースすべてを有効にしたまま収集し、取り込み状況を見て必要に応じて個別停止します

## すべて有効化した状態での運用方針

- まずは 6 ソースすべてを `is_active=true` で運用します
- ノイズが多い媒体や重複が目立つ媒体が出たら、管理画面から source 単位で停止します
- カテゴリ別の偏りを見たい場合は `sources.category` を基準に集計・絞り込みを追加しやすい構成です
- RSS URL の変更や停止は管理画面の編集機能で追従します

## 将来の重複表示対策

- 同一 `original_url` は `url_hash` で重複防止しています
- タイトルと要約が同じ記事は `content_hash` で重複防止しています
- そのため、複数ソースが同じ記事 URL を配信しても二重登録されません
- URL は異なるが内容が同じ転載・再配信記事は `content_hash` によりスキップされる場合があります
- 逆に、要約文が少し異なると別記事として残る可能性があります
- 将来一覧上の重複表示をさらに減らしたい場合は、`source_id` 単位ではなく記事グルーピング表示を追加する方針が取りやすいです

## スケジューラと cron 設定

アプリケーション側では [bootstrap/app.php](bootstrap/app.php) で以下を設定しています。

```php
$schedule->command('news:fetch')->hourly();
```

OS 側では `schedule:run` を 1 分ごとに実行してください。

Linux crontab:

```cron
* * * * * cd /var/www/news_laravel && php artisan schedule:run >> /dev/null 2>&1
```

## AWS Lightsail デプロイ前提

### 想定構成

- Ubuntu on AWS Lightsail
- Nginx
- PHP 8.2+
- Composer
- MySQL 8.x

### デプロイ手順

1. サーバに PHP、Composer、Nginx、MySQL をインストール
2. アプリを `/var/www/news_laravel` に配置
3. `.env` に本番の DB / APP_URL / APP_ENV を設定
4. `composer install --no-dev --optimize-autoloader`
5. `php artisan key:generate`
6. `php artisan migrate --force`
7. `php artisan db:seed --class=SourceSeeder --force`
8. `php artisan config:cache`
9. `php artisan route:cache`
10. `php artisan view:cache`
11. `storage` と `bootstrap/cache` に書き込み権限を付与
12. Nginx の document root を `public/` に設定
13. cron に `php artisan schedule:run` を登録
14. 初回だけ `php artisan news:fetch` を手動実行して記事投入を確認

### Nginx 設定の要点

- `root /var/www/news_laravel/public;`
- `index index.php;`
- `try_files $uri $uri/ /index.php?$query_string;`
- PHP-FPM へ `index.php` を転送

## 本番前チェックリスト

- `.env` が本番値になっている
- `APP_DEBUG=false`
- `APP_URL` が本番 URL になっている
- `php artisan migrate --force` が完了している
- `php artisan db:seed --class=SourceSeeder --force` が完了している
- 管理者ユーザに `is_admin=1` が付いている
- `php artisan news:fetch` が成功し、記事が表示される
- 初期 6 ソースが `is_active=1` で登録されている
- 失敗ソースがある場合はフィード URL とレスポンスを確認した
- cron で `schedule:run` が動いている
- `storage` / `bootstrap/cache` の権限が適切
- `config:cache`, `route:cache`, `view:cache` を実行済み

## RSS 取得設計

- `sources.type = rss` は `RssNewsFetcher` で処理
- 将来 API 取得を追加する場合は `NewsFetcher` の分岐を増やして対応可能
- 1 ソース失敗でも全体停止しない
- ソースごとの実行結果を `news:fetch` に集計表示
- 要約は保存時にタグ除去し、Blade 表示側でも `strip_tags` を通す
- `sources.language` でニュース言語を管理
- `sources.category` でカテゴリを管理

## 画面構成

- `/articles`: 記事一覧
- `/articles/{article}`: 記事詳細とコメント一覧
- `/login`: ログイン
- `/register`: 新規登録
- `/admin/sources`: 管理者向けニュースソース管理
- `/admin/sources/{source}/edit`: ソース編集

## 注意点

- RSS / Atom の形式差は最低限吸収しています
- 本文は保存していません
- コメント投稿はログイン必須です
- 管理画面は `is_admin = 1` のユーザのみアクセスできます
- 初期 seed は日本語ソース 6 件をすべて有効化した構成です
- フィード側の仕様変更やアクセス制限により、一部ソースは取得失敗することがあります
