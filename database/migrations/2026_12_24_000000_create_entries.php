<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entries', function (Blueprint $t) {
            $t->id();
            $t->string('locale', 2);
            $t->string('type')->index();
            $t->string('path');
            $t->unique(['locale', 'path']);
            $t->string('title', 500);
            $t->text('description')->nullable();
            $t->string('image')->nullable();
            $t->string('upload')->nullable();
            $t->string('buy')->nullable();
            $t->json('blocks')->nullable();
            $t->timestamp('published_at')->nullable()->index();
            $t->integer('position')->default(100);
            $t->timestamps();
        });
        Schema::table('users', fn (Blueprint $t) => $t->boolean('is_admin')->default(false));
    }

    public function down(): void
    {
        Schema::dropIfExists('entries');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
    }
};
