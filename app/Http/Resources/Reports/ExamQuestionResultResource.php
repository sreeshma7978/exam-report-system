<?php

namespace App\Http\Resources\Reports;

use App\Support\Concerns\FormatsExamAnswers;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExamQuestionResultResource extends JsonResource
{
    use FormatsExamAnswers;

    public function __construct($resource, private readonly int $number)
    {
        parent::__construct($resource);
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return $this->formatQuestion($this->resource, $this->number);
    }
}
