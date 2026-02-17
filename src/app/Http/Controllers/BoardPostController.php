<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BoardPost;

class BoardPostController extends Controller
{
    private function dailyDisplayName(Request $request): string
    {
        $today = now()->toDateString(); // 例: 2026-01-03

        // 今日の別名が既にあれば使う
        if (
            $request->session()->get('daily_alias_date') === $today
            && $request->session()->has('daily_alias_name')
        ) {
            return $request->session()->get('daily_alias_name');
        }
        // 日付が変わった or 初回なら新しく作る
        $alias = '森の住人#' . random_int(1000, 9999);

        $request->session()->put('daily_alias_date', $today);
        $request->session()->put('daily_alias_name', $alias);

        return $alias;
    }

    public function index()
    {
        $posts = BoardPost::where('status', 'active')
            ->latest()
            ->paginate(10);

        // セッションID と user_id を取得
        $sessionId = session()->getId();
        $userId = auth()->id();

        $posts->transform(function ($post) use ($sessionId, $userId) {
            $post->reacted_by_me = $post->reactions()
                ->when($userId, fn($q) => $q->where('user_id', $userId))
                ->when(!$userId, fn($q) => $q->where('session_id', $sessionId))
                ->where('type', 'me_too')
                ->exists();

            return $post;
        });
                
        return view('board.index', compact('posts'));

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'in:talk,worry,thanks'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $displayName = $this->dailyDisplayName($request);

        BoardPost::create([
            'category' => $validated['category'],
            'body' => $validated['body'],
            'display_name' => $displayName,

            // 表示名は別名なので、紐づいても投稿者には見えない(運営のための裏紐付け)
            'user_id' => auth()->check() ? auth()->id() : null,
            'status' => 'active',
            'me_too_count' => 0,
        ]);

        return back()->with('status', '投稿を受け取りました。');
    }

}