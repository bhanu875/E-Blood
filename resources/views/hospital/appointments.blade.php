@extends('layouts.app')
@section('title', 'Hospital Appointments')
@section('content')
<div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">📅 Appointments</h1></div>
<div class="glass rounded-2xl p-6 animate-slide-up">
    <div class="overflow-x-auto rounded-xl">
        <table class="w-full"><thead><tr class="border-b border-white/5"><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Donor</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Date</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Time</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Status</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Actions</th></tr></thead>
        <tbody class="divide-y divide-white/5">
        @forelse($appointments as $apt)
        <tr class="hover:bg-white/[0.02] transition-colors">
            <td class="px-4 py-3"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-gradient-to-br from-blood-500 to-orange-500 flex items-center justify-center text-white text-xs font-bold">{{ strtoupper(substr($apt->donor->user->name ?? 'D',0,2)) }}</div><span class="text-sm font-medium">{{ $apt->donor->user->name ?? 'Unknown' }}</span></div></td>
            <td class="px-4 py-3 text-sm">{{ $apt->appointment_date->format('M d, Y') }}</td>
            <td class="px-4 py-3 text-sm">{{ $apt->time_slot }}</td>
            <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $apt->status == 'completed' ? 'bg-emerald-500/10 text-emerald-400' : ($apt->status == 'confirmed' ? 'bg-blue-500/10 text-blue-400' : ($apt->status == 'cancelled' ? 'bg-blood-500/10 text-blood-400' : 'bg-amber-500/10 text-amber-400')) }}">{{ ucfirst($apt->status) }}</span></td>
            <td class="px-4 py-3">
                <div class="flex gap-2">
                @if($apt->status == 'pending')<form action="{{ route('hospital.appointments.confirm', $apt) }}" method="POST">@csrf<button class="px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20 transition-colors">Confirm</button></form>@endif
                @if($apt->status == 'confirmed')<form action="{{ route('hospital.appointments.complete', $apt) }}" method="POST">@csrf<button class="px-3 py-1.5 rounded-lg text-xs font-bold bg-blood-500/10 text-blood-400 hover:bg-blood-500/20 transition-colors">Complete</button></form>@endif
                </div>
            </td>
        </tr>
        @empty<tr><td colspan="5" class="text-center py-10 text-dark-500">No appointments</td></tr>@endforelse
        </tbody></table>
    </div>
    @if(method_exists($appointments, 'links'))<div class="mt-6 flex justify-center">{!! $appointments->links() !!}</div>@endif
</div>
@endsection
