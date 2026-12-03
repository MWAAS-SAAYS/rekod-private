@extends('layouts.my_app')
@section('title','Saved')
@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-[#1A1A2E]">Saved</h1>
        <a href="{{ route('opportunities.index') }}" class="px-4 py-2 rounded-full bg-[#4361EE] text-white text-xs font-bold">Browse</a>
    </div>
    @if(session('status'))<div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded-xl text-sm">{{ session('status') }}</div>@endif
    <div class="flex gap-2 mb-4">
        <span class="px-3 py-1 rounded-full bg-[#FFD166] text-xs font-bold text-[#1A1A2E]">Saved {{ $bookmarks->total() }}</span>
        <span class="px-3 py-1 rounded-full bg-[#F0F4FF] text-xs text-slate-500">Private to you — Companies see counts only</span>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($bookmarks as $bm)
        <div class="bg-white rounded-2xl border p-4 flex justify-between">
            <div>
                <h3 class="font-semibold text-[#1A1A2E]">{{ $bm->opportunity->title }}</h3>
                <p class="text-xs text-slate-500">{{ $bm->opportunity->company->name ?? 'Verified' }} • {{ $bm->created_at->diffForHumans() }}</p>
                <div class="flex gap-1 mt-2">
                    @foreach($bm->opportunity->fieldTaxonomies->take(2) as $t)<span class="px-2 py-0.5 rounded-full bg-[#F0F4FF] text-xs text-[#4361EE]">{{ $t->name }}</span>@endforeach
                </div>
            </div>
            <form method="POST" action="{{ route('opportunities.bookmark.toggle', $bm->opportunity->id) }}">@csrf<button class="text-xs text-[#EF476F] font-bold">Remove</button></form>
        </div>
        @empty
        <div class="col-span-2 text-center py-12 bg-white rounded-2xl border border-dashed">
            <p class="font-semibold text-slate-700">No saved yet</p><p class="text-xs text-slate-400">Tap Save on any post</p>
        </div>
        @endforelse
    </div>
    <div class="mt-6 flex justify-center">{{ $bookmarks->links() }}</div>
</div>
@endsection
