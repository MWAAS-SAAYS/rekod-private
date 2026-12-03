<?php
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\OpportunityApplicationController;
use App\Http\Controllers\DailyReportController;
use Illuminate\Support\Facades\Route;

Route::get('/portal', fn() => view('student.portal'))->name('student.portal');

// Vetted feed - ranked near-you via FilterOpportunityRequest
Route::get('/opportunities', [OpportunityController::class, 'index'])->name('student.opportunities.index');

// Application tracker
Route::get('/applications', [OpportunityApplicationController::class, 'indexStudent'])->name('student.applications.index');

// Logbook
Route::get('/logbook/{attachment_student_id}', [DailyReportController::class, 'index'])->name('logbook');

// Shelved Tier2 - LetterRequest/HOD/insurance/Project IP
// Route::get('/letter-requests', ...);
// Route::post('/letter-requests/{id}/submit-hod', ...);
