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
        if (!Schema::hasTable('kotonohas')) {
            Schema::create('kotonohas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('interviewer_id')->nullable()->constrained('speakers')->nullOnDelete();
                $table->foreignId('interviewee_id')->nullable()->constrained('speakers')->nullOnDelete();
                $table->string('audio_path')->nullable();
                $table->json('transcription_json')->nullable();
                $table->string('award_name')->nullable();
                $table->text('award_comment')->nullable();
                $table->boolean('is_active')->default(false);
                $table->timestamps();
            });
        } else {
            Schema::table('kotonohas', function (Blueprint $table) {
                if (!Schema::hasColumn('kotonohas', 'interviewer_id')) {
                    $table->foreignId('interviewer_id')->nullable()->constrained('speakers')->nullOnDelete();
                }
                if (!Schema::hasColumn('kotonohas', 'interviewee_id')) {
                    $table->foreignId('interviewee_id')->nullable()->constrained('speakers')->nullOnDelete();
                }
                if (!Schema::hasColumn('kotonohas', 'audio_path')) {
                    $table->string('audio_path')->nullable();
                }
                if (!Schema::hasColumn('kotonohas', 'transcription_json')) {
                    $table->json('transcription_json')->nullable();
                }
                if (!Schema::hasColumn('kotonohas', 'award_name')) {
                    $table->string('award_name')->nullable();
                }
                if (!Schema::hasColumn('kotonohas', 'award_comment')) {
                    $table->text('award_comment')->nullable();
                }
                if (!Schema::hasColumn('kotonohas', 'is_active')) {
                    $table->boolean('is_active')->default(false);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kotonohas');
    }
};
