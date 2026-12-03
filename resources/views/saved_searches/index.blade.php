@extends('layouts.my_app')
@section('title','Job Alerts')
@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-[#1A1A2E]">Job Alerts</h1>
    <p class="text-sm text-slate-500">County + Field alerts — we notify on new verified posts (k≥5 anonymized)</p>
    @if(session('status'))<div class="mt-3 p-3 bg-emerald-50 rounded-xl text-sm">{{ session('status') }}</div>@endif
    <form method="POST" action="{{ route('alerts.store') }}" class="mt-4 p-4 bg-white rounded-2xl border flex flex-wrap gap-2">
        @csrf
        <select name="field_taxonomy_id" class="px-4 py-2 rounded-full bg-[#F0F4FF] text-sm"><option value="">All Fields</option>@foreach(\App\Models\FieldTaxonomy::whereNull('parent_id')->orderBy('name')->get() as $f)<option value="{{ $f->id }}">{{ $f->name }}</option>@endforeach</select>
        <select name="county_id" class="px-4 py-2 rounded-full bg-amber-50 text-sm"><option value="">All Counties</option></select>
        <button class="ml-auto px-6 py-2 rounded-full bg-[#4361EE] text-white text-sm font-bold">Notify me</button>
    </form>
    <div class="mt-6 space-y-3">
        @forelse($alerts as $a)
        <div class="p-4 bg-white rounded-xl border flex justify-between items-center">
            <div>
                <div class="text-sm font-semibold text-[#1A1A2E]">{{ $a->fieldTaxonomy?->name ?? 'All Fields' }}</div>
                <div class="text-xs text-slate-500">County: {{ $a->county_id ?? 'All' }} • Town: {{ $a->town_id ?? 'All' }} • {{ $a->is_active ? 'Active' : 'Paused' }}</div>
            </div>
            <form method="POST" action="{{ route('alerts.destroy', $a->id) }}">@csrf @method('DELETE')<button class="text-xs text-[#EF476F] font-bold">Remove</button></form>
        </div>
        @empty
        <div class="text-center py-10 bg-white rounded-2xl border border-dashed"><p class="font-semibold text-slate-700">No alerts yet</p><p class="text-xs text-slate-400">Create one above — e.g., Engineering in Nyeri</p></div>
        @endforelse
    </div>
    <div class="mt-4 flex justify-center">{{ $alerts->links() }}</div>
</div>
@endsection
