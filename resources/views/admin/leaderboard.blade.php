@extends('layouts.app')
@section('title', 'Leaderboard')
@section('content')
<div class="text-center mb-10 animate-fade-in">
    <div class="w-20 h-20 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-2xl shadow-amber-500/30 animate-float">
        <i class="fas fa-trophy text-white text-3xl"></i>
    </div>
    <h1 class="text-3xl font-black font-display">🏆 Donor Leaderboard</h1>
    <p class="text-dark-400 text-sm mt-2">Top donors ranked by total donations and reputation</p>
</div>

<div class="glass rounded-2xl p-6 animate-slide-up">
    <div class="space-y-3">
    @foreach($topDonors as $index => $d)
    <div class="flex items-center gap-4 p-4 rounded-xl {{ $index < 3 ? 'bg-gradient-to-r from-amber-500/5 to-transparent border border-amber-500/10' : 'bg-dark-900/30 border border-white/5' }} transition-all card-hover">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 text-2xl font-black
            {{ $index == 0 ? 'bg-amber-500/20 text-amber-400' : ($index == 1 ? 'bg-gray-400/20 text-gray-300' : ($index == 2 ? 'bg-amber-700/20 text-amber-600' : 'bg-dark-800 text-dark-400')) }}">
            @if($index == 0) 🥇 @elseif($index == 1) 🥈 @elseif($index == 2) 🥉 @else <span class="text-base">#{{ $index+1 }}</span> @endif
        </div>
        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blood-500 to-orange-500 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">{{ strtoupper(substr($d->user->name,0,2)) }}</div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold truncate">{{ $d->user->name }}</p>
            <p class="text-xs text-dark-400">{{ $d->city ?? 'N/A' }} • <span class="text-blood-400 font-semibold">{{ $d->blood_group }}</span></p>
        </div>
        <div class="text-right">
            <p class="text-xl font-black text-emerald-400">{{ $d->total_donations }}</p>
            <p class="text-[10px] text-dark-400">donations</p>
        </div>
        <div class="text-right">
            <span class="px-3 py-1.5 rounded-lg bg-purple-500/10 text-purple-400 text-xs font-bold">{{ $d->reputation_score }} pts</span>
        </div>
    </div>
    @endforeach
    </div>
</div>
@endsection
