@extends('layouts.app')
@section('title', 'Manage Blood Drives')
@section('content')
<div class="flex items-center justify-between mb-8 animate-fade-in">
    <div>
        <h1 class="text-3xl font-black font-display">🎪 Blood Drive Campaigns</h1>
        <p class="text-dark-400 text-sm mt-1">Monitor and schedule blood donation events across all hospitals</p>
    </div>
    <a href="{{ route('admin.campaigns.create') }}" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all">
        <i class="fas fa-plus mr-1.5"></i>Schedule New Drive
    </a>
</div>

<div class="glass rounded-2xl p-6 animate-slide-up">
    <div class="overflow-x-auto rounded-xl">
        <table class="w-full">
            <thead>
                <tr class="border-b border-white/5">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Campaign Title</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Hospital</th>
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
                    <p class="text-sm font-bold text-dark-100">{{ $camp->title }}</p>
                    <p class="text-[10px] text-dark-400 truncate max-w-[200px]">{{ $camp->location_address }}</p>
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded bg-blue-500/10 flex items-center justify-center text-[10px] text-blue-400"><i class="fas fa-hospital"></i></div>
                        <span class="text-xs font-medium text-dark-300">{{ $camp->hospital->hospital_name }}</span>
                    </div>
                </td>
                <td class="px-4 py-3 text-xs text-dark-300">
                    <div class="flex flex-col">
                        <span>{{ $camp->start_date->format('M d, Y') }}</span>
                        <span class="text-[10px] text-dark-500">to {{ $camp->end_date->format('M d, Y') }}</span>
                    </div>
                </td>
                <td class="px-4 py-3">
                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-dark-800 text-dark-300">{{ $camp->target_units }} units</span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <div class="flex -space-x-2">
                            @for($i=0; $i<min(3, $camp->participants_count); $i++)
                                <div class="w-6 h-6 rounded-full border-2 border-dark-900 bg-dark-800 flex items-center justify-center text-[8px] font-bold text-dark-400 uppercase">{{ chr(65 + $i) }}</div>
                            @endfor
                        </div>
                        <span class="text-xs font-bold text-blue-400">{{ $camp->participants_count }}</span>
                    </div>
                </td>
                <td class="px-4 py-3">
                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $camp->status == 'active' ? 'bg-emerald-500/10 text-emerald-400' : ($camp->status == 'upcoming' ? 'bg-amber-500/10 text-amber-400' : 'bg-dark-700 text-dark-400') }}">
                        {{ ucfirst($camp->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-12">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-campground text-dark-600 text-2xl"></i></div>
                    <p class="text-dark-500 font-medium">No blood drives scheduled yet</p>
                    <a href="{{ route('admin.campaigns.create') }}" class="text-blood-500 text-sm hover:underline mt-2 inline-block">Schedule your first drive</a>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($campaigns, 'links'))
        <div class="mt-6 flex justify-center">{!! $campaigns->links() !!}</div>
    @endif
</div>
@endsection
