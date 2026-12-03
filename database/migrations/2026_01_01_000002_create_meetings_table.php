<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('meeting_date')->index();
            $table->time('start_time');
            $table->string('location');
            $table->string('meeting_type', 30)->default('regular')->index();
            $table->string('status', 30)->default('upcoming')->index();
            $table->string('visibility', 30)->default('published')->index();
            $table->text('minutes_summary')->nullable();
            $table->text('minutes_points')->nullable();
            $table->text('minutes_conclusions')->nullable();
            $table->string('documentation_path')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
