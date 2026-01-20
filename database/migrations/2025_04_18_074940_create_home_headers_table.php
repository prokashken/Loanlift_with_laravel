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
        Schema::create('home_headers', function (Blueprint $table) {
            $table->id();
            $table->string('header_logo')->nullable();
            $table->string('top_header_address')->nullable();
            $table->string('top_header_email')->nullable();
            $table->string('top_header_phone')->nullable();
            $table->string('top_header_fb')->nullable();
            $table->string('top_header_x')->nullable();
            $table->string('top_header_instagram')->nullable();
            $table->string('top_header_linkdin')->nullable();
            $table->string('top_header_help')->nullable();
            $table->string('top_header_about')->nullable();
            $table->string('top_header_content')->nullable();
            $table->boolean('fb')->default(1)->nullable();
            $table->boolean('x')->default(1)->nullable();
            $table->boolean('instagram')->default(1)->nullable();
            $table->boolean('linkdin')->default(1)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_headers');
    }
};
