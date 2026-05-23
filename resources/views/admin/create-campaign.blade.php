@extends('layouts.app')
@section('title', 'Schedule Blood Drive')
@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-8 animate-fade-in text-center">
        <h1 class="text-3xl font-black font-display">🗓️ Schedule Blood Drive</h1>
        <p class="text-dark-400 text-sm mt-1">Organize a new blood collection event and assign it to a hospital</p>
    </div>

    <div class="glass rounded-2xl p-8 animate-scale-in">
        <form method="POST" action="{{ route('admin.campaigns.store') }}" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-dark-400 mb-1.5 uppercase tracking-wider">Campaign Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. City Central Blood Drive 2024" 
                        class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-dark-400 mb-1.5 uppercase tracking-wider">Assigned Hospital</label>
                    <select name="hospital_id" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none" required>
                        <option value="">Select a hospital to host the drive</option>
                        @foreach($hospitals as $h)
                            <option value="{{ $h->id }}" {{ old('hospital_id') == $h->id ? 'selected' : '' }}>{{ $h->hospital_name }} ({{ $h->city }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-dark-400 mb-1.5 uppercase tracking-wider">Start Date & Time</label>
                    <input type="datetime-local" name="start_date" value="{{ old('start_date') }}" 
                        class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required>
                </div>

                <div>
                    <label class="block text-xs font-medium text-dark-400 mb-1.5 uppercase tracking-wider">End Date & Time</label>
                    <input type="datetime-local" name="end_date" value="{{ old('end_date') }}" 
                        class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-dark-400 mb-1.5 uppercase tracking-wider">Event Location</label>
                    <input type="text" name="location_address" value="{{ old('location_address') }}" placeholder="Full address of the blood drive" 
                        class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required>
                </div>

                <div>
                    <label class="block text-xs font-medium text-dark-400 mb-1.5 uppercase tracking-wider">Target Units (Goal)</label>
                    <input type="number" name="target_units" value="{{ old('target_units', 100) }}" min="1" 
                        class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-dark-400 mb-1.5 uppercase tracking-wider">Description & Instructions</label>
                <textarea name="description" rows="4" placeholder="Describe the drive, requirements for donors, etc." 
                    class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all resize-none" required>{{ old('description') }}</textarea>
            </div>

            <div class="flex items-center gap-4 pt-4">
                <a href="{{ route('admin.campaigns') }}" class="flex-1 py-3.5 rounded-xl text-sm font-bold text-dark-300 bg-white/5 border border-white/10 text-center hover:bg-white/10 transition-all">Cancel</a>
                <button type="submit" class="flex-[2] py-3.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all">
                    <i class="fas fa-calendar-check mr-2"></i>Schedule Campaign
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
