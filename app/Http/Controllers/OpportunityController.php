<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Http\Requests\FilterOpportunityRequest;
use App\Models\Opportunity;
use Illuminate\Contracts\View\View;
class OpportunityController extends Controller
{
    public function index(FilterOpportunityRequest $request): View
    {
        $validated = $request->validated();
        $perPage = (int)($validated['per_page'] ?? 12);
        $user = $request->user();
        $student = $user?->student;
        $countyId = $validated['county_id'] ?? $student?->county_id;
        $townId = $validated['town_id'] ?? $student?->town_id;
        $query = Opportunity::query()->whereHas('company', fn($q) => $q->where('vetting_status','approved'))->with(['company','fieldTaxonomies'])->where('status','approved')->whereDate('deadline','>=', now()->toDateString());
        if (!empty($validated['field_taxonomy_id'])) {
            $query->whereHas('fieldTaxonomies', fn($q) => $q->where('field_taxonomy.id', $validated['field_taxonomy_id']));
        }
        if ($townId || $countyId) {
            $query->selectRaw("opportunities.*, CASE WHEN opportunities.town_id = ? THEN 0 WHEN opportunities.county_id = ? THEN 1 ELSE 2 END as near_rank", [$townId ?? 0, $countyId ?? 0])->orderByDesc('is_boosted')->orderBy('near_rank')->orderByDesc('created_at');
        } else {
            $query->orderByDesc('is_boosted')->orderByDesc('created_at');
        }
        $opportunities = $query->paginate($perPage)->withQueryString();
        $fieldTaxonomies = \App\Models\FieldTaxonomy::whereNull('parent_id')->orderBy('name')->get();
        return view('opportunities.index', compact('opportunities','fieldTaxonomies'));
    }
    public function show(Opportunity $opportunity): View
    {
        $opportunity->load(['company','fieldTaxonomies']);
        $comments = \App\Models\OpportunityComment::where('opportunity_id', $opportunity->id)->whereNull('parent_id')->where('is_visible', true)->with(['user','replies.user'])->latest()->get();
        return view('opportunities.show', compact('opportunity','comments'));
    }
}
