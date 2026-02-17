<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('board_posts', function (Blueprint $table) {
            $table->id();

            // 投稿カテゴリ（例：つぶやき / 相談 など）
            $table->string('category');

            // 投稿本文
            $table->text('body');

            // 表示名（その日だけ固定の別名）
            $table->string('display_name');

            // ログインユーザー（裏側用・匿名投稿は null 可）
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // 投稿状態
            $table->string('status')->default('active');
            // active / deleted / hidden

            // 共感数
            $table->unsignedInteger('me_too_count')->default(0);

            $table->timestamps();

            // インデックス（一覧・管理用）
            $table->index('category');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('board_posts');
    }
};
