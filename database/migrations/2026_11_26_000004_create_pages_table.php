<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // home, about, services, gallery, contact
            $table->string('title');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('hero_badge')->nullable();
            $table->string('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_cta_text')->nullable();
            $table->string('hero_cta_url')->nullable();
            $table->string('hero_secondary_cta_text')->nullable();
            $table->string('hero_secondary_cta_url')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('section_1_title')->nullable();
            $table->string('section_1_subtitle')->nullable();
            $table->longText('section_1_content')->nullable();
            $table->string('section_1_image')->nullable();
            $table->string('section_2_title')->nullable();
            $table->string('section_2_subtitle')->nullable();
            $table->longText('section_2_content')->nullable();
            $table->string('section_2_image')->nullable();
            $table->json('extra_data')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
