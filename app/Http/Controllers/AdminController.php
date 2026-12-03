<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class AdminController extends Controller
{
    public function pendingCompanies(): View
    {
        return app(\App\Http\Controllers\Admin\CompanyVettingController::class)->pending();
    }
    public function vetCompany(User $company): RedirectResponse
    {
        return app(\App\Http\Controllers\Admin\CompanyVettingController::class)->vet($company);
    }
}
