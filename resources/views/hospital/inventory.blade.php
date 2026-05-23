@extends('layouts.app')
@section('title', 'Blood Inventory')
@section('content')
<div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">🩸 Inventory Management</h1></div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="glass rounded-2xl p-6 animate-slide-up">
        <div class="flex items-center gap-3 mb-5"><div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center"><i class="fas fa-edit text-emerald-400"></i></div><h3 class="font-bold font-display">Update Stock</h3></div>
        <form method="POST" action="{{ route('hospital.inventory.update') }}" class="space-y-4">
            @csrf
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Blood Group</label>
                <select name="blood_group" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none" required>
                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)<option value="{{ $bg }}">{{ $bg }}</option>@endforeach
                </select></div>
            <div><label class="block text-xs font-medium text-dark-400 mb-1.5">Adjustment Units (e.g. +5 or -3)</label><input type="number" name="units_available" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" placeholder="Enter delta" required></div>
            <button type="submit" class="w-full py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-emerald-600 to-emerald-500 shadow-lg shadow-emerald-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-save mr-2"></i>Update</button>
        </form>
    </div>
    <div class="glass rounded-2xl p-6 animate-slide-up" style="animation-delay:100ms">
        <div class="flex items-center gap-3 mb-5"><div class="w-10 h-10 rounded-xl bg-blood-500/10 flex items-center justify-center"><i class="fas fa-vials text-blood-400"></i></div><h3 class="font-bold font-display">Current Stock</h3></div>
        <div class="grid grid-cols-4 gap-3">
            @foreach($stock as $group => $data)
            <div class="p-4 rounded-2xl bg-dark-900/50 border border-white/5 hover:border-blood-500/30 text-center transition-all card-hover">
                <p class="text-lg font-black text-blood-400">{{ $group }}</p>
                <p class="text-2xl font-black mt-1 {{ $data['available'] > 5 ? 'text-emerald-400' : ($data['available'] > 0 ? 'text-amber-400' : 'text-blood-500') }}">{{ $data['available'] }}</p>
                <p class="text-[10px] text-dark-500">available</p>
                @if($data['reserved'] > 0)<p class="text-[10px] text-amber-400">{{ $data['reserved'] }} reserved</p>@endif
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
