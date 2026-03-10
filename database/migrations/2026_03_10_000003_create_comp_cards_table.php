<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comp_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comp_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('card_dbf_id');
            $table->enum('role', ['core', 'addon']);
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->unique(['comp_id', 'card_dbf_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comp_cards');
    }
};
