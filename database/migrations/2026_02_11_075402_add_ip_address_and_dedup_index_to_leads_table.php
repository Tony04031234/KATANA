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
        Schema::table('leads', function (Blueprint $table) {
            $table->string('ip_address', 45)->nullable()->after('order_value');

            // Composite index for duplicate lead detection
            $table->index(['merchant_id', 'campaign_id', 'ip_address', 'created_at'], 'leads_dedup_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex('leads_dedup_index');
            $table->dropColumn('ip_address');
        });
    }
};
