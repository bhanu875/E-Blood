@extends('layouts.app')
@section('title', 'Hospital Requests')
@section('content')
<div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">📋 Blood Requests</h1></div>
<div class="glass rounded-2xl p-6 animate-slide-up">
    <div class="overflow-x-auto rounded-xl">
        <table class="w-full"><thead><tr class="border-b border-white/5"><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Blood</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Units</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Urgency</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Patient</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Status</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Date</th></tr></thead>
        <tbody class="divide-y divide-white/5">
        @forelse($requests as $req)
        <tr class="hover:bg-white/[0.02] transition-colors">
            <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg bg-blood-500/10 text-blood-400 text-xs font-black">{{ $req->blood_group }}</span></td>
            <td class="px-4 py-3 text-sm font-semibold">{{ $req->units_needed }}</td>
            <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $req->urgency == 'critical' ? 'bg-blood-500/10 text-blood-400' : ($req->urgency == 'urgent' ? 'bg-amber-500/10 text-amber-400' : 'bg-blue-500/10 text-blue-400') }}">{{ ucfirst($req->urgency) }}</span></td>
            <td class="px-4 py-3 text-sm">{{ $req->patient_name ?? 'N/A' }}</td>
            <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $req->status == 'fulfilled' ? 'bg-emerald-500/10 text-emerald-400' : ($req->status == 'pending' ? 'bg-amber-500/10 text-amber-400' : 'bg-dark-700 text-dark-400') }}">{{ ucfirst($req->status) }}</span></td>
            <td class="px-4 py-3 text-sm text-dark-300">{{ $req->created_at->format('M d, Y') }}</td>
        </tr>
        @empty<tr><td colspan="6" class="text-center py-10 text-dark-500">No requests</td></tr>@endforelse
        </tbody></table>
    </div>
    @if(method_exists($requests, 'links'))<div class="mt-6 flex justify-center">{!! $requests->links() !!}</div>@endif
</div>
@endsection
