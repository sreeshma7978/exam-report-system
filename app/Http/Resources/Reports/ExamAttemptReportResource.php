<?php

namespace App\Http\Resources\Reports;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExamAttemptReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'attempt_id' => $this->id,
            'user_id' => $this->user_id,
            'exam_id' => $this->exam_id,
            'time_taken' => $this->time_taken,
            'updated_at' => $this->updated_at,
            'student_name' => $this->student_name,
            'correct' => $this->correct ?? 0,
            'wrong' => $this->wrong,
            'skipped' => $this->skipped,
            'score' => $this->score ?? 0,
        ];
    }
}
