<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->nullable();
            $table->string('badge')->nullable();
            $table->string('icon')->default('layers');
            $table->text('short_description');
            $table->string('card_image')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('overview_title')->nullable();
            $table->longText('overview_content')->nullable();
            $table->json('highlights')->nullable();
            $table->json('features')->nullable();
            $table->json('process_steps')->nullable();
            $table->json('faqs')->nullable();
            $table->json('gallery_images')->nullable();
            $table->string('template_style')->default('modern'); // modern, split, immersive
            $table->string('cta_title')->nullable();
            $table->text('cta_subtitle')->nullable();
            $table->string('cta_button_text')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->boolean('is_featured')->default(true);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
