@extends('layouts.app')
@section('title', 'Create Blood Request')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">🩸 Create Blood Request</h1></div>
    <div class="glass rounded-2xl p-8 animate-scale-in">
        <form method="POST" action="{{ route('receiver.requests.store') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Blood Group *</label>
                    <select name="blood_group" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none" required>
                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)<option value="{{ $bg }}">{{ $bg }}</option>@endforeach
                    </select></div>
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Units *</label><input type="number" name="units_needed" value="1" min="1" max="20" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Urgency *</label>
                    <select name="urgency" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none" required>
                        <option value="normal">Normal</option><option value="urgent">Urgent</option><option value="critical">Critical</option>
                    </select></div>
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Hospital</label>
                    <select name="hospital_id" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none">
                        <option value="">Any</option>@foreach($hospitals as $h)<option value="{{ $h->id }}">{{ $h->hospital_name }}</option>@endforeach
                    </select></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Patient Name</label><input type="text" name="patient_name" value="{{ old('patient_name') }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all"></div>
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Contact</label><input type="text" name="contact_number" value="{{ old('contact_number') }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all"></div>
            </div>
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Notes</label><textarea name="notes" rows="3" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all resize-none">{{ old('notes') }}</textarea></div>
            
            <input type="hidden" name="latitude" id="lat-input">
            <input type="hidden" name="longitude" id="lng-input">

            <div class="flex items-center gap-3 p-4 rounded-xl bg-blue-500/5 border border-blue-500/20">
                <button type="button" onclick="getCurrentLocation()" class="px-4 py-2 rounded-lg bg-blue-500 text-white text-xs font-bold hover:bg-blue-600 transition-all flex items-center gap-2">
                    <i class="fas fa-location-arrow"></i> Use My Location
                </button>
                <p class="text-[10px] text-dark-400">Helps us find hospitals and donors near your current position.</p>
            </div>
            <label class="flex items-center gap-3 p-4 rounded-xl bg-blood-500/5 border border-blood-500/20 cursor-pointer group hover:bg-blood-500/10 transition-all">
                <input type="checkbox" name="is_emergency" value="1" class="w-5 h-5 rounded bg-dark-900/50 border-blood-500 text-blood-500 focus:ring-blood-500">
                <div><p class="text-sm font-bold text-blood-400">🚨 Mark as Emergency</p><p class="text-xs text-dark-400">Triggers immediate alerts to all matching donors</p></div>
            </label>
            <button type="submit" class="w-full py-3.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-paper-plane mr-2"></i>Submit Request</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function getCurrentLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                document.getElementById('lat-input').value = position.coords.latitude;
                document.getElementById('lng-input').value = position.coords.longitude;
                alert('Location captured!');
            }, error => {
                alert('Error: ' + error.message);
            });
        }
    }
</script>
@endsection
