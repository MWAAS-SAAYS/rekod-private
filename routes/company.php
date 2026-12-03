<?php
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\Company\BoostController;
use App\Http\Controllers\Company\TalentPoolController;
use App\Http\Controllers\OpportunityApplicationController;
use Illuminate\Support\Facades\Route;

Route::name('company.')->group(function () {
    Route::get('/portal', [CompanyController::class, 'portal'])->name('portal');
    Route::get('/opportunities', [CompanyController::class, 'opportunities'])->name('opportunities');
    Route::get('/opportunities/create', [CompanyController::class, 'createOpportunity'])->name('opportunities.create');
    Route::post('/opportunities', [CompanyController::class, 'storeOpportunity'])->name('opportunities.store');
    Route::delete('/opportunities/{id}', [CompanyController::class, 'destroy'])->name('opportunities.destroy');
    Route::post('/opportunities/{opportunity}/boost', [BoostController::class, 'store'])->name('opportunities.boost');
    Route::get('/talent', [TalentPoolController::class, 'index'])->name('talent.index');
    Route::get('/opportunities/{opportunity}/applications', [OpportunityApplicationController::class, 'index'])->name('opportunities.applications.index');
    Route::patch('/opportunities/{opportunity}/applications/{application}', [OpportunityApplicationController::class, 'update'])->name('opportunities.applications.update');
    Route::post('/opportunities/{opportunity}/applications/bulk', [OpportunityApplicationController::class, 'bulkUpdate'])->name('opportunities.applications.bulk');
});
