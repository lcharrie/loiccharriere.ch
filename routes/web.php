<?php

use App\Http\Controllers\ResumeController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::redirect('/', '/resume', 301)->name('home');
Route::get('/resume', [ResumeController::class, 'show'])->name('resume');
Route::get('/resume/{version}', [ResumeController::class, 'pdf'])->name('resume.pdf');
