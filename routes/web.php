<?php

use App\Http\Controllers\Auth\GitHubController;
use App\Http\Controllers\ProjectExportController;
use App\Livewire\Dashboard;
use App\Livewire\Onboarding;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('landing');

Route::get('/auth/github', [GitHubController::class, 'redirect'])->name('auth.github');
Route::get('/auth/github/callback', [GitHubController::class, 'callback'])->name('auth.github.callback');
Route::post('/logout', [GitHubController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/app', function () {
        $project = auth()->user()->projects()->latest()->first();

        return $project === null
            ? redirect()->route('onboarding')
            : redirect()->route('projects.show', $project);
    })->name('dashboard');

    Route::livewire('/app/projects/{project}', Dashboard::class)->name('projects.show');
    Route::get('/app/projects/{project}/export', ProjectExportController::class)->name('projects.export');
    Route::livewire('/onboarding', Onboarding::class)->name('onboarding');
});
