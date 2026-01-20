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
        Schema::create('case_study_items', function (Blueprint $table) {
            $table->id();
            $table->string('case_study_bg')->nullable();
            $table->string('case_study_heading2')->nullable();
            $table->string('case_study_tag')->nullable();
            $table->string('case_study_client_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_study_items');
    }
};
