<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Source;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SourceController extends Controller
{
    /**
     * ソース一覧と登録フォームを表示する。
     */
    public function index(): View
    {
        $sources = Source::query()
            ->withCount('articles')
            ->latest()
            ->get();

        return view('admin.sources.index', compact('sources'));
    }

    /**
     * ソースを登録する。
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:rss,api'],
            'language' => ['required', 'in:ja,en,other'],
            'category' => ['required', 'in:ai,dev,cloud,tech,other'],
            'feed_url' => ['required', 'url', 'max:2048', 'unique:sources,feed_url'],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'name' => 'ソース名',
            'type' => '取得種別',
            'language' => '言語',
            'category' => 'カテゴリ',
            'feed_url' => 'フィード URL',
            'is_active' => '有効状態',
        ]);

        Source::create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'language' => $validated['language'],
            'category' => $validated['category'],
            'feed_url' => $validated['feed_url'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.sources.index')
            ->with('status', 'ニュースソースを登録しました。');
    }

    /**
     * ソース編集画面を表示する。
     */
    public function edit(Source $source): View
    {
        return view('admin.sources.edit', compact('source'));
    }

    /**
     * ソースを更新する。
     */
    public function update(Request $request, Source $source): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:rss,api'],
            'language' => ['required', 'in:ja,en,other'],
            'category' => ['required', 'in:ai,dev,cloud,tech,other'],
            'feed_url' => ['required', 'url', 'max:2048', "unique:sources,feed_url,{$source->id}"],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'name' => 'ソース名',
            'type' => '取得種別',
            'language' => '言語',
            'category' => 'カテゴリ',
            'feed_url' => 'フィード URL',
            'is_active' => '有効状態',
        ]);

        $source->update([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'language' => $validated['language'],
            'category' => $validated['category'],
            'feed_url' => $validated['feed_url'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.sources.index')
            ->with('status', 'ニュースソースを更新しました。');
    }

    /**
     * ソースの有効・無効を切り替える。
     */
    public function toggle(Source $source): RedirectResponse
    {
        $source->update([
            'is_active' => ! $source->is_active,
        ]);

        return redirect()
            ->route('admin.sources.index')
            ->with('status', 'ニュースソースの状態を更新しました。');
    }

    /**
     * ソースを削除する。
     */
    public function destroy(Source $source): RedirectResponse
    {
        $source->delete();

        return redirect()
            ->route('admin.sources.index')
            ->with('status', 'ニュースソースを削除しました。');
    }
}
