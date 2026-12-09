<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = array_filter(
            ['rounded_width', 'rounded_height'],
            fn ($col) => Schema::hasColumn('quotation_items', $col)
        );

        if (!empty($columns)) {
            Schema::table('quotation_items', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }

    public function down(): void
    {
        Schema::table('quotation_items', function (Blueprint $table) {
            $table->decimal('rounded_width', 10, 2)->nullable()->after('height');
            $table->decimal('rounded_height', 10, 2)->nullable()->after('rounded_width');
        });
    }
};
