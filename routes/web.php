<?php

use App\Http\Controllers\ExamReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/reports');

Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ExamReportController::class, 'index'])->name('index');
    Route::get('/attempts/{attempt}', [ExamReportController::class, 'show'])->name('show');
});
