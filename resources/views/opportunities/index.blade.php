@extends('layouts.my_app')
@section('title', 'Verified Opportunities - Near You')
@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#1A1A2E]">Verified Attachments</h1>
            <p class="text-sm text-slate-500">Nursing never Law - strict field filtering + ranked near you</p>
        </div>
        <div class="flex gap-2">
            <span class="px-3 py-1.5 rounded-full bg-[#F0F4FF] text-xs font-semibold text-[#4361EE]">Near you first</span>
            <span class="px-3 py-1.5 rounded-full bg-emerald-50 text-xs font-semibold text-emerald-700">Verified only</span>
        </div>
    </div>

    <!-- Filters - County/Town mist pills -->
    <form method="GET" class="flex flex-wrap gap-3 mb-6 p-4 bg-white rounded-2xl border border-slate-100">
        <select name="field_taxonomy_id" onchange="this.form.submit()" class="px-4 py-2 rounded-full bg-[#F0F4FF] text-sm font-medium text-[#1A1A2E] border-0">
            <option value="">All Fields</option>
            @foreach($fieldTaxonomies as $f)
                <option value="{{ $f->id }}" @selected(request('field_taxonomy_id')==$f->id)>{{ $f->name }}</option>
            @endforeach
        </select>
        <select name="county_id" onchange="this.form.submit()" class="px-4 py-2 rounded-full bg-amber-50 text-sm font-medium text-[#1A1A2E] border-0">
            <option value="">County - All</option>
        </select>
        <select name="town_id" onchange="this.form.submit()" class="px-4 py-2 rounded-full bg-amber-50 text-sm font-medium text-[#1A1A2E] border-0">
            <option value="">Town - All</option>
        </select>
        <span class="ml-auto text-xs text-slate-400 self-center">{{ $opportunities->total() }} verified posts</span>
    </form>
    <form method="POST" action="{{ route('alerts.store') }}" class="mb-6 flex justify-end">
        @csrf
        <input type="hidden" name="field_taxonomy_id" value="{{ request('field_taxonomy_id') }}">
        <input type="hidden" name="county_id" value="{{ request('county_id') }}">
        <input type="hidden" name="town_id" value="{{ request('town_id') }}">
        <button class="px-4 py-2 rounded-full bg-[#1A1A2E] text-white text-xs font-bold">🔔 Notify me for this search</button>
        <a href="{{ route('alerts.index') }}" class="ml-2 px-4 py-2 rounded-full bg-white border text-xs font-semibold">Manage Alerts</a>
    </form>

    <!-- Instagram+Upwork Feed Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($opportunities as $op)
        <div class="bg-white rounded-3xl border border-slate-100 overflow-hidden hover:-translate-y-1 hover:shadow-xl hover:border-[#4361EE]/20 transition-all">
            <!-- Instagram header -->
            <div class="flex items-center justify-between p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#4361EE] to-[#06D6A0] flex items-center justify-center text-white font-bold text-xs">
                        {{ substr($op->company->name ?? 'C',0,2) }}
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-[#1A1A2E] flex items-center gap-1">
                            {{ $op->company->name ?? 'Verified Company' }}
                            <span class="w-4 h-4 rounded-full bg-[#06D6A0] text-white flex items-center justify-center text-[9px]">✓</span>
                        </div>
                        <div class="text-xs text-slate-500 flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            {{ $op->county?->name ?? 'Kenya' }} @if($op->town) - {{ $op->town->name }} @endif
                            @if($op->is_boosted && $op->boosted_until && $op->boosted_until > now()) <span class="ml-1 px-1.5 py-0.5 rounded-full bg-amber-400 text-[#1A1A2E] text-[10px] font-bold">Featured</span> @endif
                            @if(isset($op->near_rank) && $op->near_rank==0) <span class="ml-1 px-1.5 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px]">Near you</span> @endif
                        </div>
                    </div>
                </div>
                <button class="text-slate-400 hover:text-[#1A1A2E]">...</button>
            </div>

            <!-- Banner -->
            <div class="h-28 bg-gradient-to-r from-[#F0F4FF] via-[#FFD166]/20 to-[#06D6A0]/10 flex items-center justify-center">
                <span class="text-3xl">💼</span>
            </div>

            <!-- Upwork body -->
            <div class="p-4">
                <h3 class="font-semibold text-[#1A1A2E] line-clamp-2">{{ $op->title }}</h3>
                <div class="flex flex-wrap gap-1.5 mt-2">
                    @foreach($op->fieldTaxonomies->take(3) as $t)
                        <span class="px-2 py-1 rounded-full bg-[#F0F4FF] text-xs text-[#4361EE]">{{ $t->name }}</span>
                    @endforeach
                </div>
                <p class="text-xs text-slate-500 mt-2 line-clamp-2">{{ $op->description }}</p>
                <div class="flex items-center gap-2 mt-3 text-xs text-slate-600">
                    <span>📅 {{ \Carbon\Carbon::parse($op->deadline)->diffForHumans() }}</span>
                    <span>•</span>
                    <span>{{ $op->slots_total }} slots</span>
                </div>
            </div>

            <!-- Action bar - Bookmark/Comment/Send + Apply -->
            <div class="flex items-center justify-between p-4 border-t border-slate-50">
                <div class="flex items-center gap-3 text-slate-500">
                    <form method="POST" action="{{ route('opportunities.bookmark.toggle', $op->id) }}" class="inline">
                        @csrf
                        <button class="hover:text-amber-500 flex items-center gap-1 text-xs font-medium">
                            <span class="text-lg">🔖</span> Save
                        </button>
                    </form>
                    <button class="hover:text-[#4361EE] flex items-center gap-1 text-xs font-medium">
                        <span class="text-lg">💬</span> Q&A
                    </button>
                    <button onclick="shareOp({{ $op->id }})" class="hover:text-[#06D6A0] flex items-center gap-1 text-xs font-medium">
                        <span class="text-lg">↗</span> Send
                    </button>
                </div>
                <form method="POST" action="{{ route('opportunities.applications.store', $op->id) }}">
                    @csrf
                    <button class="px-5 py-2 rounded-full bg-[#4361EE] text-white text-xs font-semibold hover:scale-105 active:scale-95 transition">Apply — Verified</button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-dashed">
            <p class="text-slate-500 font-medium">No vetted posts for this field yet</p>
            <p class="text-xs text-slate-400 mt-1">Try All Fields or check back — Companies post daily</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8 flex justify-center">
        {{ $opportunities->links() }}
    </div>

    <p class="text-center text-xs text-slate-400 mt-6">Bookmarks private to you — Companies see counts only • No likes, serious pipeline</p>
</div>

<script>
function shareOp(id){ const url = window.location.origin + '/opportunities/' + id; navigator.clipboard.writeText(url); alert('Link copied — send to friend: ' + url); }
</script>
@endsection
