<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamAttempt extends Model
{
    use SoftDeletes;

    protected $table = 'exam_attempt';

    protected $guarded = [];

    public function scopeSubmitted(Builder $query): Builder
    {
        return $query->where('exam_status', 'submitted');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class, 'attempt_id');
    }

    protected function studentName(): Attribute
    {
        return Attribute::get(
            fn (): string => $this->user?->name ?? 'Student #'.$this->user_id,
        );
    }

    protected function examTitle(): Attribute
    {
        return Attribute::get(
            fn (): string => $this->exam?->title ?? 'Exam #'.$this->exam_id,
        );
    }

    protected function wrong(): Attribute
    {
        return Attribute::get(
            fn (): float => (float) ($this->incorrect ?? 0),
        );
    }

    protected function skipped(): Attribute
    {
        return Attribute::get(
            fn (): float => (float) ($this->skip ?? 0),
        );
    }

    protected function casts(): array
    {
        return [
            'correct' => 'float',
            'incorrect' => 'float',
            'skip' => 'float',
            'score' => 'float',
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }
}
