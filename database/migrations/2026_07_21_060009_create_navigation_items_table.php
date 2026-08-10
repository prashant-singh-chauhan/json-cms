<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One link in a menu. Top-level items have parent_id = null; dropdown
     * children (e.g. the Services mega-menu) point at their parent item.
     * routing_slug is a site-relative path like 'services/custom-web-development'.
     */
    public function up(): void
    {
        Schema::create('navigation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('navigation_menu_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('navigation_items')->cascadeOnDelete();
            $table->string('title');
            $table->string('routing_slug')->nullable();
            $table->unsignedInteger('priority_weight')->default(0);
            $table->timestamps();

            $table->index(['navigation_menu_id', 'parent_id', 'priority_weight'], 'nav_items_menu_parent_weight_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_items');
    }
};
