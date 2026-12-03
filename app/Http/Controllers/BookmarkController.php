<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Models\Opportunity;
use App\Models\OpportunityBookmark;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
class BookmarkController extends Controller
{
    public function index(): View
    {
        $bookmarks = OpportunityBookmark::where('user_id', auth()->id())->with(['opportunity.company','opportunity.fieldTaxonomies'])->latest()->paginate(12);
        return view('saved.index', compact('bookmarks'));
    }
    public function toggle(Opportunity $opportunity): RedirectResponse
    {
        $uid = auth()->id();
        $found = OpportunityBookmark::where('user_id', $uid)->where('opportunity_id', $opportunity->id)->first();
        if ($found) {
            $found->delete();
            return back()->with('status', 'Removed from Saved');
        }
        OpportunityBookmark::create(['user_id' => $uid, 'opportunity_id' => $opportunity->id, 'folder' => 'Saved']);
        return back()->with('status', 'Saved — Company sees anonymous count');
    }
}
