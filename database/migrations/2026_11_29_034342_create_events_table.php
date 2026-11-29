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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('event_type'); // Trade Show, B2B Expo, Conference, Roadshow, Industry Awards
            $table->string('sector')->nullable(); // Wedding, Food & Mithai, Medical, Machinery, etc.
            $table->date('start_date');
            $table->date('end_date');
            $table->string('venue_name');
            $table->string('city');
            $table->string('state');
            $table->string('country')->default('India');
            $table->string('contact_name');
            $table->string('contact_phone', 25);
            $table->string('contact_email');
            $table->string('website_url')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['draft', 'published'])->default('published');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
