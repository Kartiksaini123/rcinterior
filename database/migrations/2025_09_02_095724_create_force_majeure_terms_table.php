<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('force_majeure_terms', function (Blueprint $table) {
        $table->id();
        $table->string('title')->nullable();
        $table->string('heading1')->nullable();
        $table->string('subheading1')->nullable();
        $table->string('heading2')->nullable();
        $table->string('subheading2')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('force_majeure_terms');
    }
};
