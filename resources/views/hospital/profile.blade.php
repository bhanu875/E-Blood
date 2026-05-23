@extends('layouts.app')
@section('title', 'Hospital Profile')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">🏨 Hospital Profile</h1></div>
    <div class="glass rounded-2xl p-8 animate-scale-in">
        <form method="POST" action="{{ route('hospital.profile.update') }}" class="space-y-5">
            @csrf
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Hospital Name *</label><input type="text" name="hospital_name" value="{{ $hospital->hospital_name ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">License Number</label><input type="text" name="license_number" value="{{ $hospital->license_number ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all"></div>
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Blood Bank?</label>
                    <select name="is_blood_bank" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none"><option value="0" {{ !($hospital->is_blood_bank ?? false)?'selected':'' }}>No</option><option value="1" {{ ($hospital->is_blood_bank ?? false)?'selected':'' }}>Yes</option></select></div>
            </div>
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Address *</label><input type="text" name="address" value="{{ $hospital->address ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">City *</label><input type="text" name="city" value="{{ $hospital->city ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required></div>
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">State *</label><input type="text" name="state" value="{{ $hospital->state ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required></div>
            </div>

            <input type="hidden" name="latitude" id="lat-input" value="{{ $hospital->latitude ?? '' }}">
            <input type="hidden" name="longitude" id="lng-input" value="{{ $hospital->longitude ?? '' }}">

            <div class="flex items-center gap-3 p-4 rounded-xl bg-blue-500/5 border border-blue-500/20">
                <button type="button" onclick="getCurrentLocation()" class="px-4 py-2 rounded-lg bg-blue-500 text-white text-xs font-bold hover:bg-blue-600 transition-all flex items-center gap-2">
                    <i class="fas fa-location-arrow"></i> Update My Location
                </button>
                <p class="text-[10px] text-dark-400">Used to show your hospital to nearby patients.</p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Contact</label><input type="text" name="contact_number" value="{{ $hospital->contact_number ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all"></div>
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Emergency</label><input type="text" name="emergency_number" value="{{ $hospital->emergency_number ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all"></div>
            </div>
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Operating Hours</label><textarea name="operating_hours" rows="2" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all resize-none">{{ $hospital->operating_hours ?? '' }}</textarea></div>
            <button type="submit" class="w-full py-3.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-save mr-2"></i>Save Profile</button>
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
                alert('Location updated! Please save your profile.');
            }, error => {
                alert('Error: ' + error.message);
            });
        }
    }
</script>
@endsection
