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
       Schema::create('watchlists', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->unsignedBigInteger('show_id');
    $table->string('title');
    $table->string('image')->nullable();
    $table->text('summary')->nullable();
    $table->string('status')->default('pending');
    $table->unsignedTinyInteger('rating')->nullable();
    $table->timestamps();
    $table->unique(['user_id', 'show_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watchlists');
    }
};
