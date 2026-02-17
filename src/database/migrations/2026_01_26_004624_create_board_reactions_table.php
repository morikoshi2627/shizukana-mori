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
        Schema::create('board_reactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('board_post_id')
                ->constrained('board_posts')
                ->onDelete('cascade');

            // ログイン実装後に使う予定
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // 今は匿名運用なので session_id で「同じ人」を判定
            $table->string('session_id')->nullable();

            // 将来的に「💗」とか別種リアクションを増やす余地
            $table->string('type')->default('me_too');

            $table->timestamps();

            // 同じ人が同じ投稿に同じリアクションを2回押せないように
            $table->unique(['board_post_id', 'user_id', 'type']);
            $table->unique(['board_post_id', 'session_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('board_reactions');
    }
};
