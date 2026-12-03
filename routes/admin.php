<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('portal', fn() => view('admin.portal'))->name('admin.portal');
Route::get('/locations', [LocationController::class, 'index'])->name('admin.locations.index');
Route::get('students', [App\Http\Controllers\StudentController::class, 'index'])->name('admin.student.index');

// Vetting Company pending->approved/rejected - k-anonymized metrics
Route::get('/companies/pending', [AdminController::class, 'pendingCompanies'])->name('admin.companies.pending');
Route::patch('/companies/{company}/vet', [AdminController::class, 'vetCompany'])->name('admin.companies.vet');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/export-pdf', [DashboardController::class, 'exportPDF'])->name('dashboard.exportPDF');

// Shelved Tier2 - HOD/CoD LetterRequest, lecturer assignment, budget IP
// Route::post('/letter-requests/{letterRequest}/hod-review', ...);
// Route::post('/letter-requests/{letterRequest}/cod-sign', ...);
// Route::get('/lecturers-assignment', ...);
