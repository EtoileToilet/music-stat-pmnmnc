<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $t) {
            $t->id();
            $t->foreignId('artist_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->unsignedSmallInteger('year')->nullable();
            $t->timestamps();
        });
        Schema::table('songs', function (Blueprint $t) {
            $t->foreignId('album_id')->nullable()->constrained()->nullOnDelete();
            foreach (['popularity', 'danceability', 'valence'] as $c) $t->unsignedTinyInteger($c)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('songs', function (Blueprint $t) {
            $t->dropConstrainedForeignId('album_id');
            $t->dropColumn(['popularity', 'danceability', 'valence']);
        });
        Schema::dropIfExists('albums');
    }
};
