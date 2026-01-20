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
        Schema::create('blog_items', function (Blueprint $table) {
            $table->id();
            $table->string('blog_tag1')->nullable();
            $table->string('blog_tag2')->nullable();
            $table->string('blog_tag3')->nullable();
            $table->string('blog_heading2')->nullable();
            $table->string('blog_client_img')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_items');
    }
};
