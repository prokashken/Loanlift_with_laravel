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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('bg')->nullable();
            $table->string('heding')->nullable();
            $table->string('right_banner_heading')->nullable();
            $table->string('right_banner_img')->nullable();
            $table->text('right_banner_p1')->nullable();
            $table->text('right_banner_p2')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
