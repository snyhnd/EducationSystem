<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('curriculums', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255)->comment('カリキュラムのタイトル');
            $table->string('thumbnail', 255)->nullable()->comment('カリキュラムのサムネイル画像パス');
            $table->longText('description')->nullable()->comment('カリキュラム説明文');
            $table->mediumText('video_url')->nullable()->comment('動画URL');
            $table->tinyInteger('alway_delivery_flg')->default(0)->comment('ON:1, OFF:0。常時公開フラグ');
            // クラスID (gradesテーブルとの紐づけ)
            $table->foreignId('grade_id')->constrained('grades') // 'grades'テーブルのidと紐づけ
            ->onDelete('cascade')->comment('grades テーブルのidと紐づく'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('curriculums');
    }
};
