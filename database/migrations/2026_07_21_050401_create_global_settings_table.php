<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Key/value store for every site-wide setting (branding, contact, social,
     * seo). Read through the `setting($group, $key)` helper, which caches the
     * whole table. `value_type` tells the admin UI how to render the editor
     * (string / text / image); `payload` holds the value.
     */
    public function up(): void
    {
        Schema::create('global_settings', function (Blueprint $table) {
            $table->id();
            $table->string('group');
            $table->string('key');
            $table->string('value_type')->default('string');
            $table->text('payload')->nullable();
            $table->timestamps();

            // A setting is uniquely identified by its group + key pair.
            $table->unique(['group', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('global_settings');
    }
};
