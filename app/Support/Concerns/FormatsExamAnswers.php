<?php

namespace App\Support\Concerns;

use App\Models\ExamAnswer;
use Illuminate\Support\Collection;

trait FormatsExamAnswers
{
    protected function formatQuestion(ExamAnswer $answer, int $number): array
    {
        $question = $answer->question;
        $options = $this->decodeAnswerList($question?->options);
        $submitted = $this->decodeAnswerList($answer->answer_submitted);
        $correct = $this->decodeAnswerList($answer->answer_correct) ?: $this->decodeAnswerList($question?->correct_answers);

        return [
            'number' => $number,
            'question' => $this->plainText($question?->title) ?: 'Question #'.$answer->question_id,
            'options' => collect($options)->map(fn ($option, $index) => [
                'number' => (string) ($index + 1),
                'text' => $this->plainText($option),
                'is_selected' => in_array((string) ($index + 1), $submitted, true),
                'is_correct' => in_array((string) ($index + 1), $correct, true),
            ])->all(),
            'selected_label' => $this->answerLabel($submitted, $options),
            'correct_label' => $this->answerLabel($correct, $options),
            'status' => match ((int) $answer->answer_status) {
                1 => 'correct',
                2 => 'wrong',
                3 => 'skipped',
                default => 'unknown',
            },
            'time_taken' => $answer->time_taken,
        ];
    }

    protected function decodeAnswerList(null|array|string $value): array
    {
        if (is_array($value)) {
            return array_values(array_map('strval', $value));
        }

        if ($value === null || trim($value) === '') {
            return [];
        }

        $decoded = json_decode($value, true);

        if (! is_array($decoded)) {
            return [];
        }

        return array_values(array_map('strval', $decoded));
    }

    protected function answerLabel(array $answers, array $options): string
    {
        if ($answers === []) {
            return 'Not answered';
        }

        return Collection::make($answers)
            ->map(function (string $answer) use ($options) {
                $index = ((int) $answer) - 1;
                $text = isset($options[$index]) ? $this->plainText($options[$index]) : null;

                return $text ? $answer.'. '.$text : $answer;
            })
            ->join(', ');
    }

    protected function plainText(mixed $value): string
    {
        return trim(strip_tags((string) $value));
    }
}
