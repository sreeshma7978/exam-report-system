<?php

namespace App\Services\Contracts;

use App\Models\ExamAttempt;

interface ExamReportServiceInterface
{
    public function isReady(): bool;

    public function indexData(?int $examId = null): array;

    public function attemptResult(int $attemptId): array;

    public function findAttemptOrFail(int $attemptId): ExamAttempt;
}
