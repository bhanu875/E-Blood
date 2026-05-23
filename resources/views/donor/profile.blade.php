@extends('layouts.app')
@section('title', 'Donor Profile')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">👤 Donor Profile</h1><p class="text-dark-400 text-sm mt-1">Complete your profile to receive matching donation requests</p></div>
    <div class="glass rounded-2xl p-8 animate-scale-in">
        <form method="POST" action="{{ route('donor.profile.update') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Blood Group *</label>
                    <select name="blood_group" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none" required>
                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                            <option value="{{ $bg }}" {{ ($donor->blood_group ?? '') == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                        @endforeach
                    </select>
                </div>
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Gender *</label>
                    <select name="gender" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none" required>
                        <option value="male" {{ ($donor->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ ($donor->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ ($donor->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
            </div>
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Address</label><input type="text" name="address" value="{{ $donor->address ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" placeholder="123 Main Street"></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">City</label><input type="text" name="city" value="{{ $donor->city ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all"></div>
                <div><label class="block text-xs font-medium text-dark-400 mb-1.5">State</label><input type="text" name="state" value="{{ $donor->state ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all"></div>
            </div>
            
            <input type="hidden" name="latitude" id="lat-input" value="{{ $donor->latitude ?? '' }}">
            <input type="hidden" name="longitude" id="lng-input" value="{{ $donor->longitude ?? '' }}">

            <div class="flex items-center gap-3 p-4 rounded-xl bg-blue-500/5 border border-blue-500/20">
                <button type="button" onclick="getCurrentLocation()" class="px-4 py-2 rounded-lg bg-blue-500 text-white text-xs font-bold hover:bg-blue-600 transition-all flex items-center gap-2">
                    <i class="fas fa-location-arrow"></i> Update My Location
                </button>
                <p class="text-[10px] text-dark-400">Used to match you with nearby emergency requests.</p>
            </div>
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Health Notes (Optional)</label><textarea name="health_notes" rows="3" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all resize-none">{{ $donor->health_notes ?? '' }}</textarea></div>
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
