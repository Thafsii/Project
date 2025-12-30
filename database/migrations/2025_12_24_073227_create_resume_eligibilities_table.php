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
    Schema::create('resume_eligibilities', function (Blueprint $table) {
        $table->id();

        $table->foreignId('resume_id')->constrained()->onDelete('cascade');

        $table->integer('total_points');
        $table->integer('pass_mark');
        $table->boolean('eligible');

        $table->json('matched_skills')->nullable();
        $table->json('matched_degrees')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resume_eligibilities');
    }
};
