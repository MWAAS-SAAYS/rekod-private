<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Opportunity;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class OpportunityApplicationController extends Controller
{
    public function store(Opportunity $opportunity): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user->student, 403);
        $this->authorize('create', [Application::class, $opportunity]);
        $exists = Application::where('opportunity_id', $opportunity->id)->where('user_id', $user->id)->exists();
        abort_if($exists, 409, 'Already applied');
        Application::create(['opportunity_id' => $opportunity->id, 'student_id' => $user->student->id, 'user_id' => $user->id, 'status' => 'pending']);
        return redirect()->route('student.applications.index')->with('status','Application sent — verified.');
    }
    public function indexStudent(): View
    {
        $apps = Application::where('user_id', auth()->id())->with(['opportunity.company'])->latest()->paginate(12);
        return view('student.applications', ['applications' => $apps]);
    }
    public function index(Opportunity $opportunity): View
    {
        $this->authorize('viewAny', [Application::class, $opportunity]);
        $applications = Application::where('opportunity_id', $opportunity->id)->with(['student.user','user'])->paginate(20);
        $score = $this->companyScore($opportunity->company_id);
        return view('company.applications.index', compact('opportunity','applications','score'));
    }
    public function update(Opportunity $opportunity, Application $application): RedirectResponse
    {
        $this->authorize('update', $application);
        abort_unless($application->opportunity_id === $opportunity->id, 404);
        abort_if($application->user_id === auth()->id(), 403);
        $status = request()->validate(['status'=>'required|in:accepted,rejected'])['status'];
        $application->update(['status'=>$status, 'responded_at'=>now()]);
        AuditLog::create(['user_id'=>auth()->id(),'action'=>$status,'target_type'=>Application::class,'target_id'=>$application->id,'metadata'=>['opportunity_id'=>$opportunity->id],'ip_address'=>request()->ip()]);
        return back()->with('status', $status === 'accepted' ? 'Accepted — Verified Placement Confirmed.' : 'Rejected — Position Filled.');
    }
    public function bulkUpdate(Opportunity $opportunity): RedirectResponse
    {
        $this->authorize('viewAny', [Application::class, $opportunity]);
        $data = request()->validate(['ids'=>'required|array','ids.*'=>'integer','status'=>'required|in:accepted,rejected']);
        $count = Application::where('opportunity_id', $opportunity->id)->whereIn('id', $data['ids'])->update(['status'=>$data['status'],'responded_at'=>now()]);
        foreach($data['ids'] as $id) AuditLog::create(['user_id'=>auth()->id(),'action'=>'bulk_'.$data['status'],'target_type'=>Application::class,'target_id'=>$id,'metadata'=>['opportunity_id'=>$opportunity->id],'ip_address'=>request()->ip()]);
        return back()->with('status', $count.' applications '.$data['status'].' — bulk verified');
    }
    private function companyScore($companyId): array
    {
        $total = Application::whereHas('opportunity', fn($q)=>$q->where('company_id',$companyId))->count();
        $responded = Application::whereHas('opportunity', fn($q)=>$q->where('company_id',$companyId))->whereNotNull('responded_at')->count();
        $accepted = Application::whereHas('opportunity', fn($q)=>$q->where('company_id',$companyId))->where('status','accepted')->count();
        $rate = $total ? round($responded/$total*100) : 0;
        $complete = $total ? round($accepted/max(1,$responded)*100) : 0;
        return ['response_rate'=>$rate,'completion'=>$complete,'verified'=> $rate>=80];
    }
}
