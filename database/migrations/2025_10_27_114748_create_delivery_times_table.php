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
        Schema::create('delivery_times', function (Blueprint $table) {
            $table->id(); 
            $table->foreignId('curriculums_id')->constrained('curriculums') ->onDelete('cascade')->comment('curriculumsテーブルのidと紐づく'); 
            $table->dateTime('delivery_from')->comment('カリキュラムの公開開始日時');
            $table->dateTime('delivery_to')->comment('カリキュラムの公開終了日時');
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
        Schema::dropIfExists('delivery_times');
    }
};
