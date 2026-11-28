<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $t) {
            $t->id();
            $t->string('page', 30)->index();      // home, about, programs, ... atau "all"
            $t->string('title', 120)->nullable(); // nama internal untuk admin
            $t->string('image');
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('social_links', function (Blueprint $t) {
            $t->id();
            $t->string('platform', 30);
            $t->string('label', 80)->nullable();
            $t->string('url', 255);
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_links');
        Schema::dropIfExists('banners');
    }
};
