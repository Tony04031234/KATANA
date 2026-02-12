<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One placement (slot) can have up to 3 creatives. Creative 1 = placement.campaign_id.
     * This table holds optional Creative 2 and Creative 3 (sort_order 2, 3).
     */
    public function up(): void
    {
        Schema::create('placement_creatives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained('placements')->cascadeOnDelete();
            $table->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $table->unsignedTinyInteger('sort_order'); // 2 or 3 (1 = placement.campaign_id)
            $table->timestamps();

            $table->unique(['placement_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('placement_creatives');
    }
};
