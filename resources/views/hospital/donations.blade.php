@extends('layouts.app')
@section('title', 'Donation Records')
@section('content')
<div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">📋 Donation Records</h1></div>
<div class="glass rounded-2xl p-6 animate-slide-up">
    <div class="overflow-x-auto rounded-xl">
        <table class="w-full"><thead><tr class="border-b border-white/5"><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Donor</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Blood</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Date</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">QR</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Expiry</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Status</th></tr></thead>
        <tbody class="divide-y divide-white/5">
        @forelse($donations as $d)
        <tr class="hover:bg-white/[0.02] transition-colors">
            <td class="px-4 py-3 text-sm font-medium">{{ $d->donor->user->name ?? 'N/A' }}</td>
            <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg bg-blood-500/10 text-blood-400 text-xs font-black">{{ $d->blood_group }}</span></td>
            <td class="px-4 py-3 text-sm">{{ $d->donation_date->format('M d, Y') }}</td>
            <td class="px-4 py-3"><code class="text-xs text-blue-400 bg-blue-500/10 px-2 py-1 rounded-md">{{ $d->qr_code }}</code></td>
            <td class="px-4 py-3 text-sm text-dark-300">{{ $d->expiry_date?->format('M d, Y') ?? 'N/A' }}</td>
            <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $d->status == 'completed' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-amber-500/10 text-amber-400' }}">{{ ucfirst($d->status) }}</span></td>
        </tr>
        @empty<tr><td colspan="6" class="text-center py-10 text-dark-500">No donations</td></tr>@endforelse
        </tbody></table>
    </div>
    @if(method_exists($donations, 'links'))<div class="mt-6 flex justify-center">{!! $donations->links() !!}</div>@endif
</div>
@endsection
