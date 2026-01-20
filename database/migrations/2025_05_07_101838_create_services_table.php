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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('card_bg_img')->nullable();
            $table->string('card_headline')->nullable();
            $table->json('qa_pairs')->nullable();
            $table->boolean('show_first_img')->nullable()->default(1);
            $table->boolean('show_second_third_img')->nullable()->default(1);
            $table->boolean('show_download')->nullable()->default(1);
            $table->boolean('show_card')->nullable()->default(1);
            $table->boolean('show_questions')->nullable()->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
