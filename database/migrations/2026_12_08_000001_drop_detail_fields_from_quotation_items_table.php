<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'series',
            'location',
            'design_name',
            'width',
            'height',
            'glazing',
            'profile_color',
            'mesh_type',
            'track',
            'track_ri',
            'sliding_sash',
            'sliding_sash_ri',
            'flyscreen_sash',
            'ai_rail',
            'accessories_type',
            'handle_type',
            'handle_color',
            'roller',
            'outer',
            'outer_ai',
        ];

        $existing = array_filter($columns, fn ($col) => Schema::hasColumn('quotation_items', $col));

        if (!empty($existing)) {
            Schema::table('quotation_items', function (Blueprint $table) use ($existing) {
                $table->dropColumn($existing);
            });
        }
    }

    public function down(): void
    {
        Schema::table('quotation_items', function (Blueprint $table) {
            $table->string('series')->nullable();
            $table->string('location')->nullable();
            $table->string('design_name')->nullable();
            $table->string('width', 50)->nullable();
            $table->string('height', 50)->nullable();
            $table->string('glazing')->nullable();
            $table->string('profile_color')->nullable();
            $table->string('mesh_type')->nullable();
            $table->string('track')->nullable();
            $table->string('track_ri')->nullable();
            $table->string('sliding_sash')->nullable();
            $table->string('sliding_sash_ri')->nullable();
            $table->string('flyscreen_sash')->nullable();
            $table->string('ai_rail')->nullable();
            $table->string('accessories_type')->nullable();
            $table->string('handle_type')->nullable();
            $table->string('handle_color')->nullable();
            $table->string('roller')->nullable();
            $table->string('outer')->nullable();
            $table->string('outer_ai')->nullable();
        });
    }
};
