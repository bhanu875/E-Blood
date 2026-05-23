@extends('layouts.app')
@section('title', 'Donation History')
@section('content')
<div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">📋 Donation History</h1><p class="text-dark-400 text-sm mt-1">Track all your blood donations</p></div>
<div class="glass rounded-2xl p-6 animate-slide-up">
    @if(is_object($donations) && method_exists($donations, 'count') && $donations->count() > 0)
    <div class="overflow-x-auto rounded-xl">
        <table class="w-full">
            <thead><tr class="border-b border-white/5">
                <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase tracking-wider">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase tracking-wider">Hospital</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase tracking-wider">Blood</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase tracking-wider">Units</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase tracking-wider">QR Code</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase tracking-wider">Status</th>
            </tr></thead>
            <tbody class="divide-y divide-white/5">
            @foreach($donations as $d)
            <tr class="hover:bg-white/[0.02] transition-colors">
                <td class="px-4 py-3 text-sm">{{ $d->donation_date->format('M d, Y') }}</td>
                <td class="px-4 py-3 text-sm font-medium">{{ $d->hospital->hospital_name ?? 'N/A' }}</td>
                <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg bg-blood-500/10 text-blood-400 text-xs font-black">{{ $d->blood_group }}</span></td>
                <td class="px-4 py-3 text-sm font-semibold">{{ $d->units }}</td>
                <td class="px-4 py-3"><code class="text-xs text-blue-400 bg-blue-500/10 px-2 py-1 rounded-md">{{ $d->qr_code }}</code></td>
                <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $d->status == 'completed' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-amber-500/10 text-amber-400' }}">{{ ucfirst($d->status) }}</span></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @if(method_exists($donations, 'links'))<div class="mt-6 flex justify-center">{!! $donations->links() !!}</div>@endif
    @else
    <div class="text-center py-12"><div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-tint text-dark-600 text-2xl"></i></div><p class="text-dark-500">No donations recorded yet</p></div>
    @endif
</div>
@endsection
