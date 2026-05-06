<?php

namespace App\Services;

use App\Http\Resources\Reports\ExamAttemptReportResource;
use App\Http\Resources\Reports\ExamAttemptResultResource;
use App\Http\Resources\Reports\ExamQuestionResultResource;
use App\Models\ExamAttempt;
use App\Services\Contracts\ExamReportServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ExamReportService implements ExamReportServiceInterface
{
    public function isReady(): bool
    {
        try {
            return collect(['exam_attempt', 'exam_answer', 'exam_questions', 'question_bank', 'users', 'exams'])
                ->every(fn (string $table) => Schema::hasTable($table));
        } catch (Throwable) {
            return false;
        }
    }

    public function indexData(?int $examId = null): array
    {
        if (! $this->isReady()) {
            return [
                'ready' => false,
                'exams' => collect(),
                'selectedExam' => null,
                'students' => collect(),
                'leaderboard' => collect(),
                'summary' => $this->emptySummary(),
            ];
        }

        $exams = $this->examOptions();
        $requestedExamId = $examId ?: optional($exams->first())->id;
        $selectedExamId = (int) ($exams->firstWhere('id', $requestedExamId)?->id ?? optional($exams->first())->id);
        $selectedExam = $exams->firstWhere('id', $selectedExamId);
        $students = $selectedExamId ? $this->attemptReport($selectedExamId) : collect();
        $allStudents = $selectedExamId ? $this->allAttemptReports($selectedExamId) : collect();

        return [
            'ready' => true,
            'exams' => $exams,
            'selectedExamId' => $selectedExamId,
            'selectedExam' => $selectedExam,
            'students' => $students,
            'leaderboard' => $allStudents->sortByDesc('score')->take(10)->values(),
            'summary' => $this->examSummary($allStudents),
        ];
    }

    public function attemptResult(int $attemptId): array
    {
        $attempt = $this->findAttemptOrFail($attemptId);

        return [
            'attempt' => ExamAttemptResultResource::make($attempt)->resolve(),
            'questions' => $attempt->answers
                ->values()
                ->map(fn ($answer, int $index) => (new ExamQuestionResultResource($answer, $index + 1))->resolve()),
            'summary' => [
                'correct' => (int) ($attempt->correct ?? 0),
                'wrong' => (int) $attempt->wrong,
                'skipped' => (int) $attempt->skipped,
                'score' => $attempt->score ?? 0,
            ],
        ];
    }

    public function findAttemptOrFail(int $attemptId): ExamAttempt
    {
        return ExamAttempt::query()
            ->with([
                'user:id,name',
                'exam:id,title',
                'answers' => fn ($query) => $query->orderBy('id'),
                'answers.question:id,title,options,correct_answers',
            ])
            ->findOrFail($attemptId);
    }

    private function examOptions(): Collection
    {
        return ExamAttempt::query()
            ->leftJoin('exams', 'exams.id', '=', 'exam_attempt.exam_id')
            ->select([
                'exam_attempt.exam_id as id',
                DB::raw("COALESCE(NULLIF(TRIM(exams.title), ''), CONCAT('Exam #', exam_attempt.exam_id)) as title"),
                DB::raw('COUNT(*) as attempts_count'),
                DB::raw('MAX(exam_attempt.updated_at) as latest_activity'),
            ])
            ->whereNotNull('exam_attempt.exam_id')
            ->submitted()
            ->groupBy('exam_attempt.exam_id', 'exams.title')
            ->orderBy('title')
            ->get();
    }

    private function attemptReport(int $examId): LengthAwarePaginator
    {
        return $this->attemptReportQuery($examId)
            ->paginate(20)
            ->withQueryString()
            ->through(fn (ExamAttempt $attempt) => ExamAttemptReportResource::make($attempt)->resolve());
    }

    private function allAttemptReports(int $examId): Collection
    {
        return $this->attemptReportQuery($examId)
            ->get()
            ->map(fn (ExamAttempt $attempt) => ExamAttemptReportResource::make($attempt)->resolve());
    }

    private function attemptReportQuery(int $examId)
    {
        return ExamAttempt::query()
            ->with(['user:id,name'])
            ->where('exam_id', $examId)
            ->submitted()
            ->orderByDesc('score')
            ->orderBy('time_taken');
    }

    private function examSummary(Collection $attempts): array
    {
        if ($attempts->isEmpty()) {
            return $this->emptySummary();
        }

        return [
            'attempts' => $attempts->count(),
            'average_score' => round((float) $attempts->avg('score'), 2),
            'highest_score' => $attempts->max('score'),
            'lowest_score' => $attempts->min('score'),
        ];
    }

    private function emptySummary(): array
    {
        return [
            'attempts' => 0,
            'average_score' => 0,
            'highest_score' => 0,
            'lowest_score' => 0,
        ];
    }
}
