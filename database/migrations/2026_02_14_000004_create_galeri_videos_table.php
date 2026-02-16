<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('galeri_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('album_id')->constrained('galeri_albums')->cascadeOnDelete();
            $table->string('video_url');
            $table->string('title')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('galeri_videos');
    }
};
