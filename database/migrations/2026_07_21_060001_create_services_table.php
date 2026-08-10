<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The services catalogue (developer-guide.md §4). Parent services own child
     * sub-services via the self-referencing parent_id, which drives the mega-menu
     * and per-service SEO landing pages.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            // Sub-services point at their parent; deleting a parent frees them.
            $table->foreignId('parent_id')->nullable()->constrained('services')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category')->nullable();
            $table->text('short_pitch')->nullable();
            $table->longText('body')->nullable();
            $table->unsignedInteger('priority_weight')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
