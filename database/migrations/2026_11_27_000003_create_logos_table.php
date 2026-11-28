<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logos', function (Blueprint $t) {
            $t->id();
            $t->string('name', 120)->nullable();      // nama internal untuk admin
            $t->string('placement', 20)->index();     // main | favicon
            $t->string('image');
            $t->boolean('show_name')->default(true);  // tampilkan teks "GAPATRA." di samping logo
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logos');
    }
};
