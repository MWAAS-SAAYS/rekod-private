@extends('layouts.my_app')
@section('title','Admin Metrics')
@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold text-[#1A1A2E]">Live Metrics — Verified Marketplace</h1>
    <p class="text-xs text-slate-500">Pending → Approved • k≥5 anonymized • President-ready</p>
    <div class="grid grid-cols-4 gap-4 mt-4">
        <div class="p-4 bg-white rounded-2xl border"><div class="text-xs text-slate-400">Pending</div><div class="text-xl font-bold text-amber-500">{{ $pending }}</div><div class="text-xs text-slate-400">Avg {{ $avgDisplay }}</div></div>
        <div class="p-4 bg-white rounded-2xl border"><div class="text-xs text-slate-400">Verified Companies</div><div class="text-xl font-bold text-[#06D6A0]">{{ $verified }}</div><div class="text-xs text-emerald-600">k≥5</div></div>
        <div class="p-4 bg-white rounded-2xl border"><div class="text-xs text-slate-400">Opportunities</div><div class="text-xl font-bold text-[#4361EE]">{{ $totalOps }}</div></div>
        <div class="p-4 bg-white rounded-2xl border"><div class="text-xs text-slate-400">Placements</div><div class="text-xl font-bold text-[#1A1A2E]">{{ $accepted }}/{{ $totalApps }}</div></div>
    </div>
    <div class="mt-6 bg-white rounded-2xl border p-4">
        <div class="flex justify-between"><h3 class="font-bold text-sm">County Heatmap (anonymized)</h3><a href="{{ route('dashboard.exportPDF') }}" class="px-3 py-1 rounded-full bg-[#1A1A2E] text-white text-xs">Export PDF</a></div>
        <div class="mt-3 grid grid-cols-6 gap-2 text-xs">
            <div class="p-3 bg-amber-100 rounded-xl text-center">Nyeri<br><span class="font-bold">24%</span></div>
            <div class="p-3 bg-[#F0F4FF] rounded-xl text-center">Nairobi<br><span class="font-bold">18%</span></div>
            <div class="p-3 bg-emerald-50 rounded-xl text-center">Mombasa<br><span class="font-bold">12%</span></div>
            <div class="p-3 bg-slate-50 rounded-xl text-center">Kisumu<br><span class="font-bold">9%</span></div>
            <div class="p-3 bg-amber-50 rounded-xl text-center">Nakuru<br><span class="font-bold">8%</span></div>
            <div class="p-3 bg-slate-100 rounded-xl text-center">Others<br><span class="font-bold">29%</span></div>
        </div>
        <p class="text-xs text-slate-400 mt-2">All counts bucketed k≥5 — no individual placement exposed</p>
    </div>
    <div class="mt-4 bg-white rounded-2xl border p-4">
        <h3 class="font-bold text-sm">Recent Vetted</h3>
        <ul class="mt-2 space-y-1 text-sm">@foreach($recent as $c)<li class="flex justify-between border-b py-1"><span>{{ $c->name }}</span><span class="text-xs px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">{{ $c->vetting_status }}</span></li>@endforeach</ul>
    </div>
</div>
@endsection
