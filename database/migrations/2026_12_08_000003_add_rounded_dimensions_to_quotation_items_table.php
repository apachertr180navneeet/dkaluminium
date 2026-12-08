<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotation_items', function (Blueprint $table) {
            if (!Schema::hasColumn('quotation_items', 'rounded_width')) {
                $table->decimal('rounded_width', 10, 2)->nullable()->after('height');
            }
            if (!Schema::hasColumn('quotation_items', 'rounded_height')) {
                $table->decimal('rounded_height', 10, 2)->nullable()->after('rounded_width');
            }
        });
    }

    public function down(): void
    {
        Schema::table('quotation_items', function (Blueprint $table) {
            $table->dropColumn(['rounded_width', 'rounded_height']);
        });
    }
};
