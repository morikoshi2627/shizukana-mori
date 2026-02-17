@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endsection

@section('content')
<section class="hero">

  <h1 class="message">今日もここに来てくれてありがとう。</h1>
  <div class="sub-message">ここは、「心が苦しい」「心が辛い」誰にも言えない気持ちを、安全に吐き出せる場所です。</div>
  <p>
    「ただ誰かに聞いて欲しい」でもいい。<br>
    「同じ気持ちの人はいるのかな」でもいい。<br>
    話したくない時は、「居るだけ」でもいい。<br>
    一人で頑張らなくてもいい。一人で抱えなくてもいい。あなたは一人じゃない。</p>
  <div class="sub-message">
    ここに来るだけで安心できるような、皆さんの居場所となれるような、そんな願いを込めて作ったサイトです。
  </div>

  <div class="moods">
    <div class="mood-title">
      良かったら、ここにあなたの気持ちを置いていってください。<br>
      「今日ここにいる気持ち」に反映されて、気持ちを共有できます。複数選択も可能ですよ。
    </div>
    <div class="mood-note">今の気持ちボタン</div>
    <form class="moods-button" method="POST" action="{{ route('moods.store') }}">
      @csrf
      <button class="submit-button" type="submit" name="mood_key" value="tsurai">今、つらい</button>
      <button class="submit-button" type="submit" name="mood_key" value="kiitehosii">誰かに聞いてほしい</button>
      <button class="submit-button" type="submit" name="mood_key" value="irudakedeii">ここに居るだけでいい</button>
      <button class="submit-button" type="submit" name="mood_key" value="sukoshi_raku">今は少し楽</button>
      <button class="submit-button" type="submit" name="mood_key" value="hitoritokanziru">ひとりだなと感じる</button>
    </form>
    @if(session('mood_clicked'))
    <p class="mood-clicked-message">。・：．*。． あなたの気持ちを受け取りました ．。*．：・。</p>
    @endif

    <div class="mood-today">
      <h3 class="mood-today-title">今日ここにいる気持ち（{{ $today }}）</h3>

      <ul>
        @foreach($moods as $mood)
        <li>
          {{ $mood->label }}：
          {{ $todayCounts[$mood->id] ?? 0 }} 人
        </li>
        @endforeach
      </ul>
    </div>
  </div>

  <div class="latest-board">
    <div class="latest-board-header">
      <h3 class="latest-title">森の掲示板（新着）</h3>
      <a class="latest-link" href="{{ route('board.index') }}">掲示板へ →</a>
    </div>

    @if($latestPosts->isEmpty())
    <p class="latest-empty">まだ投稿はありません。</p>
    @else
    <div class="latest-list">
      @foreach($latestPosts as $post)
      <div class="latest-item">
        <div class="latest-meta">
          <span class="latest-name">{{ $post->display_name }}</span>
          <span class="latest-dot">・</span>
          <span class="latest-date">{{ $post->created_at->format('Y/m/d H:i') }}</span>
        </div>

        <div class="latest-category">
          @if ($post->category === 'talk') つぶやき
          @elseif ($post->category === 'worry') しんどい・相談
          @elseif ($post->category === 'thanks') 小さな報告
          @endif
        </div>

        <div class="latest-body">
          {{ \Illuminate\Support\Str::limit($post->body, 80) }}
        </div>
      </div>
      @endforeach
    </div>
    @endif
  </div>

</section>
@endsection