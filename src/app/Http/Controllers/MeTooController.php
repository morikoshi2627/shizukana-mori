<?php

namespace App\Http\Controllers;

use App\Models\BoardPost;
use App\Models\BoardReaction;
use Illuminate\Http\Request;

class MeTooController extends Controller
{
public function store(Request $request, BoardPost $post)
    {
         // 非表示・削除投稿には反応させない
        if ($post->status !== 'active') {
            return back();
        }

         // まだログイン機能がないため session_id をメインに使う
        $sessionId = $request->session()->getId();
        $userId    = auth()->id(); // まだ null 想定でもOK

        $base = [
            'board_post_id' => $post->id,
            'type'          => 'me_too',
        ];

        // ログインがあれば user_id を優先、なければ session_id
        $attributes = $base + (
            $userId
                ? ['user_id' => $userId]
                : ['session_id' => $sessionId]
        );

        // すでに「私も」済みなら何もしない
        $existing = BoardReaction::where($attributes)->first();

        if (! $existing) {
            BoardReaction::create($attributes);
            $post->increment('me_too_count');
        }

        return back();
    }
}
