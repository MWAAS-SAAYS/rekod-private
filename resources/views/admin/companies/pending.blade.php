@extends('layouts.my_app')
@section('title','Company Vetting')
@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold text-[#1A1A2E]">Vet Companies</h1>
    <p class="text-sm text-slate-500">Pending -> Approved/Rejected + k-anonymized metrics</p>
    <div class="grid grid-cols-3 gap-4 my-6">
        <div class="p-4 bg-white rounded-2xl border"><div class="text-xs text-slate-400">Verified</div><div class="text-xl font-bold text-[#06D6A0]">{{ $metrics['verified'] }}</div></div>
        <div class="p-4 bg-white rounded-2xl border"><div class="text-xs text-slate-400">Pending</div><div class="text-xl font-bold text-amber-500">{{ $metrics['pending'] }}</div></div>
        <div class="p-4 bg-white rounded-2xl border"><div class="text-xs text-slate-400">Privacy</div><div class="text-xs font-bold text-[#4361EE]">{{ $metrics['k_anon'] }}</div></div>
    </div>
    @if(session('status'))<div class="p-3 bg-emerald-50 text-emerald-700 rounded-xl mb-4">{{ session('status') }}</div>@endif
    <div class="bg-white rounded-2xl border overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr><th class="p-3 text-left">Company</th><th class="p-3">Email</th><th class="p-3">Action</th></tr></thead>
            <tbody>
            @foreach($companies as $c)
            <tr class="border-t">
                <td class="p-3 font-medium text-[#1A1A2E]">{{ $c->name }}</td>
                <td class="p-3 text-slate-600">{{ $c->email }}</td>
                <td class="p-3 flex gap-2">
                    <form method="POST" action="{{ route('admin.companies.vet', $c->id) }}">@csrf @method('PATCH')<input type="hidden" name="vetting_status" value="approved"><button class="px-4 py-1.5 rounded-full bg-[#06D6A0] text-white text-xs font-bold">Approve</button></form>
                    <form method="POST" action="{{ route('admin.companies.vet', $c->id) }}">@csrf @method('PATCH')<input type="hidden" name="vetting_status" value="rejected"><button class="px-4 py-1.5 rounded-full bg-[#EF476F] text-white text-xs font-bold">Reject</button></form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $companies->links() }}</div>
    </div>
</div>
@endsection
