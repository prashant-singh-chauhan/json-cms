<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Many-to-many between case studies and tags.
     */
    public function up(): void
    {
        Schema::create('case_study_tag', function (Blueprint $table) {
            $table->foreignId('case_study_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['case_study_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_study_tag');
    }
};
