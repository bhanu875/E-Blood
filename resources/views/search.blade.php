@extends('layouts.app')
@section('title', 'Search Blood')
@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map { height: 400px; width: 100%; border-radius: 1rem; z-index: 10; }
    .leaflet-container { background: #0f172a; font-family: 'Inter', sans-serif; }
    .leaflet-popup-content-wrapper { background: #1e293b; color: #f1f5f9; border-radius: 0.75rem; border: 1px solid rgba(255,255,255,0.1); }
    .leaflet-popup-tip { background: #1e293b; border: 1px solid rgba(255,255,255,0.1); }
</style>
@endsection
@section('content')
<div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">🔍 Search Blood Availability</h1><p class="text-dark-400 text-sm mt-1">Find matching donors and hospital stock</p></div>

<!-- Search Form -->
<div class="glass rounded-2xl p-6 mb-8 animate-slide-up">
    <form method="GET" action="{{ route('search') }}" class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-medium text-dark-400 mb-1.5">Blood Group</label>
            <select name="blood_group" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none" required>
                <option value="">Select Blood Group</option>
                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                    <option value="{{ $bg }}" {{ ($bloodGroup ?? '')==$bg?'selected':'' }}>{{ $bg }}</option>
                @endforeach
            </select>
        </div>
        <input type="hidden" name="latitude" id="lat-input" value="{{ request('latitude') }}">
        <input type="hidden" name="longitude" id="lng-input" value="{{ request('longitude') }}">
        
        <div class="w-32">
            <label class="block text-xs font-medium text-dark-400 mb-1.5">Radius (km)</label>
            <input type="number" name="radius" id="radius-input" value="{{ request('radius', 50) }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all">
        </div>
        <button type="button" onclick="getCurrentLocation()" class="px-4 py-3 rounded-xl bg-dark-800 text-blue-400 hover:bg-dark-700 transition-colors" title="Use My Location"><i class="fas fa-location-arrow"></i></button>
        <button type="submit" class="px-6 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-search mr-2"></i>Search</button>
    </form>
</div>

@if($bloodGroup)
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Map View -->
    <div class="glass rounded-2xl p-2 animate-slide-up lg:col-span-2">
        <div id="map"></div>
    </div>

    <!-- Matching Donors -->
    <div class="glass rounded-2xl p-6 animate-slide-up">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center"><i class="fas fa-users text-emerald-400"></i></div>
            <div><h3 class="font-bold font-display">Available Donors</h3><p class="text-xs text-dark-400">{{ is_countable($donors) ? count($donors) : 0 }} found for {{ $bloodGroup }}</p></div>
        </div>
        <div class="space-y-3 max-h-[500px] overflow-y-auto" style="scrollbar-width:thin;">
        @forelse($donors as $d)
            <div class="flex items-center gap-4 p-4 rounded-xl bg-dark-900/30 border border-white/5 hover:border-emerald-500/20 transition-all card-hover cursor-pointer" onclick="focusOnMap({{ $d->latitude ?? 0 }}, {{ $d->longitude ?? 0 }})">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blood-500 to-orange-500 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">{{ strtoupper(substr($d->user->name,0,2)) }}</div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold truncate">{{ $d->user->name }}</p>
                    <p class="text-xs text-dark-400">{{ $d->city ?? 'Unknown' }} • {{ $d->total_donations }} donations</p>
                    @if(isset($d->distance))<p class="text-xs text-blue-400 mt-0.5"><i class="fas fa-map-marker-alt mr-1"></i>{{ round($d->distance,1) }} km away</p>@endif
                </div>
                <div class="text-right">
                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-500/10 text-emerald-400">Score: {{ $d->match_score }}</span>
                    <p class="text-[10px] text-dark-400 mt-1">{{ $d->isEligible() ? '✅ Eligible' : '⏳ Cooldown' }}</p>
                </div>
            </div>
        @empty
            <div class="text-center py-10"><div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-search text-dark-600 text-2xl"></i></div><p class="text-dark-500">No donors found</p></div>
        @endforelse
        </div>
    </div>

    <!-- Hospital Stock -->
    <div class="glass rounded-2xl p-6 animate-slide-up" style="animation-delay:100ms">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center"><i class="fas fa-hospital text-blue-400"></i></div>
            <div><h3 class="font-bold font-display">Hospital Stock</h3><p class="text-xs text-dark-400">{{ count($hospitals) }} hospitals with {{ $bloodGroup }}</p></div>
        </div>
        <div class="space-y-3 max-h-[500px] overflow-y-auto" style="scrollbar-width:thin;">
        @forelse($hospitals as $h)
            <div class="flex items-center gap-4 p-4 rounded-xl bg-dark-900/30 border border-white/5 hover:border-blue-500/20 transition-all card-hover cursor-pointer" onclick="focusOnMap({{ $h['latitude'] ?? 0 }}, {{ $h['longitude'] ?? 0 }})">
                <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center flex-shrink-0"><i class="fas fa-hospital text-blue-400 text-lg"></i></div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold truncate">{{ $h['hospital_name'] }}</p>
                    <p class="text-xs text-dark-400">{{ $h['address'] }}, {{ $h['city'] }}</p>
                    @if(isset($h['distance']))<p class="text-xs text-blue-400 mt-0.5"><i class="fas fa-map-marker-alt mr-1"></i>{{ round($h['distance'],1) }} km</p>@endif
                </div>
                <div class="text-right">
                    <p class="text-2xl font-black text-emerald-400">{{ $h['units_available'] }}</p>
                    <p class="text-[10px] text-dark-400">units</p>
                </div>
            </div>
        @empty
            <div class="text-center py-10"><div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-hospital text-dark-600 text-2xl"></i></div><p class="text-dark-500">No stock found</p></div>
        @endforelse
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    function getCurrentLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                document.getElementById('lat-input').value = position.coords.latitude;
                document.getElementById('lng-input').value = position.coords.longitude;
                // Auto-submit after getting location
                document.querySelector('form').submit();
            });
        }
    }

    @if($bloodGroup)
    let map;
    document.addEventListener('DOMContentLoaded', function() {
        const centerLat = {{ request('latitude', 0) ?: (count($hospitals) > 0 ? $hospitals[0]['latitude'] : 0) }};
        const centerLng = {{ request('longitude', 0) ?: (count($hospitals) > 0 ? $hospitals[0]['longitude'] : 0) }};
        
        map = L.map('map').setView([centerLat, centerLng], 12);
        
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            subdomains: 'abcd',
            maxZoom: 19
        }).addTo(map);

        // Add Search Circle
        if ({{ request('latitude', 'false') }} && {{ request('longitude', 'false') }}) {
            L.circle([{{ request('latitude') }}, {{ request('longitude') }}], {
                color: '#3b82f6',
                fillColor: '#3b82f6',
                fillOpacity: 0.1,
                radius: {{ request('radius', 50) }} * 1000
            }).addTo(map);
            
            L.marker([{{ request('latitude') }}, {{ request('longitude') }}]).addTo(map)
                .bindPopup('<b>Search Center</b>');
        }

        // Add Hospitals
        const hospitals = @json($hospitals);
        const hospitalIcon = L.divIcon({
            html: '<div class="w-8 h-8 rounded-full bg-blue-500 text-white flex items-center justify-center shadow-lg border-2 border-white"><i class="fas fa-hospital"></i></div>',
            className: '',
            iconSize: [32, 32],
            iconAnchor: [16, 16]
        });
        
        hospitals.forEach(h => {
            if (h.latitude && h.longitude) {
                L.marker([h.latitude, h.longitude], {icon: hospitalIcon}).addTo(map)
                    .bindPopup(`<b>${h.hospital_name}</b><br>${h.units_available} units of {{ $bloodGroup }}<br>${h.contact_number || ''}`);
            }
        });

        // Add Donors
        const donors = @json($donors);
        const donorIcon = L.divIcon({
            html: '<div class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center shadow-lg border-2 border-white"><i class="fas fa-user"></i></div>',
            className: '',
            iconSize: [24, 24],
            iconAnchor: [12, 12]
        });

        donors.forEach(d => {
            if (d.latitude && d.longitude) {
                L.marker([d.latitude, d.longitude], {icon: donorIcon}).addTo(map)
                    .bindPopup(`<b>${d.user.name}</b><br>Score: ${d.match_score}<br>${d.city}`);
            }
        });
    });

    window.focusOnMap = function(lat, lng) {
        if(lat && lng && map) {
            map.flyTo([lat, lng], 15);
        }
    };
    @endif
</script>
@endsection
