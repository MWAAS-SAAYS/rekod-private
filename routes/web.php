<?php
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\OpportunityApplicationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check() && auth()->user()->role) {
        return redirect()->route(auth()->user()->role . '.portal');
    }
    return view('welcome');
})->name('welcome');

Route::get('/get-towns/{countyId}', [RegisteredUserController::class, 'getTowns'])->name('get.towns');

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::view('/company/verification-pending', 'company.verification-pending')->name('company.verification-pending');

    // Student vetted feed + ranked near-you
    Route::get('/opportunities', [OpportunityController::class, 'index'])->name('opportunities.index');
    Route::post('/opportunities/{opportunity}/applications', [OpportunityApplicationController::class, 'store'])->name('opportunities.applications.store');

    Route::view('/privacy-notice', 'privacy-notice')->name('privacy.notice');
});

// Portals
Route::middleware(['portal:student'])->prefix('students')->group(base_path('routes/student.php'));
Route::middleware(['portal:admin'])->prefix('admin')->group(base_path('routes/admin.php'));
Route::middleware(['auth','portal:industry','verified.company'])->prefix('company')->name('company.')->group(base_path('routes/company.php'));

// Shelved for Tier2 - keep files but disable routes
// Route::middleware(['auth','portal:lecturer'])->prefix('lecturer')->name('lecturer.')->group(base_path('routes/lecturer.php'));
// Route::middleware(['auth','portal:industrial_supervisor'])->prefix('industrial-supervisor')->name('industrial_supervisor.')->group(base_path('routes/industrial_supervisor.php'));
