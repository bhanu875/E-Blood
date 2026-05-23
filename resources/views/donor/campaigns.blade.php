@extends('layouts.app')
@section('title', 'Blood Drives & Campaigns')
@section('content')
<div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">🎪 Blood Drives</h1><p class="text-dark-400 text-sm mt-1">Join community blood donation events and campaigns</p></div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($campaigns as $camp)
    <div class="glass rounded-2xl p-6 flex flex-col animate-slide-up card-hover">
        <div class="flex items-start justify-between mb-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blood-500 to-orange-500 flex items-center justify-center shadow-lg"><i class="fas fa-tint text-white text-lg"></i></div>
            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider {{ $camp->status == 'active' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-blue-500/10 text-blue-400' }}">{{ $camp->status }}</span>
        </div>
        <h3 class="text-lg font-bold font-display mb-1">{{ $camp->title }}</h3>
        <p class="text-sm text-dark-400 mb-4 flex-1">{{ Str::limit($camp->description, 80) }}</p>
        
        <div class="space-y-2 mb-6">
            <p class="text-xs text-dark-300"><i class="fas fa-hospital w-4 text-blood-400"></i> {{ $camp->hospital->hospital_name ?? 'Unknown' }}</p>
            <p class="text-xs text-dark-300"><i class="fas fa-calendar w-4 text-blood-400"></i> {{ $camp->start_date->format('M d') }} - {{ $camp->end_date->format('M d, Y') }}</p>
            <p class="text-xs text-dark-300"><i class="fas fa-map-marker-alt w-4 text-blood-400"></i> {{ Str::limit($camp->location_address, 25) }}</p>
            <p class="text-xs text-dark-300"><i class="fas fa-bullseye w-4 text-blood-400"></i> Goal: {{ $camp->target_units }} units</p>
        </div>

        @if(in_array($camp->id, $myCampaigns))
            <button disabled class="w-full py-2.5 rounded-xl text-sm font-bold text-emerald-400 bg-emerald-500/10 border border-emerald-500/20"><i class="fas fa-check mr-2"></i>Registered</button>
        @else
            <form action="{{ route('donor.campaigns.join', $camp) }}" method="POST">
                @csrf
                <button class="w-full py-2.5 rounded-xl text-sm font-bold text-white bg-white/10 hover:bg-white/20 transition-all border border-white/10"><i class="fas fa-sign-in-alt mr-2"></i>Join Drive</button>
            </form>
        @endif
    </div>
    @empty
    <div class="col-span-full text-center py-12 glass rounded-2xl">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-calendar-times text-dark-600 text-2xl"></i></div>
        <h3 class="text-lg font-bold mb-1">No Active Drives</h3>
        <p class="text-dark-400 text-sm">Check back later for new community blood drives in your area.</p>
    </div>
    @endforelse
</div>
<div class="mt-8 flex justify-center">{!! $campaigns->links() !!}</div>
@endsection
