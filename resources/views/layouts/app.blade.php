<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tech AI News')</title>
    <style>
        :root {
            --bg: #f3f4f6;
            --card: #ffffff;
            --text: #111827;
            --muted: #6b7280;
            --line: #d1d5db;
            --brand: #0f766e;
            --brand-dark: #115e59;
            --danger: #b91c1c;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: linear-gradient(180deg, #ecfeff 0%, var(--bg) 240px);
            color: var(--text);
            font-family: "Hiragino Sans", "Yu Gothic", sans-serif;
            line-height: 1.7;
        }
        a { color: var(--brand-dark); text-decoration: none; }
        a:hover { text-decoration: underline; }
        .container { max-width: 1080px; margin: 0 auto; padding: 24px 16px 64px; }
        .topbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(209, 213, 219, 0.9);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .topbar-inner {
            max-width: 1080px;
            margin: 0 auto;
            padding: 14px 16px;
            display: flex;
            gap: 16px;
            align-items: center;
            justify-content: space-between;
        }
        .brand { font-size: 20px; font-weight: 700; letter-spacing: 0.02em; }
        .nav, .nav form { display: flex; gap: 12px; align-items: center; margin: 0; }
        .card {
            background: var(--card);
            border: 1px solid rgba(209, 213, 219, 0.8);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
        }
        .grid { display: grid; gap: 20px; }
        .article-grid { grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
        .meta { color: var(--muted); font-size: 14px; }
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 999px;
            background: var(--brand);
            color: #fff;
            padding: 10px 16px;
            font: inherit;
            cursor: pointer;
        }
        .button.secondary { background: #1f2937; }
        .button.danger { background: var(--danger); }
        .field { display: grid; gap: 6px; margin-bottom: 16px; }
        .input, .textarea, .select {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px 14px;
            background: #fff;
            font: inherit;
        }
        .textarea { min-height: 120px; resize: vertical; }
        .headline { margin: 0 0 8px; font-size: 32px; line-height: 1.2; }
        .section-title { margin-top: 0; margin-bottom: 12px; font-size: 24px; }
        .article-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 14px;
            background: #e5e7eb;
        }
        .alert {
            margin-bottom: 20px;
            padding: 14px 16px;
            border-radius: 12px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
        }
        .error-list {
            margin: 0 0 20px;
            padding: 14px 16px 14px 32px;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }
        .comment + .comment {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
        }
        .pagination {
            margin-top: 24px;
            display: flex;
            justify-content: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 12px 10px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }
        @media (max-width: 640px) {
            .topbar-inner, .nav, .nav form { flex-wrap: wrap; }
            .headline { font-size: 28px; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('articles.index') }}">Tech AI News</a>
            <nav class="nav">
                <a href="{{ route('articles.index') }}">記事一覧</a>
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.sources.index') }}">ソース管理</a>
                    @endif
                    <span>{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="button secondary" type="submit">ログアウト</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">ログイン</a>
                    <a href="{{ route('register') }}">新規登録</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @yield('content')
    </main>
</body>
</html>
