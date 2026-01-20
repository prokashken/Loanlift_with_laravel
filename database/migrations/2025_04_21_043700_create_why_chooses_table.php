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
        Schema::create('why_chooses', function (Blueprint $table) {
            $table->id();
            $table->string('chose_subtitle')->nullable();
            $table->string('chose_heading')->nullable();
            $table->string('chose_image')->nullable();
            $table->string('chose_sub_h1')->nullable();
            $table->text('chose_sub_text1')->nullable();
            $table->string('chose_sub_h2')->nullable();
            $table->text('chose_sub_text2')->nullable();
            $table->string('chose_sub_h3')->nullable();
            $table->text('chose_sub_text3')->nullable();
            $table->string('chose_years_expertise')->nullable();
            $table->string('chose_loan_approved')->nullable();
            $table->string('chose_satisfied_clients')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('why_chooses');
    }
};
