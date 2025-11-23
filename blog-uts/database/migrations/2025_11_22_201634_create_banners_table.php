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
    Schema::create('banners', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->enum('type', ['top', 'sidebar', 'footer', 'popup'])->default('top');
        $table->enum('position', ['left', 'right', 'top', 'bottom', 'center'])->nullable();
        $table->string('image');
        $table->string('link')->nullable();
        $table->boolean('is_clickable')->default(true);
        $table->boolean('is_active')->default(true);
        $table->time('start_time')->nullable();
        $table->time('end_time')->nullable();
        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();
        $table->integer('order')->default(0);
        $table->integer('display_duration')->default(5); // untuk popup (detik)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
