<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotation_items', function (Blueprint $table) {
            $table->string('item_name')->nullable()->change();

            $stringCols = [
                'series',
                'location',
                'design_name',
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

            foreach ($stringCols as $col) {
                if (!Schema::hasColumn('quotation_items', $col)) {
                    $table->string($col)->nullable();
                }
            }
        });
    }

    public function down(): void
    {
        $cols = [
            'series', 'location', 'design_name', 'glazing', 'profile_color',
            'mesh_type', 'track', 'track_ri', 'sliding_sash', 'sliding_sash_ri',
            'flyscreen_sash', 'ai_rail', 'accessories_type', 'handle_type',
            'handle_color', 'roller', 'outer', 'outer_ai',
        ];
        $existing = array_filter($cols, fn ($c) => Schema::hasColumn('quotation_items', $c));
        if (!empty($existing)) {
            Schema::table('quotation_items', function (Blueprint $table) use ($existing) {
                $table->dropColumn($existing);
            });
        }
    }
};
