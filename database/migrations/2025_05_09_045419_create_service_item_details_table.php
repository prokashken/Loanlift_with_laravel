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
        Schema::create('service_item_details', function (Blueprint $table) {
            $table->id();
            $table->string('service_item_id')->nullable();
            $table->string('details_banner_img')->nullable();
            $table->string('first_img')->nullable();
            $table->string('second_img')->nullable();
            $table->string('third_img')->nullable();
            $table->text('p1')->nullable();
            $table->text('p2')->nullable();
            $table->json('detail_bullet')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_item_details');
    }
};
