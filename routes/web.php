<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\ContactController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/resume', [ResumeController::class, 'index'])->name('resume.index');
Route::get('/projects', [ProjectsController::class, 'index'])->name('projects.index');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');



Route::get('/contact', [ContactController::class, 'index'])->name('contact.form');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/contact/confirmation', [ContactController::class, 'confirmation'])->name('contact.confirmation');


