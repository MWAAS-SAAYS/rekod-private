<?php
declare(strict_types=1);
namespace App\Http\Controllers\Company;
use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use Illuminate\Http\RedirectResponse;
class BoostController extends Controller
{
    public function store(Opportunity $opportunity): RedirectResponse
    {
        abort_unless($opportunity->company_id === auth()->id(), 403);
        $opportunity->update(['is_boosted' => true, 'boosted_until' => now()->addDays(7)]);
        return back()->with('status', 'Boosted — Top for 7 days, near-you first kept');
    }
}
