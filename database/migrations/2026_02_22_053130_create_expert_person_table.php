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
        Schema::create('expert_person', function (Blueprint $table) {
    $table->id();
    $table->string('fname', 100);
    $table->string('lname', 100);
    $table->string('description', 500)->nullable();

    $table->foreignId('community_id')
          ->constrained('community')
          ->cascadeOnDelete();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expert_person');
    }
};
