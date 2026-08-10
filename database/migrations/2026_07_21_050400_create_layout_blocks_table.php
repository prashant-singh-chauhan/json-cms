<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One block on a page. `block_type` names the Blade partial that renders it
     * (blocks/_{block_type}.blade.php); `block_meta_json` holds that partial's
     * editable content. Blocks play back in ascending priority_weight order.
     */
    public function up(): void
    {
        Schema::create('layout_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_structure_id')->constrained()->cascadeOnDelete();
            $table->string('block_type');
            // Lower weight renders first. Reordering in admin rewrites these.
            $table->unsignedInteger('priority_weight')->default(0);
            $table->boolean('is_active')->default(true);
            // All block content lives here — shape depends on block_type.
            $table->json('block_meta_json')->nullable();
            $table->timestamps();

            // The engine always loads a page's blocks filtered + ordered by these.
            $table->index(['page_structure_id', 'is_active', 'priority_weight']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layout_blocks');
    }
};
