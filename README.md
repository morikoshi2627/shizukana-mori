# 静かな森 (Shizukana Mori)  

## 概要
「静かな森」は、匿名で安心して気持ちを書き込める  
小さなコミュニティサイトを想定した個人開発アプリです。  

日記投稿・掲示板・気持ちの記録など、  
心の居場所となるサービスを目指して開発しています。  

現在も機能追加・UI改善を行いながら継続開発中です。  


## 主な機能（実装済み）
- 今日の気持ちボタン（当日の集計表示あり）
- トップページに掲示板の新着3件を表示
- 投稿機能（掲示板）
- 投稿一覧表示（匿名なので識別子表示）
- 投稿に「私も」ボタンを設置（いいね機能）
- UIレイアウト作成

※現在も機能追加中


## 開発背景
Laravel学習のアウトプットとして、  
長期的に育てていく個人サービスを想定して開発しています。  

単発の課題制作ではなく、  
継続的に機能追加・改善を行う実務想定の開発を目的としています。


## 使用技術
- Laravel 11.x  
- PHP 8.3 (php-fpm)
- MySQL 8.0.26  
- Docker / Docker Compose  
- HTML / CSS
- Blade  


## 今後の実装予定
- 匿名登録・ログイン機能（メールアドレス登録不要にし、復旧コード方式とする）
- 現在サイトにいる人数集計表示機能
- 登録・ログイン後のみ使用可能な日記機能（一覧表示もあり）
- 管理画面で管理可能（通報一覧・削除・保留・承認・凍結/解除）
- UI改善
- レスポンシブ対応


## 開発環境構築

### Dockerビルド
1. git clone https://github.com/morikoshi2627/shizukana-mori
2. cd shizukana-mori
3. docker-compose build  
4. docker-compose up -d  
5. docker-compose exec php bash  

### Laravel環境構築
1. composer install  
2. cp .env.example .env  
3. php artisan key:generate  
4. `.env`のDB設定を以下のように修正  

    DB_CONNECTION=mysql  
    DB_HOST=mysql  
    DB_PORT=3306  
    DB_DATABASE=shizukana_mori_db  
    DB_USERNAME=shizukana_mori_user  
    DB_PASSWORD=shizukana_mori_pass  
7. ストレージリンクを作成（画像表示のため）  
    php artisan storage:link  

8. データベースを初期化（マイグレーション＋シーディング）  
    php artisan migrate --seed  

### 開発環境
- トップ画面: http://localhost:8081/  

## 画面イメージ

### トップ画面
![トップ](README-images/top.png)

### 投稿画面
![投稿](README-images/board.png)

### 気持ちカウント・新着掲示板
![掲示板](README-images/count.png)
