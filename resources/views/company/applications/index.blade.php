@extends('layouts.my_app')
@section('title','Applicants')
@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between"><h1 class="text-xl font-bold text-[#1A1A2E]">Applicants — {{ $opportunity->title }}</h1><form method="POST" action="{{ route('company.opportunities.boost', $opportunity->id) }}">@csrf<button class="px-4 py-2 rounded-full bg-amber-400 text-[#1A1A2E] text-xs font-bold">Feature this — Top 7 days</button></form></div>
    <div class="flex gap-3 my-3">
        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">Response {{ $score['response_rate'] }}%</span>
        <span class="px-3 py-1 rounded-full bg-[#F0F4FF] text-[#4361EE] text-xs font-bold">Completion {{ $score['completion'] }}%</span>
        @if($score['verified'])<span class="px-3 py-1 rounded-full bg-[#06D6A0] text-white text-xs font-bold">Verified Company</span>@endif
    </div>
    @if(session('status'))<div class="p-3 bg-emerald-50 rounded-xl text-sm">{{ session('status') }}</div>@endif
    <div class="mt-4 bg-white rounded-2xl border p-4">
        <form method="POST" action="{{ route('company.opportunities.applications.bulk', $opportunity->id) }}" id="bulkForm" class="flex gap-2 mb-3">
            @csrf
            <input type="hidden" name="status" id="bulkStatus">
            <button type="button" onclick="bulk('accepted')" class="px-4 py-2 rounded-full bg-[#06D6A0] text-white text-xs font-bold">Bulk Accept</button>
            <button type="button" onclick="bulk('rejected')" class="px-4 py-2 rounded-full bg-[#EF476F] text-white text-xs font-bold">Bulk Reject</button>
            <span class="ml-auto text-xs text-slate-400">Select → Bulk Verified</span>
        </form>
        <table class="w-full text-sm">
            <thead class="bg-slate-50"><tr><th class="p-2"><input type="checkbox" id="checkAll"></th><th class="p-2 text-left">Student</th><th class="p-2">Course</th><th class="p-2">Status</th><th class="p-2">Action</th></tr></thead>
            <tbody>
            @foreach($applications as $app)
            <tr class="border-t">
                <td class="p-2"><input type="checkbox" value="{{ $app->id }}" class="check" form="bulkForm" name="ids[]"></td>
                <td class="p-2 font-medium">{{ $app->user->name ?? 'Student' }}</td>
                <td class="p-2 text-xs text-slate-500">{{ $app->student->course ?? '-' }}</td>
                <td class="p-2"><span class="px-2 py-1 rounded-full text-xs {{ $app->status==='accepted'?'bg-emerald-500 text-white':($app->status==='rejected'?'bg-rose-500 text-white':'bg-amber-100') }}">{{ $app->status }}</span></td>
                <td class="p-2 flex gap-1">
                    <form method="POST" action="{{ route('company.opportunities.applications.update', [$opportunity->id, $app->id]) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="accepted"><button class="px-3 py-1 rounded-full bg-emerald-500 text-white text-xs">Accept</button></form>
                    <form method="POST" action="{{ route('company.opportunities.applications.update', [$opportunity->id, $app->id]) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="px-3 py-1 rounded-full bg-slate-100 text-xs">Reject</button></form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        <div class="mt-3">{{ $applications->links() }}</div>
    </div>
</div>
<script>
function bulk(s){document.getElementById('bulkStatus').value=s; document.getElementById('bulkForm').submit();}
document.getElementById('checkAll')?.addEventListener('change', e=>document.querySelectorAll('.check').forEach(c=>c.checked=e.target.checked))
</script>
@endsection
