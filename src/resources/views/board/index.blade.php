@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/board/index.css') }}">
<link rel="stylesheet" href="{{ asset('css/board/form.css') }}">
@endsection

@section('content')
<section class="board">
  <h2>森の掲示板</h2>

  {{-- 投稿フォーム --}}
  @include('board.form')

  {{-- 投稿一覧 --}}
  @foreach ($posts as $post)
  <div class="board-posts">
    <div class="board-post">
      <p class="post-meta">
        <span class="post-name">{{ $post->display_name }}</span>
        <span class="post-date">{{ $post->created_at->format('Y/m/d H:i') }}</span>
      </p>

      <p class="post-category">
        @if ($post->category === 'talk') つぶやき
        @elseif ($post->category === 'worry') しんどい・相談
        @elseif ($post->category === 'thanks') 小さな報告
        @endif
      </p>

      <p class="post-body">{{ $post->body }}</p>
      {{-- 私も --}}
      <div class="post-actions">
        <form action="{{ route('board.me-too.store', $post) }}" method="POST">
          @csrf
        <button type="submit"
                class="me-too-button {{ $post->reacted_by_me ? 'is-reacted' : '' }}">
            私も
            <span class="me-too-count">{{ $post->me_too_count }}</span>
        </button>
        </form>
      </div>
  </div>
  @endforeach

  {{ $posts->links() }}
</section>
@endsection