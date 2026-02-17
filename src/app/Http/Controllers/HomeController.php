<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MoodClick;
use App\Models\MoodDefinition;
use App\Models\BoardPost;

class HomeController extends Controller
{
    public function index()
    {

        $today = now()->toDateString();

        $moods = MoodDefinition::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // 今日の集計を mood_definition_id => count の形にする
        $todayCounts = MoodClick::where('clicked_on', $today)
            ->pluck('count', 'mood_definition_id');

            // 掲示板の新着3件をhomeに表示
        $latestPosts = BoardPost::where('status', 'active')
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('moods', 'todayCounts', 'today', 'latestPosts'));
    }
}
