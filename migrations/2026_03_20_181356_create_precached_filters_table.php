<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('precached_filters', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->string('value');
            $table->mediumText('ids');
            $table->unique(['key', 'value']);
            $table->index(['key', 'value']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('precached_filters');
    }
};
