@extends('layouts.app')
@section('title', 'Emergency')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="text-center mb-8 animate-fade-in">
        <div class="w-20 h-20 mx-auto mb-4 rounded-2xl bg-blood-500/10 border border-blood-500/20 flex items-center justify-center animate-pulse-slow">
            <i class="fas fa-exclamation-triangle text-blood-400 text-3xl"></i>
        </div>
        <h1 class="text-3xl font-black font-display text-blood-400">🚨 Emergency Blood Request</h1>
        <p class="text-dark-400 text-sm mt-2 max-w-md mx-auto">Submit an emergency request to immediately alert nearby eligible donors and hospitals.</p>
    </div>

    <div class="glass rounded-2xl p-8 border border-blood-500/20 animate-scale-in">
        @auth
        <form method="POST" action="{{ route('emergency.submit') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-dark-400 mb-1.5">Blood Group *</label>
                    <select name="blood_group" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-blood-500/20 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none" required>
                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                            <option value="{{ $bg }}">{{ $bg }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-dark-400 mb-1.5">Units Needed *</label>
                    <input type="number" name="units_needed" value="1" min="1" max="20" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-blood-500/20 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" required>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-dark-400 mb-1.5">Patient Name</label>
                <input type="text" name="patient_name" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" placeholder="Patient's full name">
            </div>
            <div>
                <input type="text" name="contact_number" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" placeholder="+91 9876543210">
            </div>
            
            <input type="hidden" name="latitude" id="lat-input">
            <input type="hidden" name="longitude" id="lng-input">
            
            <div class="flex items-center gap-3 p-4 rounded-xl bg-blue-500/5 border border-blue-500/20">
                <button type="button" onclick="getCurrentLocation()" class="px-4 py-2 rounded-lg bg-blue-500 text-white text-xs font-bold hover:bg-blue-600 transition-all flex items-center gap-2">
                    <i class="fas fa-location-arrow"></i> Use My Current Location
                </button>
                <p class="text-[10px] text-dark-400">Required to find matching donors near you.</p>
            </div>

            <input type="hidden" name="urgency" value="critical">
            <div>
                <label class="block text-xs font-medium text-dark-400 mb-1.5">Additional Notes</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all resize-none" placeholder="Any additional details..."></textarea>
            </div>
            <button type="submit" onclick="return confirm('⚠️ This will send emergency alerts to ALL matching donors in your area. Continue?')" class="w-full py-4 rounded-xl text-base font-bold text-white bg-gradient-to-r from-blood-700 to-blood-500 shadow-2xl shadow-blood-500/30 hover:shadow-blood-500/50 transition-all duration-300 hover:-translate-y-1 animate-glow">
                <i class="fas fa-exclamation-triangle mr-2 animate-pulse"></i>DISPATCH EMERGENCY ALERT
            </button>
        </form>
        @else
        <div class="text-center py-10">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-amber-500/10 flex items-center justify-center"><i class="fas fa-lock text-amber-400 text-2xl"></i></div>
            <p class="text-dark-300 mb-4">Please log in to submit an emergency request.</p>
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25"><i class="fas fa-sign-in-alt"></i>Log In</a>
        </div>
        @endauth
    </div>
</div>
@section('scripts')
<script>
    function getCurrentLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                document.getElementById('lat-input').value = position.coords.latitude;
                document.getElementById('lng-input').value = position.coords.longitude;
                alert('Location captured successfully!');
            }, error => {
                alert('Error capturing location: ' + error.message);
            });
        } else {
            alert('Geolocation is not supported by your browser.');
        }
    }
</script>
@endsection
