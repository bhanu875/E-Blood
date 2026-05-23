@extends('layouts.app')
@section('title', 'Manage Campaigns')
@section('content')
<div class="flex items-center justify-between mb-8 animate-fade-in">
    <div><h1 class="text-3xl font-black font-display">🎪 Campaigns</h1><p class="text-dark-400 text-sm mt-1">Manage your hospital's blood drives</p></div>
    <a href="{{ route('hospital.campaigns.create') }}" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-plus mr-1.5"></i>Create Drive</a>
</div>

<div class="glass rounded-2xl p-6 animate-slide-up">
    <div class="overflow-x-auto rounded-xl">
        <table class="w-full">
            <thead>
                <tr class="border-b border-white/5">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Campaign Title</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Dates</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Goal</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Participants</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
            @forelse($campaigns as $camp)
            <tr class="hover:bg-white/[0.02] transition-colors">
                <td class="px-4 py-3">
                    <p class="text-sm font-bold">{{ $camp->title }}</p>
                    <p class="text-xs text-dark-400 truncate max-w-[250px]">{{ $camp->location_address }}</p>
                </td>
                <td class="px-4 py-3 text-sm text-dark-300">{{ $camp->start_date->format('M d') }} - {{ $camp->end_date->format('M d') }}</td>
                <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-dark-800 text-dark-300">{{ $camp->target_units }} units</span></td>
                <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-500/10 text-blue-400"><i class="fas fa-users mr-1"></i>{{ $camp->participants_count }} joined</span></td>
                <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $camp->status == 'active' ? 'bg-emerald-500/10 text-emerald-400' : ($camp->status == 'upcoming' ? 'bg-amber-500/10 text-amber-400' : 'bg-dark-700 text-dark-400') }}">{{ ucfirst($camp->status) }}</span></td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-10 text-dark-500">No campaigns created yet</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($campaigns, 'links'))<div class="mt-6 flex justify-center">{!! $campaigns->links() !!}</div>@endif
</div>
@endsection
