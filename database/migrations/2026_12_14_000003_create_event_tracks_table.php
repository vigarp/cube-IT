<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_tracks', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('short_name', 80);
            $table->string('slug', 80)->unique();
            $table->string('slogan', 255)->nullable();
            $table->string('accent_color', 20)->default('#4285F4');
            $table->boolean('show_as_pillar')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_tracks');
    }
};
