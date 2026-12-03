@extends('layouts.my_app')
@section('title','Company Docs')
@section('content')
<div class="max-w-5xl mx-auto">
    <h1 class="text-xl font-bold text-[#1A1A2E]">{{ $company->name }} — Docs Viewer</h1>
    <p class="text-xs text-slate-500">KRA PIN: {{ $company->kra_pin ?? '—' }} @if($company->kra_verified)<span class="px-2 py-0.5 rounded-full bg-[#06D6A0] text-white text-xs">KRA Verified</span>@else<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-xs">Manual V1 — auto KRA shelved for V2</span>@endif</p>
    @if(session('status'))<div class="mt-2 p-2 bg-emerald-50 rounded text-sm">{{ session('status') }}</div>@endif
    <div class="mt-4 bg-white rounded-2xl border p-4">
        <h3 class="font-bold text-sm">Company Details</h3>
        <div class="mt-2 text-sm space-y-1"><div><span class="text-slate-500">Reg No:</span> {{ $company->registration_no ?? '—' }}</div><div><span class="text-slate-500">Sector:</span> {{ $company->sector ?? '—' }}</div><div><span class="text-slate-500">County/Town:</span> {{ $company->county?->name ?? '—' }} / {{ $company->town?->name ?? '—' }}</div><div><span class="text-slate-500">Vetting:</span> <span class="px-2 py-0.5 rounded-full bg-amber-100 text-xs">{{ $company->vetting_status }}</span></div></div>
        <p class="text-xs text-slate-400 mt-2">Auto KRA validation shelved — V1 collects PIN, admin verifies docs visually. V2 will auto-call KRA API + CR12.</p>
    </div>
    <div class="mt-4 bg-white rounded-2xl border p-4">
        <h3 class="font-bold text-sm">Documents ({{ $docs->count() }})</h3>
        <div class="mt-3 space-y-2">
            @forelse($docs as $doc)
            <div class="flex justify-between items-center p-3 bg-slate-50 rounded-xl">
                <div><div class="text-sm font-semibold">{{ $doc->doc_type }} — {{ $doc->original_name }}</div><div class="text-xs text-slate-500">{{ $doc->mime_type }} • {{ $doc->created_at->diffForHumans() }} • Verified: {{ $doc->verified ? 'Yes' : 'No' }}</div></div>
                <div class="flex gap-2"><a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="px-3 py-1 rounded-full bg-white border text-xs">View</a>@if(!$doc->verified)<form method="POST" action="{{ route('admin.companies.verifyDoc', $doc->id) }}">@csrf @method('PATCH')<button class="px-3 py-1 rounded-full bg-[#06D6A0] text-white text-xs font-bold">Verify</button></form>@endif</div>
            </div>
            @empty
            <p class="text-sm text-slate-500">No documents uploaded yet — company will upload CR12 + KRA cert</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
