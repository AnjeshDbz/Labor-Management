<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration 
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('theme_settings', function (Blueprint $table) {
            $table->id();
            $table->string('primary_color')->default('#007bff');
            $table->string('sidebar_color')->default('dark');
            $table->string('font_size')->default('medium');
            $table->string('font_family')->default('Source Sans Pro');
            $table->string('layout_mode')->default('light');
            $table->timestamps();
        });

        // Insert default settings
        DB::table('theme_settings')->insert([
            'primary_color' => '#343a40',
            'sidebar_color' => 'dark',
            'font_size' => 'medium',
            'font_family' => 'Source Sans Pro',
            'layout_mode' => 'light',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theme_settings');
    }
};
