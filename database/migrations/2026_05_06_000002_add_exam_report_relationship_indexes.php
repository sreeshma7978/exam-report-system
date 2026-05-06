<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('exam_attempt')) {
            Schema::table('exam_attempt', function (Blueprint $table) {
                $table->index(['exam_id', 'exam_status', 'deleted_at'], 'exam_attempt_report_idx');
                $table->index(['user_id', 'exam_id'], 'exam_attempt_user_exam_idx');
            });
        }

        if (Schema::hasTable('exam_answer')) {
            Schema::table('exam_answer', function (Blueprint $table) {
                $table->index(['attempt_id', 'question_id'], 'exam_answer_attempt_question_idx');
                $table->index(['exam_id', 'user_id'], 'exam_answer_exam_user_idx');
            });
        }

        if (Schema::hasTable('exam_questions')) {
            Schema::table('exam_questions', function (Blueprint $table) {
                $table->index(['exam_id', 'question_id'], 'exam_questions_exam_question_idx');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('exam_questions')) {
            Schema::table('exam_questions', function (Blueprint $table) {
                $table->dropIndex('exam_questions_exam_question_idx');
            });
        }

        if (Schema::hasTable('exam_answer')) {
            Schema::table('exam_answer', function (Blueprint $table) {
                $table->dropIndex('exam_answer_attempt_question_idx');
                $table->dropIndex('exam_answer_exam_user_idx');
            });
        }

        if (Schema::hasTable('exam_attempt')) {
            Schema::table('exam_attempt', function (Blueprint $table) {
                $table->dropIndex('exam_attempt_report_idx');
                $table->dropIndex('exam_attempt_user_exam_idx');
            });
        }
    }
};
