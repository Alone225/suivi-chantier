<?php

use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/projects/{project}/report/pdf', [PdfController::class, 'downloadProjectReport'])
    ->name('project.report.pdf')
    ->middleware('auth');
