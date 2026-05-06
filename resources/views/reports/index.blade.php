@extends('layouts.app')

@section('title', 'Exam Reports')

@section('content')
    <div class="page-toolbar">
        <div>
            <p class="eyebrow">Reports</p>
            <h1>Exam-wise Performance</h1>
        </div>

        @if ($ready)
            <form method="GET" action="{{ route('reports.index') }}" class="exam-filter js-exam-filter">
                <label for="exam_id">Select Exam</label>
                <select id="exam_id" name="exam_id">
                    @foreach ($exams as $exam)
                        <option value="{{ $exam->id }}" @selected((int) $selectedExamId === (int) $exam->id)>
                            {{ $exam->title }} ({{ $exam->attempts_count }} attempts)
                        </option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    <div id="exam-report-content">
        @unless ($ready)
            <section class="notice notice-warning">
                <h2>Database import pending</h2>
                <p>
                    Import the SQL dump using
                    <code>php artisan db:import-sql /home/user/Downloads/test.sql --database=exam_track_db --migrate --sync-lookups</code>.
                    The report UI will load once <code>exam_attempt</code>, <code>exam_answer</code>, <code>question_bank</code>, <code>users</code>, and <code>exams</code> exist.
                </p>
            </section>
        @else
            <section class="stats-grid">
                <article class="stat-card">
                    <span>Submitted Attempts</span>
                    <strong>{{ $summary['attempts'] }}</strong>
                </article>
                <article class="stat-card">
                    <span>Average Score</span>
                    <strong>{{ $summary['average_score'] }}</strong>
                </article>
                <article class="stat-card">
                    <span>Highest Score</span>
                    <strong>{{ $summary['highest_score'] }}</strong>
                </article>
                <article class="stat-card">
                    <span>Lowest Score</span>
                    <strong>{{ $summary['lowest_score'] }}</strong>
                </article>
            </section>

            <div class="report-grid">
                <section class="panel">
                    <div class="panel-header report-header">
                        <div>
                            <h2>Students Attended {{ optional($selectedExam)->title }}</h2>
                            <p>{{ $students->total() }} submitted result{{ $students->total() === 1 ? '' : 's' }}</p>
                        </div>
                        <div class="table-search">
                            <label for="student-search">Search</label>
                            <input id="student-search" class="js-table-search" type="search" placeholder="Student name or score" data-target="#students-table">
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table id="students-table" class="data-table">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Correct</th>
                                    <th>Wrong</th>
                                    <th>Skipped</th>
                                    <th>Score</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($students as $student)
                                    <tr>
                                        <td>
                                            <strong>{{ $student['student_name'] }}</strong>
                                            <span class="muted">Attempt #{{ $student['attempt_id'] }}</span>
                                        </td>
                                        <td class="text-success">{{ (int) $student['correct'] }}</td>
                                        <td class="text-danger">{{ (int) $student['wrong'] }}</td>
                                        <td class="text-muted">{{ (int) $student['skipped'] }}</td>
                                        <td><strong>{{ $student['score'] }}</strong></td>
                                        <td>
                                            <a href="{{ route('reports.show', $student['attempt_id']) }}" class="btn btn-primary">View Result</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="empty-state">No submitted attempts found for this exam.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($students->hasPages())
                        <div class="pagination-wrap">
                            {{ $students->links('pagination::bootstrap-4') }}
                        </div>
                    @endif
                </section>

                <aside class="panel leaderboard-panel">
                    <div class="panel-header">
                        <h2>Leaderboard</h2>
                        <p>Top 10 by score</p>
                    </div>

                    <div class="leaderboard-list">
                        @forelse ($leaderboard as $rank => $student)
                            <a href="{{ route('reports.show', $student['attempt_id']) }}" class="leaderboard-item">
                                <span class="rank">{{ $rank + 1 }}</span>
                                <span class="leaderboard-student">
                                    <strong>{{ $student['student_name'] }}</strong>
                                    <small>{{ (int) $student['correct'] }} correct</small>
                                </span>
                                <span class="leaderboard-score">{{ $student['score'] }}</span>
                            </a>
                        @empty
                            <p class="empty-state">No leaderboard data yet.</p>
                        @endforelse
                    </div>
                </aside>
            </div>
        @endunless
    </div>
@endsection
