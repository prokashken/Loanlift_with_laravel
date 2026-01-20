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
        Schema::create('processes', function (Blueprint $table) {
            $table->id();
            $table->string('process_subtitle')->nullable();
            $table->string('process_heading')->nullable();
            $table->text('process_text')->nullable();
            $table->string('process_video_link')->nullable();
            $table->string('process_thumbnail')->nullable();
            $table->string('process_image')->nullable();
            $table->string('process_sub_h1')->nullable();
            $table->text('process_sub_text1')->nullable();
            $table->string('process_sub_h2')->nullable();
            $table->text('process_sub_text2')->nullable();
            $table->string('process_sub_h3')->nullable();
            $table->text('process_sub_text3')->nullable();
            $table->string('process_sub_h4')->nullable();
            $table->text('process_sub_text4')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('processes');
    }
};
