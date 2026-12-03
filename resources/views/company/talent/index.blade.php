@extends('layouts.my_app')
@section('title','Talent Pool')
@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-xl font-bold text-[#1A1A2E]">Talent Pool — Search Students</h1>
    <p class="text-xs text-slate-500">k-anonymized — no phone/reg_no, Company sees School/Course/County only</p>
    <form method="GET" class="mt-4 p-4 bg-white rounded-2xl border flex flex-wrap gap-2">
        <select name="school" class="px-4 py-2 rounded-full bg-[#F0F4FF] text-sm"><option value="">All Schools</option>@foreach($schools as $s)<option value="{{ $s }}" @selected(request('school')==$s)>{{ $s }}</option>@endforeach</select>
        <input name="course" value="{{ request('course') }}" placeholder="Course contains" class="px-4 py-2 rounded-full bg-slate-50 border text-sm">
        <button class="px-5 py-2 rounded-full bg-[#4361EE] text-white text-sm font-bold">Search</button>
        <span class="ml-auto text-xs text-slate-400 self-center">{{ $students->total() }} students</span>
    </form>
    <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-3">
        @foreach($students as $st)
        <div class="p-4 bg-white rounded-2xl border">
            <div class="text-sm font-bold text-[#1A1A2E]">{{ $st->user->name ?? 'Student' }}</div>
            <div class="text-xs text-slate-500">{{ $st->school }} • {{ $st->course }}</div>
            <div class="text-xs text-slate-400 mt-1">County: {{ $st->county_id ?? '—' }} • Applied: {{ $st->applications_count ?? '-' }}</div>
            <span class="inline-block mt-2 px-2 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs">k≥5 anonymized</span>
        </div>
        @endforeach
    </div>
    <div class="mt-4 flex justify-center">{{ $students->links() }}</div>
</div>
@endsection
