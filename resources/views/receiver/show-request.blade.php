@extends('layouts.app')
@section('title', 'Request Details')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">📋 Request #{{ $bloodRequest->id }}</h1></div>
    <div class="glass rounded-2xl p-8 animate-scale-in">
        <div class="grid grid-cols-2 gap-6">
            <div class="space-y-4">
                <div><p class="text-xs text-dark-400">Blood Group</p><span class="inline-flex px-3 py-1.5 rounded-xl bg-blood-500/10 text-blood-400 text-lg font-black mt-1">{{ $bloodRequest->blood_group }}</span></div>
                <div><p class="text-xs text-dark-400">Units Needed</p><p class="text-lg font-bold">{{ $bloodRequest->units_needed }}</p></div>
                <div><p class="text-xs text-dark-400">Urgency</p><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $bloodRequest->urgency == 'critical' ? 'bg-blood-500/10 text-blood-400' : 'bg-amber-500/10 text-amber-400' }}">{{ ucfirst($bloodRequest->urgency) }}</span></div>
                <div><p class="text-xs text-dark-400">Status</p><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $bloodRequest->status == 'fulfilled' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-amber-500/10 text-amber-400' }}">{{ ucfirst($bloodRequest->status) }}</span></div>
            </div>
            <div class="space-y-4">
                <div><p class="text-xs text-dark-400">Patient</p><p class="text-sm font-medium">{{ $bloodRequest->patient_name ?? 'N/A' }}</p></div>
                <div><p class="text-xs text-dark-400">Hospital</p><p class="text-sm font-medium">{{ $bloodRequest->hospital->hospital_name ?? 'Any' }}</p></div>
                <div><p class="text-xs text-dark-400">Contact</p><p class="text-sm font-medium">{{ $bloodRequest->contact_number ?? 'N/A' }}</p></div>
                <div><p class="text-xs text-dark-400">Created</p><p class="text-sm font-medium">{{ $bloodRequest->created_at->format('M d, Y H:i') }}</p></div>
            </div>
        </div>
        @if($bloodRequest->notes)<div class="mt-6 p-4 rounded-xl bg-dark-900/30 border border-white/5"><p class="text-xs text-dark-400 mb-1">Notes</p><p class="text-sm text-dark-200">{{ $bloodRequest->notes }}</p></div>@endif
    </div>
</div>
@endsection
