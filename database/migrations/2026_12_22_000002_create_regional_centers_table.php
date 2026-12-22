<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regional_centers', function (Blueprint $table) {
            $table->id();
            $table->string('director_name')->nullable();
            $table->string('name');
            $table->string('address')->nullable();
            $table->string('rc_no')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regional_centers');
    }
};
