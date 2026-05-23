@extends('layouts.app')
@section('title', 'Hospital Dashboard')
@section('content')
<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-8 animate-fade-in">
    <div>
        <h1 class="text-3xl font-black font-display">🏥 {{ $hospital->hospital_name }}</h1>
        <p class="text-dark-400 text-sm mt-1">{{ $hospital->city }}, {{ $hospital->state }} • {{ $hospital->is_blood_bank ? '🩸 Blood Bank' : 'Hospital' }}</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('hospital.profile') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-dark-300 bg-white/5 border border-white/10 hover:bg-white/10 transition-all"><i class="fas fa-cog mr-1.5"></i>Settings</a>
        <a href="{{ route('hospital.inventory') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-vials mr-1.5"></i>Manage Stock</a>
    </div>
</div>

<!-- Blood Inventory Canvas Chart -->
<div class="glass rounded-2xl p-6 mb-8 animate-slide-up">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 rounded-xl bg-blood-500/10 flex items-center justify-center"><i class="fas fa-vials text-blood-400"></i></div>
        <div><h3 class="font-bold font-display">Blood Inventory</h3><p class="text-xs text-dark-400">Real-time stock levels</p></div>
    </div>
    <div class="mb-6"><canvas id="stock-chart" height="120"></canvas></div>
    <div class="grid grid-cols-4 md:grid-cols-8 gap-3">
        @foreach($stock as $group => $data)
        <div class="group p-4 rounded-2xl bg-dark-900/50 border border-white/5 hover:border-blood-500/30 text-center transition-all duration-300 card-hover cursor-pointer" onclick="updateStockModal('{{ $group }}', {{ $data['available'] }})">
            <p class="text-lg font-black font-display text-blood-400 group-hover:text-blood-300">{{ $group }}</p>
            <p class="text-2xl font-black mt-1 {{ $data['available'] > 5 ? 'text-emerald-400' : ($data['available'] > 0 ? 'text-amber-400' : 'text-blood-500') }}">{{ $data['available'] }}</p>
            <p class="text-[10px] text-dark-500 mt-0.5">units</p>
            @if($data['reserved'] > 0)
            <p class="text-[10px] text-amber-400 mt-0.5">{{ $data['reserved'] }} reserved</p>
            @endif
        </div>
        @endforeach
    </div>
</div>

