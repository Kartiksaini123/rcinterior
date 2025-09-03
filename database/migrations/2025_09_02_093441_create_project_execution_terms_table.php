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
    Schema::create('project_execution_terms', function (Blueprint $table) {
        $table->id();
        $table->string('title')->nullable();
        $table->string('heading1')->nullable();
        $table->string('subheading1')->nullable();
        $table->string('heading2')->nullable();
        $table->string('subheading2')->nullable();
        $table->string('heading3')->nullable();
        $table->string('subheading3')->nullable();
        $table->string('heading4')->nullable();
        $table->string('subheading4')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_execution_terms');
    }
};
