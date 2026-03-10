<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('dbf_id')->unique();
            $table->string('card_id', 100);
            $table->string('name', 255);
            $table->string('type', 50)->default('MINION');
            $table->string('set_name', 50)->nullable();
            $table->unsignedSmallInteger('attack')->nullable();
            $table->unsignedSmallInteger('health')->nullable();
            $table->unsignedSmallInteger('cost')->nullable();
            $table->text('text')->nullable();
            $table->string('race', 50)->nullable();
            $table->json('races')->nullable();
            $table->unsignedTinyInteger('tech_level')->nullable();
            $table->string('card_class', 50)->nullable();
            $table->string('rarity', 50)->nullable();
            $table->json('mechanics')->nullable();
            $table->json('referenced_tags')->nullable();
            $table->unsignedInteger('battlegrounds_premium_dbf_id')->nullable();
            $table->boolean('is_battlegrounds_pool_minion')->default(false);
            $table->boolean('elite')->default(false);
            $table->unsignedInteger('hero_power_dbf_id')->nullable();
            $table->string('artist', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
