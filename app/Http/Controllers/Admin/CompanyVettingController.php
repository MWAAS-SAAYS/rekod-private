<?php
declare(strict_types=1);
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class CompanyVettingController extends Controller
{
    public function pending(): View
    {
        $companies = User::where('role','industry')->where('vetting_status','pending')->latest()->paginate(20);
        $metrics = [
            'verified' => User::where('role','industry')->where('vetting_status','approved')->count(),
            'pending' => User::where('role','industry')->where('vetting_status','pending')->count(),
            'k_anon' => 'k>=5 anonymized',
        ];
        return view('admin.companies.pending', compact('companies','metrics'));
    }
    public function vet(User $company): RedirectResponse
    {
        $data = request()->validate(['vetting_status'=>'required|in:approved,rejected','notes'=>'nullable|string|max:500']);
        $company->update(['vetting_status'=>$data['vetting_status'], 'vetting_notes'=>$data['notes'] ?? null, 'vetted_at'=>now(), 'vetted_by'=>auth()->id()]);
        return back()->with('status', $data['vetting_status']==='approved' ? 'Company approved — Verified.' : 'Company rejected.');
    }
    public function show(\App\Models\Company $company): View
    {
        $company->load(['county','town']);
        $docs = \App\Models\CompanyDocument::where('company_id', $company->id)->latest()->get();
        return view('admin.companies.show', compact('company','docs'));
    }
    public function verifyDoc(\App\Models\CompanyDocument $doc): \Illuminate\Http\RedirectResponse
    {
        $doc->update(['verified'=>true,'verified_by'=>auth()->id(),'verified_at'=>now()]);
        return back()->with('status','Document verified — manual V1 (auto KRA shelved)');
    }
    public function metrics(): View
    {
        $snapshots = \App\Models\MetricsSnapshot::latest()->take(12)->get();
        return view('admin.metrics', compact('snapshots'));
    }
}
