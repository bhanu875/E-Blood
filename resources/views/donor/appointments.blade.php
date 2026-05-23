@extends('layouts.app')
@section('title', 'Appointments')
@section('content')
<div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">📅 Appointments</h1><p class="text-dark-400 text-sm mt-1">Book and manage your donation appointments</p></div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Book New -->
    <div class="glass rounded-2xl p-6 animate-slide-up">
        <div class="flex items-center gap-3 mb-5"><div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center"><i class="fas fa-plus-circle text-emerald-400"></i></div><h3 class="font-bold font-display">Book Appointment</h3></div>
        <form method="POST" action="{{ route('donor.appointments.book') }}" class="space-y-4">
            @csrf
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Hospital</label>
                <select name="hospital_id" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none" required>
                    <option value="">Select Hospital</option>
                    @foreach($hospitals as $h)<option value="{{ $h->id }}">{{ $h->hospital_name }} — {{ $h->city }}</option>@endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Date</label><input type="date" name="appointment_date" min="{{ date('Y-m-d') }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required></div>
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Time Slot</label>
                    <select name="time_slot" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none" required>
                        @foreach(['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00'] as $slot)
                            <option value="{{ $slot }}">{{ \Carbon\Carbon::parse($slot)->format('h:i A') }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Notes</label><textarea name="notes" rows="2" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all resize-none" placeholder="Optional notes..."></textarea></div>
            <button type="submit" class="w-full py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-emerald-600 to-emerald-500 shadow-lg shadow-emerald-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-calendar-check mr-2"></i>Book Appointment</button>
        </form>
    </div>
    <!-- List -->
    <div class="glass rounded-2xl p-6 animate-slide-up" style="animation-delay:100ms">
        <div class="flex items-center gap-3 mb-5"><div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center"><i class="fas fa-list text-blue-400"></i></div><h3 class="font-bold font-display">Your Appointments</h3></div>
        <div class="space-y-3 max-h-[450px] overflow-y-auto" style="scrollbar-width:thin;">
        @if(is_object($appointments) && method_exists($appointments, 'count') && $appointments->count() > 0)
            @foreach($appointments as $apt)
            <div class="flex items-center gap-4 p-3 rounded-xl bg-dark-900/30 border border-white/5 hover:border-white/10 transition-all">
                <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex flex-col items-center justify-center flex-shrink-0">
                    <span class="text-xs font-bold text-blue-400">{{ $apt->appointment_date->format('d') }}</span>
                    <span class="text-[10px] text-dark-500">{{ $apt->appointment_date->format('M') }}</span>
                </div>
                <div class="flex-1 min-w-0"><p class="text-sm font-semibold truncate">{{ $apt->hospital->hospital_name ?? 'Hospital' }}</p><p class="text-xs text-dark-400">{{ $apt->time_slot }}</p></div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded-md text-xs font-bold {{ $apt->status == 'confirmed' ? 'bg-emerald-500/10 text-emerald-400' : ($apt->status == 'cancelled' ? 'bg-blood-500/10 text-blood-400' : 'bg-amber-500/10 text-amber-400') }}">{{ ucfirst($apt->status) }}</span>
                    @if(in_array($apt->status, ['pending','confirmed']))
                    <form action="{{ route('donor.appointments.cancel', $apt) }}" method="POST">@csrf<button onclick="return confirm('Cancel?')" class="p-1.5 rounded-lg text-dark-500 hover:text-blood-400 hover:bg-blood-500/10 transition-all"><i class="fas fa-times text-xs"></i></button></form>
                    @endif
                </div>
            </div>
            @endforeach
        @else
            <div class="text-center py-10"><div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-calendar text-dark-600 text-xl"></i></div><p class="text-sm text-dark-500">No appointments yet</p></div>
        @endif
        </div>
    </div>
</div>
@endsection
