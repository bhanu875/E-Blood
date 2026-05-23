@extends('layouts.app')
@section('title', 'Donor Dashboard')
@section('content')
<!-- Welcome Header -->
<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-8 animate-fade-in">
    <div>
        <h1 class="text-3xl font-black font-display">🩸 Donor Dashboard</h1>
        <p class="text-dark-400 text-sm mt-1">Welcome back, <span class="text-dark-200 font-semibold">{{ auth()->user()->name }}</span></p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('donor.profile') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-dark-300 bg-white/5 border border-white/10 hover:bg-white/10 transition-all"><i class="fas fa-user-edit mr-1.5"></i>Edit Profile</a>
        <a href="{{ route('donor.appointments') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-calendar-plus mr-1.5"></i>Book Appointment</a>
    </div>
</div>

@if(!$donor)
<div class="glass rounded-2xl p-8 text-center animate-scale-in">
    <div class="w-20 h-20 mx-auto mb-4 rounded-2xl bg-amber-500/10 flex items-center justify-center"><i class="fas fa-user-edit text-amber-400 text-3xl"></i></div>
    <h2 class="text-xl font-bold font-display mb-2">Complete Your Profile</h2>
    <p class="text-dark-400 text-sm mb-6">Set up your donor profile to start receiving matching blood requests.</p>
    <a href="{{ route('donor.profile') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-arrow-right"></i>Setup Profile</a>
