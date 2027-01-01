<?php

use App\Http\Controllers\Admin\CommentsController;
use Illuminate\Support\Facades\Route;

Route::prefix('comments')->name('comments.')->controller(CommentsController::class)->group(function () {
    Route::get('/', 'index')->name('index')->middleware('permission:comment.view');
    Route::delete('/{comment}', 'destroy')->name('destroy')->middleware('permission:comment.delete');
});
