<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('artists', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->string('country')->nullable();
            $t->timestamps();
        });
        Schema::create('songs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('artist_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->string('genre');
            $t->unsignedSmallInteger('year');
            $t->unsignedSmallInteger('bpm');
            $t->unsignedTinyInteger('energy');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
        Schema::dropIfExists('artists');
    }
};
