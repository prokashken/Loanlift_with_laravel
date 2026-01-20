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
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();
            $table->string('about_bg_img')->nullable();
            $table->string('ceo_name')->nullable();
            $table->string('heading')->nullable();
            $table->text('about_description')->nullable();
            $table->string('img1')->nullable();
            $table->string('img2')->nullable();
            $table->string('ceo_img')->nullable();
            $table->string('signature_img')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};