<!-- Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Upcoming Appointments -->
    <div class="glass rounded-2xl p-6 card-hover animate-slide-up">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center"><i class="fas fa-calendar text-blue-400"></i></div>
                <h3 class="font-bold font-display">Appointments</h3>
            </div>
            <a href="{{ route('hospital.appointments') }}" class="text-xs text-dark-400 hover:text-blood-400 font-medium">View All →</a>
        </div>
        <div class="space-y-3">
        @forelse($upcomingAppointments as $apt)
            <div class="flex items-center gap-4 p-3 rounded-xl bg-dark-900/30 border border-white/5 hover:border-white/10 transition-all">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">{{ strtoupper(substr($apt->donor->user->name ?? 'D',0,2)) }}</div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold truncate">{{ $apt->donor->user->name ?? 'Donor' }}</p>
                    <p class="text-xs text-dark-400">{{ $apt->appointment_date->format('M d') }} at {{ $apt->time_slot }}</p>
                </div>
                <div class="flex gap-2">
                @if($apt->status == 'pending')
                    <form action="{{ route('hospital.appointments.confirm', $apt) }}" method="POST">@csrf
                        <button class="px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20 transition-colors">Confirm</button>
                    </form>
                @elseif($apt->status == 'confirmed')
                    <form action="{{ route('hospital.appointments.complete', $apt) }}" method="POST">@csrf
                        <button class="px-3 py-1.5 rounded-lg text-xs font-bold bg-blood-500/10 text-blood-400 hover:bg-blood-500/20 transition-colors">Complete</button>
                    </form>
                @endif
                </div>
            </div>
        @empty
            <div class="text-center py-8"><div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-calendar text-dark-600 text-xl"></i></div><p class="text-sm text-dark-500">No upcoming appointments</p></div>
        @endforelse
        </div>
    </div>

    <!-- Pending Requests -->
    <div class="glass rounded-2xl p-6 card-hover animate-slide-up" style="animation-delay:100ms">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center"><i class="fas fa-bell text-amber-400"></i></div>
                <h3 class="font-bold font-display">Pending Requests</h3>
            </div>
            <a href="{{ route('hospital.requests') }}" class="text-xs text-dark-400 hover:text-blood-400 font-medium">View All →</a>
        </div>
        <div class="space-y-3">
        @forelse($pendingRequests as $req)
            <div class="flex items-center gap-4 p-3 rounded-xl {{ $req->is_emergency ? 'bg-blood-500/5 border border-blood-500/20' : 'bg-dark-900/30 border border-white/5' }} transition-all">
                <div class="w-12 h-12 rounded-xl bg-blood-500/10 border border-blood-500/20 flex items-center justify-center"><span class="text-sm font-black text-blood-400">{{ $req->blood_group }}</span></div>
                <div class="flex-1">
                    <p class="text-sm font-semibold">{{ $req->units_needed }} unit(s) • {{ $req->patient_name ?? 'Patient' }}</p>
                    <p class="text-xs text-dark-400">{{ $req->created_at->diffForHumans() }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $req->urgency == 'critical' ? 'bg-blood-500/10 text-blood-400' : 'bg-amber-500/10 text-amber-400' }}">{{ ucfirst($req->urgency) }}</span>
            </div>
        @empty
            <div class="text-center py-8"><div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-check-circle text-emerald-500/30 text-xl"></i></div><p class="text-sm text-dark-500">No pending requests</p></div>
        @endforelse
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
// Blood Stock Bar Chart on Canvas
const stockCanvas = document.getElementById('stock-chart');
const sctx = stockCanvas.getContext('2d');
const stockData = @json(collect($stock)->map(fn($d,$g) => ['group'=>$g,'units'=>$d['available']])->values());

function drawStockChart() {
    const w = stockCanvas.width = stockCanvas.parentElement.offsetWidth;
    const h = stockCanvas.height = 140;
    const padding = 40;
    const barWidth = (w - padding * 2) / stockData.length - 12;
    const maxUnits = Math.max(...stockData.map(d => d.units), 10);

    sctx.clearRect(0, 0, w, h);

    // Grid lines
    for (let i = 0; i <= 4; i++) {
        const y = padding + (h - padding * 2) * (1 - i / 4);
        sctx.beginPath();
        sctx.strokeStyle = 'rgba(255,255,255,0.03)';
        sctx.moveTo(padding, y);
        sctx.lineTo(w - padding, y);
        sctx.stroke();
    }

    stockData.forEach((d, i) => {
        const x = padding + i * ((w - padding * 2) / stockData.length) + 6;
        const barH = (d.units / maxUnits) * (h - padding * 2);
        const y = h - padding - barH;

        // Bar gradient
        const grad = sctx.createLinearGradient(x, y, x, h - padding);
        if (d.units > 5) { grad.addColorStop(0, '#22c55e'); grad.addColorStop(1, '#059669'); }
        else if (d.units > 0) { grad.addColorStop(0, '#f59e0b'); grad.addColorStop(1, '#d97706'); }
        else { grad.addColorStop(0, '#ef4444'); grad.addColorStop(1, '#dc2626'); }

        sctx.fillStyle = grad;
        sctx.beginPath();
        sctx.roundRect(x, y, barWidth, barH, [6, 6, 0, 0]);
        sctx.fill();

        // Label
        sctx.fillStyle = '#94a3b8';
        sctx.font = '11px Inter';
        sctx.textAlign = 'center';
        sctx.fillText(d.group, x + barWidth / 2, h - 10);

        // Value
        sctx.fillStyle = '#e2e8f0';
        sctx.font = 'bold 12px Inter';
        sctx.fillText(d.units, x + barWidth / 2, y - 8);
    });
}
drawStockChart();
window.addEventListener('resize', drawStockChart);
</script>
@endsection
