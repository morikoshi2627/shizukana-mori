<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shizukana-mori</title>
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/layouts/app.css') }}" />

  @yield('css')

</head>

<body>
  <div class="container">

      {{-- ヘッダー --}}
  <header class="header">
    <div class="header-inner">
      <a class="header-logo" href="/"> 静かな森 <span class="sub">〜あなたの居場所〜</span> </a>
    </div>
  </header>

    {{-- 左サイドバー（旧：フッターリンク） --}}
    <aside class="sidebar">
      <ul class="sidebar-links">
          <li class="footer-nav-li">
            <a class="footer-nav-button" href="{{ url('/') }}">Page Topへ</a>
          </li>
          <li class="footer-nav-li">
            <a class="footer-nav-button" href="{{ url('/guarantee') }}">利用規約</a>
          </li>
          <li class="footer-nav-li">
            <a class="footer-nav-button" href="{{ url('/career-support') }}">プライバシーポリシー</a>
          </li>
          <li class="footer-nav-li">
            <a class="footer-nav-button" href="{{ url('/learning-support') }}">免責</a>
          </li>
          <li class="footer-nav-li">
            <a class="footer-nav-button" href="{{ url('/pricing') }}">お問い合わせ</a>
          </li>
          <li class="footer-nav-li">
            <a class="footer-nav-button" href="{{ url('/results') }}">ココナラ導線</a>
          </li>
          <li class="footer-nav-li">
            <a class="footer-nav-button" href="{{ url('/counseling') }}">※医療ではない注意書き</a>
          </li>
        </ul>
    </aside>

    {{-- メインコンテンツ --}}
<main class="main">
    @yield('content')
  </main>

    {{-- 下フッター（コピーライトのみ） --}}
    <footer class="footer">
      <div class="copyright">
        Copyright © shizukana-mori All Rights Reserved.
      </div>
    </footer>

  </div>
</body>

</html>