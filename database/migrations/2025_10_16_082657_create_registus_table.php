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
        Schema::create('registus', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id');
            $table->unsignedBigInteger('doutor_id');
            $table->string('register_number');
            $table->date('register_date');
            $table->string('child_name');
            $table->date('child_birth_date');
            $table->enum('child_gender', ['Male', 'Female']);
            $table->float('child_weight', 8, 2);
            $table->string('child_place_of_birth');
            $table->text('notes')->nullable();
            $table->timestamps();
            // Foreign key constraint
            $table->foreign('parent_id')->references('id')->on('parents')->onDelete('cascade');
            $table->foreign('doutor_id')->references('id')->on('doutors')->onDelete('cascade');
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registus');
    }
};
