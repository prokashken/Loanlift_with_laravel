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
        Schema::create('team_items', function (Blueprint $table) {
            $table->id();
            $table->string('team_img')->nullable();
            $table->string('team_name')->nullable();
            $table->string('team_designation')->nullable();
            $table->string('team_fb_link')->nullable();
            $table->string('team_insta_link')->nullable();
            $table->string('team_x_link')->nullable();
            $table->string('team_linkdin_link')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_items');
    }
};
