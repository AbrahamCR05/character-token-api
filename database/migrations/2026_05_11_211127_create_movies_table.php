<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('classification', [
                'action', 'drama', 'comedy', 'horror', 'suspense',
                'sci-fi', 'fantasy', 'animation', 'documentary', 'romance', 'thriller'
            ]);
            $table->date('release_date');
            $table->text('review')->nullable();
            $table->unsignedSmallInteger('season')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('movies');
    }
};