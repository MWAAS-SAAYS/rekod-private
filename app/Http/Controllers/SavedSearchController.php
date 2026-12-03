<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Models\SavedSearch;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class SavedSearchController extends Controller
{
    public function index(): View
    {
        $alerts = SavedSearch::where('user_id', auth()->id())->with(['fieldTaxonomy'])->latest()->paginate(12);
        return view('saved_searches.index', compact('alerts'));
    }
    public function store(): RedirectResponse
    {
        $data = request()->validate([
            'field_taxonomy_id' => 'nullable|integer|exists:field_taxonomy,id',
            'county_id' => 'nullable|integer|exists:locations,id',
            'town_id' => 'nullable|integer|exists:locations,id',
        ]);
        $data['user_id'] = auth()->id();
        SavedSearch::firstOrCreate($data);
        return back()->with('status', 'Alert saved — we will notify on new posts');
    }
    public function destroy(SavedSearch $savedSearch): RedirectResponse
    {
        abort_unless($savedSearch->user_id === auth()->id(), 403);
        $savedSearch->delete();
        return back()->with('status', 'Alert removed');
    }
}
