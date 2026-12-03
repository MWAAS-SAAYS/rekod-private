@extends('layouts.my_app')
@section('title', $opportunity->title)
@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-3xl border p-6">
        <h1 class="text-xl font-bold text-[#1A1A2E]">{{ $opportunity->title }}</h1>
        <p class="text-sm text-slate-500 mt-1">{{ $opportunity->company->name ?? 'Verified' }} — {{ $opportunity->county?->name ?? 'Kenya' }}</p>
        <p class="text-sm text-slate-700 mt-4">{{ $opportunity->description }}</p>
        <div class="flex gap-2 mt-4">
            <form method="POST" action="{{ route('opportunities.applications.store', $opportunity->id) }}">@csrf<button class="px-6 py-2 rounded-full bg-[#4361EE] text-white text-sm font-bold">Apply — Verified</button></form>
            <form method="POST" action="{{ route('opportunities.bookmark.toggle', $opportunity->id) }}">@csrf<button class="px-4 py-2 rounded-full bg-[#F0F4FF] text-sm">Save</button></form>
        </div>
    </div>
    <div class="bg-white rounded-2xl border p-6 mt-6">
        <h3 class="font-bold text-[#1A1A2E]">Q&A — Ask Company (280 chars, moderated)</h3>
        @if(session('status'))<div class="mt-2 p-2 bg-emerald-50 rounded text-sm">{{ session('status') }}</div>@endif
        <form method="POST" action="{{ route('opportunities.comments.store', $opportunity->id) }}" class="mt-4 flex gap-2">
            @csrf
            <input name="body" maxlength="280" placeholder="Is housing provided?" class="flex-1 px-4 py-2 rounded-full bg-slate-50 border text-sm" required>
            <button class="px-5 py-2 rounded-full bg-[#1A1A2E] text-white text-sm font-bold">Ask</button>
        </form>
        <div class="mt-6 space-y-3">
            @foreach($comments as $c)
            <div class="p-3 bg-slate-50 rounded-xl">
                <div class="text-xs font-bold text-[#1A1A2E]">{{ $c->user->name }} <span class="font-normal text-slate-400">{{ $c->created_at->diffForHumans() }}</span></div>
                <div class="text-sm text-slate-700 mt-1">{{ $c->body }}</div>
                @foreach($c->replies as $r)
                <div class="ml-4 mt-2 p-2 bg-white rounded-lg border-l-2 border-[#06D6A0]">
                    <div class="text-xs font-bold text-[#06D6A0]">Company reply</div>
                    <div class="text-sm">{{ $r->body }}</div>
                </div>
                @endforeach
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
