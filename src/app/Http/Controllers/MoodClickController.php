<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MoodClick;
use App\Models\MoodDefinition;


class MoodClickController extends Controller
{
    public function store(Request $request)
    {
        // バリデーション（最低限）
        $validated = $request->validate([
            'mood_key' => ['required', 'in:tsurai,kiitehosii,irudakedeii,sukoshi_raku,hitoritokanziru'],
        ]);


        $mood = MoodDefinition::where('key', $validated['mood_key'])
            ->where('is_active', true)
            ->firstOrFail();

        $today = now()->toDateString();

        // 既存行があれば+1、なければ作って+1
        $row = MoodClick::firstOrCreate(
            ['mood_definition_id' => $mood->id, 'clicked_on' => $today],
            ['count' => 0]
        );
        $row->increment('count');


        return redirect()
            ->route('home.index')
            ->with('mood_clicked', $validated['mood_key']);
    }
}