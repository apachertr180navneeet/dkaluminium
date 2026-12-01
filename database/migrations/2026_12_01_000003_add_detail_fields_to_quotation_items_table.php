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
            $table->string('series')->nullable()->after('item_name');
            $table->string('location')->nullable()->after('series');
            $table->string('design_name')->nullable()->after('location');
            $table->string('width', 50)->nullable()->after('design_name');
            $table->string('height', 50)->nullable()->after('width');
            $table->string('glazing')->nullable()->after('height');
            $table->string('profile_color')->nullable()->after('glazing');
            $table->string('mesh_type')->nullable()->after('profile_color');
            $table->string('track')->nullable()->after('mesh_type');
            $table->string('track_ri')->nullable()->after('track');
            $table->string('sliding_sash')->nullable()->after('track_ri');
            $table->string('sliding_sash_ri')->nullable()->after('sliding_sash');
            $table->string('flyscreen_sash')->nullable()->after('sliding_sash_ri');
            $table->string('ai_rail')->nullable()->after('flyscreen_sash');
            $table->string('accessories_type')->nullable()->after('ai_rail');
            $table->string('handle_type')->nullable()->after('accessories_type');
            $table->string('handle_color')->nullable()->after('handle_type');
            $table->string('roller')->nullable()->after('handle_color');
            $table->string('outer')->nullable()->after('roller');
            $table->string('outer_ai')->nullable()->after('outer');
        });
    }

    public function down(): void
    {
        Schema::table('quotation_items', function (Blueprint $table) {
            $table->dropColumn([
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
            ]);
        });
    }
};
