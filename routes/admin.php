<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\CompanyVettingController;
use Illuminate\Support\Facades\Route;

Route::get('portal', fn() => view('admin.portal'))->name('admin.portal');
Route::get('/locations', [LocationController::class, 'index'])->name('admin.locations.index');
Route::get('students', [App\Http\Controllers\StudentController::class, 'index'])->name('admin.student.index');
Route::get('/companies/pending', [AdminController::class, 'pendingCompanies'])->name('admin.companies.pending');
Route::patch('/companies/{company}/vet', [AdminController::class, 'vetCompany'])->name('admin.companies.vet');
Route::get('/companies/{company}', [CompanyVettingController::class, 'show'])->name('admin.companies.show');
Route::patch('/companies/docs/{doc}/verify', [CompanyVettingController::class, 'verifyDoc'])->name('admin.companies.verifyDoc');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/export-pdf', [DashboardController::class, 'exportPDF'])->name('dashboard.exportPDF');
