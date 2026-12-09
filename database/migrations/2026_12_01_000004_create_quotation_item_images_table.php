<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('quotation_item_images')) {
            Schema::create('quotation_item_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('quotation_item_id')->constrained('quotation_items')->cascadeOnDelete();
                $table->string('image_path');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('quotation_item_images');
    }
};
