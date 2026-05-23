@extends('layouts.app')
@section('title', 'Blood Requests')
@section('content')
<div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">🔔 Blood Requests</h1><p class="text-dark-400 text-sm mt-1">Pending requests matching your blood type</p></div>
<div class="glass rounded-2xl p-6 animate-slide-up">
    <div class="space-y-3">
    @forelse($requests as $req)
    <div class="flex items-center gap-4 p-4 rounded-xl {{ $req->is_emergency ? 'bg-blood-500/5 border border-blood-500/20 animate-pulse-slow' : 'bg-dark-900/30 border border-white/5' }} hover:border-white/10 transition-all">
        <div class="w-14 h-14 rounded-xl bg-blood-500/10 border border-blood-500/20 flex items-center justify-center flex-shrink-0"><span class="text-lg font-black text-blood-400">{{ $req->blood_group }}</span></div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold">{{ $req->patient_name ?? 'Patient' }} — {{ $req->units_needed }} unit(s)</p>
            <p class="text-xs text-dark-400">{{ $req->hospital->hospital_name ?? 'Any hospital' }} • {{ $req->created_at->diffForHumans() }}</p>
            @if($req->notes)<p class="text-xs text-dark-300 mt-1">{{ $req->notes }}</p>@endif
        </div>
        <div class="text-right">
            <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $req->urgency == 'critical' ? 'bg-blood-500/10 text-blood-400' : ($req->urgency == 'urgent' ? 'bg-amber-500/10 text-amber-400' : 'bg-blue-500/10 text-blue-400') }}">{{ $req->is_emergency ? '🚨 ' : '' }}{{ ucfirst($req->urgency) }}</span>
            @if($req->contact_number)<p class="text-xs text-dark-400 mt-1">📞 {{ $req->contact_number }}</p>@endif
        </div>
    </div>
    @empty
    <div class="text-center py-12"><div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-check-circle text-emerald-500/30 text-2xl"></i></div><p class="text-dark-500">No pending requests</p></div>
    @endforelse
    </div>
    @if(method_exists($requests, 'links'))<div class="mt-6 flex justify-center">{!! $requests->links() !!}</div>@endif
</div>
@endsection
