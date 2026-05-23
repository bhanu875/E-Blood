@extends('layouts.app')
@section('title', 'Receiver Dashboard')
@section('content')
<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-8 animate-fade-in">
    <div><h1 class="text-3xl font-black font-display">🏥 Receiver Dashboard</h1><p class="text-dark-400 text-sm mt-1">Welcome, {{ auth()->user()->name }}</p></div>
    <a href="{{ route('receiver.requests.create') }}" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-plus mr-1.5"></i>New Blood Request</a>
</div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="glass rounded-2xl p-6 card-hover animate-slide-up">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-blood-500/10 flex items-center justify-center"><i class="fas fa-list text-blood-400"></i></div><h3 class="font-bold font-display">My Requests</h3></div>
            <span class="px-2.5 py-1 rounded-lg bg-blood-500/10 text-blood-400 text-xs font-bold">{{ $myRequests->count() }} total</span>
        </div>
        <div class="space-y-3">
        @forelse($myRequests as $req)
        <div class="flex items-center gap-4 p-3 rounded-xl {{ $req->is_emergency ? 'bg-blood-500/5 border border-blood-500/20' : 'bg-dark-900/30 border border-white/5' }} transition-all">
            <div class="w-12 h-12 rounded-xl bg-blood-500/10 border border-blood-500/20 flex items-center justify-center flex-shrink-0"><span class="text-sm font-black text-blood-400">{{ $req->blood_group }}</span></div>
            <div class="flex-1 min-w-0"><p class="text-sm font-semibold">{{ $req->units_needed }} unit(s) — {{ $req->patient_name ?? 'Patient' }}</p><p class="text-xs text-dark-400">{{ $req->created_at->diffForHumans() }}</p></div>
            <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $req->status == 'fulfilled' ? 'bg-emerald-500/10 text-emerald-400' : ($req->status == 'pending' ? 'bg-amber-500/10 text-amber-400' : 'bg-dark-700 text-dark-400') }}">{{ ucfirst($req->status) }}</span>
        </div>
        @empty
        <div class="text-center py-8"><div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-clipboard-list text-dark-600 text-xl"></i></div><p class="text-sm text-dark-500">No requests yet</p><a href="{{ route('receiver.requests.create') }}" class="text-xs text-blood-400 font-medium">Create one →</a></div>
        @endforelse
        </div>
    </div>
    <div class="glass rounded-2xl p-6 card-hover animate-slide-up" style="animation-delay:100ms">
        <div class="flex items-center gap-3 mb-5"><div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center"><i class="fas fa-bell text-blue-400"></i></div><h3 class="font-bold font-display">Notifications</h3></div>
        <div class="space-y-3">
        @forelse($notifications as $notif)
        <div class="flex items-start gap-3 p-3 rounded-xl bg-dark-900/30 border-l-2 border-blue-500">
            <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center flex-shrink-0 mt-0.5"><i class="fas fa-info-circle text-blue-400 text-xs"></i></div>
            <p class="text-sm text-dark-200">{{ $notif->data['message'] ?? 'Notification' }}</p>
        </div>
        @empty
        <div class="text-center py-8"><div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-bell-slash text-dark-600 text-xl"></i></div><p class="text-sm text-dark-500">No notifications</p></div>
        @endforelse
        </div>
    </div>
</div>
@endsection
