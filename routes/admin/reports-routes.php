<?php

use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;

// reports
Route::prefix('reports')->name('reports.')->controller(ReportController::class)->group(function () {
    Route::get('/', 'index')->name('index')->middleware('permission:report.view');
    Route::delete('/{report}/delete', 'delete')->name('delete')->middleware('permission:report.delete');
    Route::patch('/{report}/status', 'status')->name('status')->middleware('permission:report.status');
});
