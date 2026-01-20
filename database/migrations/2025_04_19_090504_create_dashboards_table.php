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
        Schema::create('dashboards', function (Blueprint $table) {
            $table->id();
            $table->boolean('banner_sec')->default(1);
            $table->boolean('service_sec')->default(1);
            $table->boolean('feature_sec')->default(1);
            $table->boolean('why_choose')->default(1);
            $table->boolean('partner_sec')->default(1);
            $table->boolean('process_sec')->default(1);
            $table->boolean('case_study_sec')->default(1);
            $table->boolean('team_sec')->default(1);
            $table->boolean('testimonial_sec')->default(1);
            $table->boolean('blog_section')->default(1);
            $table->boolean('cta_section')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dashboards');
    }
};
