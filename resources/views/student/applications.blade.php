@extends('layouts.my_app')
@section('title', 'My Applications')
@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-[#1A1A2E]">My Tracker</h1>
        <p class="text-sm text-slate-500">Applied - Under Review - Accepted or Rejected. Max 6-word headlines.</p>
    </div>
    @if(session('status'))
        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">{{ session('status') }}</div>
    @endif
    <div class="space-y-4">
        @forelse($applications as $app)
        @php
            $s = $app->status;
            $step = $s==='pending' ? 1 : ($s==='under_review' ? 2 : 3);
            $color = $s==='accepted' ? 'bg-[#06D6A0]' : ($s==='rejected' ? 'bg-[#EF476F]' : 'bg-[#4361EE]');
        @endphp
        <div class="bg-white rounded-3xl border border-slate-100 p-5 hover:shadow-lg hover:-translate-y-0.5 transition-all">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="font-semibold text-[#1A1A2E]">{{ Str::limit($app->opportunity->title ?? 'Verified Placement', 60) }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $app->opportunity->company->name ?? 'Verified Company' }} - {{ $app->created_at->diffForHumans() }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold text-white {{ $color }}">{{ ucfirst(str_replace('_',' ',$s)) }}</span>
            </div>
            <!-- Tracker bar -->
            <div class="flex items-center gap-2 mt-4">
                <div class="flex items-center gap-1.5 flex-1">
                    <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold text-white {{ $step>=1 ? 'bg-[#FFD166] text-[#1A1A2E]' : 'bg-slate-200' }}">1</span>
                    <span class="text-xs font-medium {{ $step>=1 ? 'text-[#1A1A2E]' : 'text-slate-400' }}">Applied</span>
                    <span class="flex-1 h-1 rounded bg-slate-100"><span class="block h-1 rounded bg-[#4361EE]" style="width: {{ $step>=2 ? '100%' : '50%' }}"></span></span>
                    <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold text-white {{ $step>=2 ? 'bg-[#4361EE]' : 'bg-slate-200' }}">2</span>
                    <span class="text-xs font-medium {{ $step>=2 ? 'text-[#1A1A2E]' : 'text-slate-400' }}">Under Review</span>
                    <span class="flex-1 h-1 rounded bg-slate-100"><span class="block h-1 rounded {{ $s==='accepted' ? 'bg-[#06D6A0]' : ($s==='rejected' ? 'bg-[#EF476F]' : 'bg-[#4361EE]') }}" style="width: {{ $step>=3 ? '100%' : '0%' }}"></span></span>
                    <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold text-white {{ $s==='accepted' ? 'bg-[#06D6A0]' : ($s==='rejected' ? 'bg-[#EF476F]' : 'bg-slate-200 text-slate-500') }}">3</span>
                    <span class="text-xs font-bold {{ $s==='accepted' ? 'text-[#06D6A0]' : ($s==='rejected' ? 'text-[#EF476F]' : 'text-slate-400') }}">{{ $s==='rejected' ? 'Rejected' : 'Accepted' }}</span>
                </div>
            </div>
            <div class="flex gap-2 mt-4">
                <a href="#" class="px-4 py-2 rounded-full bg-[#F0F4FF] text-xs font-semibold text-[#4361EE]">View Details</a>
                @if($s==='accepted')
                <a href="#" class="px-4 py-2 rounded-full bg-[#06D6A0] text-white text-xs font-bold">Download Logbook</a>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center py-16 bg-white rounded-3xl border border-dashed">
            <p class="text-slate-700 font-semibold">No applications yet</p>
            <p class="text-xs text-slate-400 mt-1">Apply to verified posts - track here</p>
            <a href="{{ route('opportunities.index') }}" class="inline-block mt-4 px-6 py-2 rounded-full bg-[#4361EE] text-white text-sm font-bold">Browse Opportunities</a>
        </div>
        @endforelse
    </div>
    <div class="mt-6 flex justify-center">{{ $applications->links() }}</div>
</div>
@endsection
