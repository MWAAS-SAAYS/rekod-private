<?php
declare(strict_types=1);
namespace App\Http\Controllers\Company;
use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\View\View;
class TalentPoolController extends Controller
{
    public function index(): View
    {
        $q = Student::query()->with(['user'])->whereNotNull('school');
        if (request('school')) $q->where('school', request('school'));
        if (request('course')) $q->where('course', 'like', '%'.request('course').'%');
        if (request('county_id')) $q->where('county_id', request('county_id'));
        $students = $q->paginate(20)->withQueryString();
        $schools = \App\Models\Student::distinct()->pluck('school');
        return view('company.talent.index', compact('students','schools'));
    }
}
