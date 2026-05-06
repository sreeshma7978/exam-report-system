@extends('layouts.app')

@section('title', 'Student Result')

@section('content')
    <div class="page-toolbar">
        <div>
            <a href="{{ route('reports.index', ['exam_id' => $attempt['exam_id']]) }}" class="back-link">Back to exam report</a>
            <h1>{{ $attempt['student_name'] }}</h1>
            <p class="page-subtitle">{{ $attempt['exam_title'] }} · Attempt #{{ $attempt['id'] }}</p>
        </div>
    </div>

    <section class="stats-grid">
        <article class="stat-card stat-success">
            <span>Total Correct</span>
            <strong>{{ $summary['correct'] }}</strong>
        </article>
        <article class="stat-card stat-danger">
            <span>Total Wrong</span>
            <strong>{{ $summary['wrong'] }}</strong>
        </article>
        <article class="stat-card">
            <span>Total Skipped</span>
            <strong>{{ $summary['skipped'] }}</strong>
        </article>
        <article class="stat-card stat-primary">
            <span>Final Score</span>
            <strong>{{ $summary['score'] }}</strong>
        </article>
    </section>

    <section class="question-list">
        @foreach ($questions as $question)
            <article class="question-card">
                <button type="button" class="question-toggle js-question-toggle">
                    <span>
                        <small>Question {{ $question['number'] }}</small>
                        <strong>{{ $question['question'] }}</strong>
                    </span>
                    <span class="status-pill status-{{ $question['status'] }}">{{ ucfirst($question['status']) }}</span>
                </button>

                <div class="question-body">
                    <div class="options-grid">
                        @foreach ($question['options'] as $option)
                            <div @class([
                                'option-box',
                                'is-correct' => $option['is_correct'],
                                'is-wrong-selection' => $option['is_selected'] && ! $option['is_correct'],
                            ])>
                                <div class="option-text">
                                    <strong>{{ $option['number'] }}.</strong>
                                    <span>{{ $option['text'] }}</span>
                                </div>

                                <div class="option-tags">
                                    @if ($option['is_correct'])
                                        <span>Correct Answer</span>
                                    @endif
                                    @if ($option['is_selected'])
                                        <span>Selected</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="answer-summary">
                        <p><strong>Selected Answer:</strong> {{ $question['selected_label'] }}</p>
                        <p><strong>Correct Answer:</strong> {{ $question['correct_label'] }}</p>
                    </div>
                </div>
            </article>
        @endforeach
    </section>
@endsection
