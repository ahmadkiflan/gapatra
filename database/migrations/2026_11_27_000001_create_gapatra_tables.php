<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('subtitle')->nullable();
            $t->text('description')->nullable();
            $t->text('target')->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('board_members', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('position');
            $t->string('division')->nullable();
            $t->string('level')->default('DPP');
            $t->string('photo')->nullable();
            $t->text('bio')->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('excerpt', 300)->nullable();
            $t->longText('body');
            $t->string('cover')->nullable();
            $t->string('status')->default('draft')->index();
            $t->timestamp('published_at')->nullable()->index();
            $t->timestamps();
        });

        Schema::create('documents', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('file_path');
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('is_public')->default(true);
            $t->timestamps();
        });

        Schema::create('member_registrations', function (Blueprint $t) {
            $t->id();
            $t->string('full_name');
            $t->string('email');
            $t->string('phone', 30);
            $t->string('province');
            $t->string('regency');
            $t->string('district')->nullable();
            $t->string('village')->nullable();
            $t->string('occupation')->nullable();
            $t->string('farm_type')->nullable();
            $t->text('motivation')->nullable();
            $t->string('status')->default('pending')->index();
            $t->timestamp('consent_at');
            $t->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email');
            $t->string('subject');
            $t->text('message');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['contact_messages', 'member_registrations', 'documents', 'posts', 'board_members', 'programs'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