</div>
@else
<!-- Stats Row -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="glass-light rounded-2xl p-5 card-hover animate-slide-up">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-blood-500/10 flex items-center justify-center"><span class="text-xl font-black text-blood-400">{{ $donor->blood_group }}</span></div>
            <div><p class="text-xs text-dark-400">Blood Group</p><p class="text-sm font-semibold">Type {{ $donor->blood_group }}</p></div>
        </div>
    </div>
    <div class="glass-light rounded-2xl p-5 card-hover animate-slide-up" style="animation-delay:100ms">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center"><i class="fas fa-hand-holding-heart text-emerald-400 text-xl"></i></div>
            <div><p class="text-xs text-dark-400">Total Donations</p><p class="text-2xl font-black stat-counter" data-target="{{ $donor->total_donations }}">0</p></div>
        </div>
    </div>
    <div class="glass-light rounded-2xl p-5 card-hover animate-slide-up" style="animation-delay:200ms">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl {{ $eligibility['is_eligible'] ? 'bg-emerald-500/10' : 'bg-amber-500/10' }} flex items-center justify-center">
                <i class="fas fa-{{ $eligibility['is_eligible'] ? 'check-circle text-emerald-400' : 'clock text-amber-400' }} text-xl"></i>
            </div>
            <div>
                <p class="text-xs text-dark-400">Eligibility</p>
                @if($eligibility['is_eligible'])
                    <p class="text-sm font-bold text-emerald-400">✅ Eligible</p>
                @else
                    <p class="text-sm font-bold text-amber-400">{{ $eligibility['days_remaining'] }} days left</p>
                @endif
            </div>
        </div>
    </div>
    <div class="glass-light rounded-2xl p-5 card-hover animate-slide-up" style="animation-delay:300ms">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl {{ $donor->is_available ? 'bg-emerald-500/10' : 'bg-dark-700' }} flex items-center justify-center">
                <i class="fas fa-{{ $donor->is_available ? 'toggle-on text-emerald-400' : 'toggle-off text-dark-500' }} text-2xl"></i>
            </div>
            <div>
                <p class="text-xs text-dark-400">Status</p>
                <form action="{{ route('donor.toggleAvailability') }}" method="POST" class="inline">@csrf
                    <button type="submit" class="text-sm font-bold {{ $donor->is_available ? 'text-emerald-400' : 'text-dark-500' }} hover:opacity-80 transition-opacity">
                        {{ $donor->is_available ? 'Available' : 'Unavailable' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Eligibility Progress Bar -->
@if(!$eligibility['is_eligible'])
<div class="glass rounded-2xl p-5 mb-8 animate-slide-up">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2">
            <i class="fas fa-hourglass-half text-amber-400"></i>
            <span class="text-sm font-semibold">Cooldown Progress</span>
        </div>
        <span class="text-xs text-dark-400">{{ $eligibility['cooldown_days'] - $eligibility['days_remaining'] }}/{{ $eligibility['cooldown_days'] }} days</span>
    </div>
    @php $progress = (($eligibility['cooldown_days'] - $eligibility['days_remaining']) / $eligibility['cooldown_days']) * 100; @endphp
    <div class="w-full h-3 rounded-full bg-dark-800 overflow-hidden">
        <div class="h-full rounded-full bg-gradient-to-r from-amber-500 to-emerald-500 transition-all duration-1000" style="width:{{ $progress }}%"></div>
    </div>
    <p class="text-xs text-dark-400 mt-2">Next eligible: <span class="text-dark-200 font-medium">{{ $eligibility['next_eligible_date'] }}</span></p>
</div>
@endif

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Upcoming Appointments -->
    <div class="glass rounded-2xl p-6 card-hover animate-slide-up">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center"><i class="fas fa-calendar-alt text-blue-400"></i></div>
                <h3 class="font-bold font-display">Upcoming Appointments</h3>
            </div>
            <a href="{{ route('donor.appointments') }}" class="text-xs text-dark-400 hover:text-blood-400 transition-colors font-medium">View All →</a>
        </div>
        <div class="space-y-3">
        @forelse($appointments as $apt)
            <div class="flex items-center gap-4 p-3 rounded-xl bg-dark-900/30 border border-white/5 hover:border-white/10 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex flex-col items-center justify-center flex-shrink-0">
                    <span class="text-xs font-bold text-blue-400">{{ $apt->appointment_date->format('d') }}</span>
                    <span class="text-[10px] text-dark-500">{{ $apt->appointment_date->format('M') }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold truncate">{{ $apt->hospital->hospital_name }}</p>
                    <p class="text-xs text-dark-400">{{ $apt->time_slot }} • {{ $apt->appointment_date->format('l') }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $apt->status == 'confirmed' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-amber-500/10 text-amber-400' }}">{{ ucfirst($apt->status) }}</span>
            </div>
        @empty
            <div class="text-center py-8">
                <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-calendar text-dark-600 text-xl"></i></div>
                <p class="text-sm text-dark-500">No upcoming appointments</p>
                <a href="{{ route('donor.appointments') }}" class="text-xs text-blood-400 hover:text-blood-300 font-medium mt-1 inline-block">Book one now →</a>
            </div>
        @endforelse
        </div>
    </div>

    <!-- Matching Blood Requests -->
    <div class="glass rounded-2xl p-6 card-hover animate-slide-up" style="animation-delay:100ms">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blood-500/10 flex items-center justify-center"><i class="fas fa-bell text-blood-400"></i></div>
                <h3 class="font-bold font-display">Matching Requests</h3>
            </div>
            <a href="{{ route('donor.requests') }}" class="text-xs text-dark-400 hover:text-blood-400 transition-colors font-medium">View All →</a>
        </div>
        <div class="space-y-3">
        @forelse($nearbyRequests as $req)
            <div class="flex items-center gap-4 p-3 rounded-xl {{ $req->is_emergency ? 'bg-blood-500/5 border border-blood-500/20 animate-pulse-slow' : 'bg-dark-900/30 border border-white/5' }} hover:border-white/10 transition-all">
                <div class="w-12 h-12 rounded-xl bg-blood-500/10 border border-blood-500/20 flex items-center justify-center flex-shrink-0">
                    <span class="text-sm font-black text-blood-400">{{ $req->blood_group }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold">{{ $req->units_needed }} unit(s) needed</p>
                    <p class="text-xs text-dark-400">{{ $req->patient_name ?? 'Patient' }} • {{ $req->created_at->diffForHumans() }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $req->urgency == 'critical' ? 'bg-blood-500/10 text-blood-400' : ($req->urgency == 'urgent' ? 'bg-amber-500/10 text-amber-400' : 'bg-blue-500/10 text-blue-400') }}">
                    {{ $req->is_emergency ? '🚨 ' : '' }}{{ ucfirst($req->urgency) }}
                </span>
            </div>
        @empty
            <div class="text-center py-8">
                <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-check-circle text-emerald-500/30 text-xl"></i></div>
                <p class="text-sm text-dark-500">No pending requests for {{ $donor->blood_group }}</p>
            </div>
        @endforelse
        </div>
    </div>
</div>

<!-- Recent Notifications -->
@if($notifications->count() > 0)
<div class="glass rounded-2xl p-6 animate-slide-up">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center"><i class="fas fa-bell text-amber-400"></i></div>
        <h3 class="font-bold font-display">Recent Notifications</h3>
        <span class="ml-auto px-2.5 py-1 rounded-lg bg-blood-500/10 text-blood-400 text-xs font-bold">{{ $notifications->count() }} new</span>
    </div>
    <div class="space-y-2">
        @foreach($notifications as $notif)
        <div class="flex items-start gap-3 p-3 rounded-xl bg-dark-900/30 border-l-2 border-blood-500">
            <div class="w-8 h-8 rounded-lg bg-blood-500/10 flex items-center justify-center flex-shrink-0 mt-0.5"><i class="fas fa-exclamation text-blood-400 text-xs"></i></div>
            <div class="flex-1">
                <p class="text-sm text-dark-200">{{ $notif->data['message'] ?? 'New notification' }}</p>
                <p class="text-xs text-dark-500 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endif
@endsection
