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
        Schema::create('pets', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('species'); // e.g., Dog, Cat
        $table->string('breed')->nullable();
        $table->integer('age');
        $table->string('gender');
        
        // Health & Adoption Records
        $table->text('health_issues')->nullable();
        $table->text('vaccines')->nullable();
        $table->date('last_immunization_date')->nullable();
        
        // Media & Status
        $table->string('image')->nullable(); // Stores the file path
        $table->string('status')->default('available'); // available, pending, adopted, archived
        
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
