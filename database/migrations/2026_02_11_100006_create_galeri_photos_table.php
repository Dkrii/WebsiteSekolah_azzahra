<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('galeri_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('album_id')->constrained('galeri_albums')->cascadeOnDelete();
            $table->string('photo_url');
            $table->string('caption')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('galeri_photos');
    }
};
