@extends('layouts.app')
@section('title', 'Create Campaign')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">🎪 Organize Blood Drive</h1></div>
    <div class="glass rounded-2xl p-8 animate-scale-in">
        <form method="POST" action="{{ route('hospital.campaigns.store') }}" class="space-y-5">
            @csrf
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Campaign Title *</label><input type="text" name="title" value="{{ old('title') }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" placeholder="e.g. Summer Blood Drive 2026" required></div>
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Description *</label><textarea name="description" rows="4" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all resize-none" placeholder="Details about the event, what donors should bring, etc." required>{{ old('description') }}</textarea></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Start Date *</label><input type="datetime-local" name="start_date" value="{{ old('start_date') }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required></div>
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">End Date *</label><input type="datetime-local" name="end_date" value="{{ old('end_date') }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required></div>
            </div>
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Location / Address *</label><input type="text" name="location_address" value="{{ old('location_address', auth()->user()->hospital->address ?? '') }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required></div>
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Target Units Goal *</label><input type="number" name="target_units" value="{{ old('target_units', 100) }}" min="1" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required></div>
            <button type="submit" class="w-full py-3.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-bullhorn mr-2"></i>Publish Campaign</button>
        </form>
    </div>
</div>
@endsection
