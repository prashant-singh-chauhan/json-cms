<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A page in the CMS. The block engine renders a page by looking it up on
     * its `page_identifier` (e.g. 'home', 'contact') and then playing back its
     * ordered, active layout_blocks.
     */
    public function up(): void
    {
        Schema::create('page_structures', function (Blueprint $table) {
            $table->id();
            // Stable key the router resolves against — never changes once seeded.
            $table->string('page_identifier')->unique();
            $table->string('title');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            // Inactive pages 404 on the frontend but stay editable in admin.
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_structures');
    }
};
