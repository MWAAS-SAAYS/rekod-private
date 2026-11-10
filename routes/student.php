
<?php
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LetterRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\AttachmentDetailsController;


Route::get('/portal', function () {
    return view('student.portal');
})->name('student.portal');
Route::middleware(['ensure.attachment.selected'])->group(function () {
    Route::name('student.')->group(function () {
        Route::get('/attachment-form', [AttachmentDetailsController::class, 'edit'])
            ->name('attachment-form');

        Route::post('/attachment-form', [AttachmentDetailsController::class, 'update'])
            ->name('attachment-form.store');
        Route::post('/register/student', [RegisteredUserController::class, 'student'])
            ->name('register.student');
        Route::get('/student/reports', [StudentController::class, 'reports'])->name('reports');
        Route::get('/student/results', [StudentController::class, 'results'])->name('results');
        Route::get('/student/companies', [StudentController::class, 'companies'])->name('companies');
        Route::post('/student/companies', [StudentController::class, 'storeCompany'])->name('companies.store');
                Route::get('/student/weekly-reports', [StudentController::class, 'weeklyReports']) ->name('weekly-reports');
           

        Route::post('/student/weekly-reports', [StudentController::class, 'storeWeeklyReport']) ->name('weekly-reports.store');
           

        Route::get('/student/final-report', [StudentController::class, 'finalReport'])->name('final-report');
            

        Route::post('/student/final-report', [StudentController::class, 'storeFinalReport'])->name('final-report.store');
            
// Letter Requests
        Route::get('/letter-requests', [LetterRequestController::class, 'index'])->name('letter-requests.index');
        Route::get('/letter-requests/create', [LetterRequestController::class, 'create'])->name('letter-requests.create');
        Route::post('/letter-requests', [LetterRequestController::class, 'draft'])->name('letter-requests.store');
        Route::get('/letter-requests/{letterRequest}/edit', [LetterRequestController::class, 'edit'])->name('letter-requests.edit');
        Route::get('/letter-requests/{letterRequest}', [LetterRequestController::class, 'show'])->name('letter-requests.show');
        Route::post('/letter-requests/{letterRequest}/submit-hod', [LetterRequestController::class, 'submitForHodReview'])->name('letter-requests.submit-hod');

         
    });

    Route::post('/daily-activities', [DailyReportController::class, 'store'])->name('student.daily_activities.store');
    Route::post('/weekly-activities', [DailyReportController::class, 'storeStudentWeeklyReport'])->name('student.weekly_activities.store');

// View all logbook entries
    Route::get('/daily-activities', [DailyReportController::class, 'index'])->name('student.daily_activities.index');
});




Route::get('/opportunities', [OpportunityController::class, 'index'])->name('student.opportunities.index');
