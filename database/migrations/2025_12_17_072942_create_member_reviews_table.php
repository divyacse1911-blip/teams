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
        Schema::create('member_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_id')->constrained('meetings')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('current_focus')->nullable();
            $table->text('client_issues')->nullable();
            $table->text('team_issues')->nullable();
            $table->text('assigned_focus')->nullable();
            $table->text('learning_plan')->nullable();
            $table->date('learning_deadline')->nullable();
            $table->enum('member_status', ['meeting_expectations', 'exceeding', 'needs_improvement', 'at_risk'])->nullable();
            $table->text('tool_suggestions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_reviews');
    }
};
