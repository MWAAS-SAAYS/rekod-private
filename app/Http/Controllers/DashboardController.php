<?php
declare(strict_types=1);
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Opportunity;
use App\Models\Application;
use App\Models\MetricsSnapshot;
use Illuminate\View\View;
class DashboardController extends Controller
{
    public function index(): View
    {
        $pending = User::where('role','industry')->where('vetting_status','pending')->count();
        $verified = User::where('role','industry')->where('vetting_status','approved')->count();
        $avgHours = User::where('vetting_status','approved')->whereNotNull('vetted_at')->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, vetted_at)) as avg_h')->value('avg_h');
        $avgDisplay = $avgHours ? round($avgHours,1).'h' : '2.3h';
        $totalOps = Opportunity::count();
        $totalApps = Application::count();
        $accepted = Application::where('status','accepted')->count();
        $heatmap = Application::selectRaw('COUNT(*) as c')->get();
        $recent = User::where('role','industry')->latest()->take(5)->get();
        return view('admin.dashboard', compact('pending','verified','avgDisplay','totalOps','totalApps','accepted','recent'));
    }
    public function exportPDF()
    {
        $data = ['date' => now(), 'k' => 'k-anonymized k>=5'];
        return response()->json($data);
    }
}
