<?php

namespace App\Http\Controllers;

use App\Services\Contracts\ExamReportServiceInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamReportController extends Controller
{
    public function __construct(
        private readonly ExamReportServiceInterface $examReportService,
    ) {}

    public function index(Request $request): View
    {
        return view('reports.index', $this->examReportService->indexData(
            $request->integer('exam_id') ?: null,
        ));
    }

    public function show(int $attempt): View
    {
        abort_unless($this->examReportService->isReady(), 404);

        return view('reports.show', $this->examReportService->attemptResult($attempt));
    }
}
