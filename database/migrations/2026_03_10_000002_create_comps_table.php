<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comps', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('external_id')->unique()->nullable();
            $table->string('name', 255);
            $table->string('slug', 255)->unique();
            $table->unsignedTinyInteger('tier');
            $table->unsignedSmallInteger('tier_rank')->default(0);
            $table->unsignedTinyInteger('previous_tier')->nullable();
            $table->unsignedTinyInteger('difficulty');
            $table->text('summary')->nullable();
            $table->text('how_to_play')->nullable();
            $table->text('when_to_commit')->nullable();
            $table->unsignedInteger('representative_card_id')->nullable();
            $table->boolean('hidden')->default(false);
            $table->timestamp('last_updated')->nullable();
            $table->timestamp('tier_last_updated')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comps');
    }
};
