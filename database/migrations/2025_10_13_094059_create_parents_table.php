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
        Schema::create('parents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('aldeia_id');
            $table->string('mother_name');
            $table->date('mother_bird_date');
            $table->string('mother_place_of_birth');
            $table->string('photo1')->nullable();
            $table->string('father_name');
            $table->date('father_bird_date');
            $table->string('father_place_of_birth');
            $table->string('photo2')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('aldeia_id')->references('id')->on('aldeias')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parents');
    }
};
