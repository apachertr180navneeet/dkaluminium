<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('company_settings', 'gst_percentage')) {
                $table->decimal('gst_percentage', 5, 2)->nullable()->default(18.00)->after('gst_number');
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('company_settings', 'gst_percentage')) {
            Schema::table('company_settings', function (Blueprint $table) {
                $table->dropColumn('gst_percentage');
            });
        }
    }
};
