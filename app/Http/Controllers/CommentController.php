<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Models\Opportunity;
use App\Models\OpportunityComment;
use Illuminate\Http\RedirectResponse;
class CommentController extends Controller
{
    public function store(Opportunity $opportunity): RedirectResponse
    {
        $data = request()->validate(['body' => 'required|string|max:280']);
        OpportunityComment::create([
            'user_id' => auth()->id(),
            'opportunity_id' => $opportunity->id,
            'parent_id' => request('parent_id'),
            'body' => $data['body'],
            'is_visible' => true,
        ]);
        return back()->with('status', 'Question posted — Company will reply');
    }
}
