@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-8 animate-fade-in">
    <div><h1 class="text-3xl font-black font-display">⚙️ Admin Dashboard</h1><p class="text-dark-400 text-sm mt-1">System overview and management</p></div>
    <div class="flex gap-3">
        <a href="{{ route('admin.campaigns') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-blood-100 bg-blood-500/20 border border-blood-500/30 hover:bg-blood-500/30 transition-all"><i class="fas fa-campground mr-1.5"></i>Blood Drives</a>
        <a href="{{ route('admin.users') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-dark-300 bg-white/5 border border-white/10 hover:bg-white/10 transition-all"><i class="fas fa-users mr-1.5"></i>Users</a>
        <a href="{{ route('admin.leaderboard') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-amber-600 to-amber-500 shadow-lg shadow-amber-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-trophy mr-1.5"></i>Leaderboard</a>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php $adminStats = [
        ['icon'=>'fa-users','color'=>'from-blue-500 to-cyan-500','val'=>$stats['total_users'],'label'=>'Total Users'],
        ['icon'=>'fa-tint','color'=>'from-blood-500 to-rose-600','val'=>$stats['total_donors'],'label'=>'Donors'],
        ['icon'=>'fa-hospital','color'=>'from-purple-500 to-violet-600','val'=>$stats['total_hospitals'],'label'=>'Hospitals'],
        ['icon'=>'fa-clipboard-list','color'=>'from-amber-500 to-orange-500','val'=>$stats['total_requests'],'label'=>'Total Requests'],
        ['icon'=>'fa-check-circle','color'=>'from-emerald-500 to-green-600','val'=>$stats['fulfilled_requests'],'label'=>'Fulfilled'],
        ['icon'=>'fa-exclamation-triangle','color'=>'from-blood-500 to-red-600','val'=>$stats['emergency_requests'],'label'=>'Emergencies'],
        ['icon'=>'fa-hand-holding-heart','color'=>'from-pink-500 to-rose-500','val'=>$stats['total_donations'],'label'=>'Donations'],
        ['icon'=>'fa-clock','color'=>'from-slate-500 to-slate-600','val'=>$stats['pending_requests'],'label'=>'Pending'],
    ]; @endphp
    @foreach($adminStats as $s)
    <div class="glass-light rounded-2xl p-4 card-hover animate-slide-up" style="animation-delay:{{ $loop->index * 50 }}ms">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $s['color'] }} flex items-center justify-center shadow-md"><i class="fas {{ $s['icon'] }} text-white text-sm"></i></div>
            <div><p class="text-2xl font-black stat-counter" data-target="{{ $s['val'] }}">0</p><p class="text-[11px] text-dark-400">{{ $s['label'] }}</p></div>
        </div>
    </div>
    @endforeach
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Blood Group Distribution Chart -->
    <div class="glass rounded-2xl p-6 animate-slide-up">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-blood-500/10 flex items-center justify-center"><i class="fas fa-chart-pie text-blood-400"></i></div>
            <h3 class="font-bold font-display">Blood Group Distribution</h3>
        </div>
        <canvas id="pie-chart" height="220"></canvas>
    </div>

    <!-- Activity Chart -->
    <div class="glass rounded-2xl p-6 animate-slide-up" style="animation-delay:100ms">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center"><i class="fas fa-chart-line text-emerald-400"></i></div>
            <h3 class="font-bold font-display">Blood Group Counts</h3>
        </div>
        <canvas id="bar-chart" height="220"></canvas>
    </div>
</div>

<!-- Recent Activity Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="glass rounded-2xl p-6 card-hover animate-slide-up">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-amber-500/10 flex items-center justify-center"><i class="fas fa-clock text-amber-400"></i></div><h3 class="font-bold font-display">Recent Requests</h3></div>
            <a href="{{ route('admin.requests') }}" class="text-xs text-dark-400 hover:text-blood-400 font-medium">View All →</a>
        </div>
        <div class="space-y-2">
        @forelse($recentRequests->take(6) as $req)
            <div class="flex items-center gap-3 p-2.5 rounded-xl bg-dark-900/30 border border-white/5">
                <div class="w-10 h-10 rounded-xl bg-blood-500/10 flex items-center justify-center flex-shrink-0"><span class="text-xs font-black text-blood-400">{{ $req->blood_group }}</span></div>
                <div class="flex-1 min-w-0"><p class="text-sm font-medium truncate">{{ $req->user->name }}</p><p class="text-xs text-dark-400">{{ $req->created_at->diffForHumans() }}</p></div>
                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ $req->status=='fulfilled'?'bg-emerald-500/10 text-emerald-400':($req->status=='pending'?'bg-amber-500/10 text-amber-400':'bg-dark-700 text-dark-400') }}">{{ ucfirst($req->status) }}</span>
            </div>
        @empty
            <p class="text-center text-dark-500 text-sm py-4">No requests</p>
        @endforelse
        </div>
    </div>
    <div class="glass rounded-2xl p-6 card-hover animate-slide-up" style="animation-delay:100ms">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3"><div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center"><i class="fas fa-user-plus text-emerald-400"></i></div><h3 class="font-bold font-display">Recent Donors</h3></div>
            <a href="{{ route('admin.users') }}?role=donor" class="text-xs text-dark-400 hover:text-blood-400 font-medium">View All →</a>
        </div>
        <div class="space-y-2">
        @forelse($recentDonors->take(6) as $d)
            <div class="flex items-center gap-3 p-2.5 rounded-xl bg-dark-900/30 border border-white/5">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blood-500 to-orange-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">{{ strtoupper(substr($d->user->name,0,2)) }}</div>
                <div class="flex-1 min-w-0"><p class="text-sm font-medium truncate">{{ $d->user->name }}</p><p class="text-xs text-dark-400">{{ $d->city ?? '?' }} • {{ $d->total_donations }} donations</p></div>
                <span class="px-2 py-0.5 rounded-md text-xs font-black text-blood-400">{{ $d->blood_group }}</span>
            </div>
        @empty
            <p class="text-center text-dark-500 text-sm py-4">No donors</p>
        @endforelse
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
const bgData = @json($bloodGroupStats);
const labels = Object.keys(bgData);
const values = Object.values(bgData);
const colors = ['#ef4444','#f97316','#f59e0b','#22c55e','#06b6d4','#3b82f6','#8b5cf6','#ec4899'];

// Pie Chart
const pieCanvas = document.getElementById('pie-chart');
const pctx = pieCanvas.getContext('2d');
function drawPie() {
    const w = pieCanvas.width = pieCanvas.parentElement.offsetWidth - 48;
    const h = pieCanvas.height = 220;
    const cx = w * 0.35, cy = h / 2, r = Math.min(cx, cy) - 20;
    const total = values.reduce((a,b) => a+b, 0);
    let startAngle = -Math.PI / 2;
    pctx.clearRect(0, 0, w, h);

    values.forEach((val, i) => {
        const sliceAngle = (val / total) * Math.PI * 2;
        pctx.beginPath();
        pctx.moveTo(cx, cy);
        pctx.arc(cx, cy, r, startAngle, startAngle + sliceAngle);
        pctx.fillStyle = colors[i];
        pctx.fill();
        // Inner circle for donut
        pctx.beginPath();
        pctx.arc(cx, cy, r * 0.55, 0, Math.PI * 2);
        pctx.fillStyle = '#0f172a';
        pctx.fill();
        startAngle += sliceAngle;
    });

    // Center text
    pctx.fillStyle = '#f0f4ff';
    pctx.font = 'bold 24px Inter';
    pctx.textAlign = 'center';
    pctx.fillText(total, cx, cy + 8);
    pctx.fillStyle = '#64748b';
    pctx.font = '11px Inter';
    pctx.fillText('Total', cx, cy - 12);

    // Legend
    const legendX = w * 0.65;
    labels.forEach((label, i) => {
        const y = 20 + i * 25;
        pctx.fillStyle = colors[i];
        pctx.beginPath();
        pctx.roundRect(legendX, y, 12, 12, 3);
        pctx.fill();
        pctx.fillStyle = '#cbd5e1';
        pctx.font = '12px Inter';
        pctx.textAlign = 'left';
        pctx.fillText(`${label}  (${values[i]})`, legendX + 20, y + 10);
    });
}
drawPie();

// Bar Chart
const barCanvas = document.getElementById('bar-chart');
const bctx = barCanvas.getContext('2d');
function drawBar() {
    const w = barCanvas.width = barCanvas.parentElement.offsetWidth - 48;
    const h = barCanvas.height = 220;
    const pad = 50;
    const maxVal = Math.max(...values, 5);
    const barW = (w - pad * 2) / labels.length - 8;

    bctx.clearRect(0, 0, w, h);

    // Grid
    for (let i = 0; i <= 4; i++) {
        const y = pad + (h - pad * 2) * (1 - i / 4);
        bctx.beginPath(); bctx.strokeStyle = 'rgba(255,255,255,0.04)';
        bctx.moveTo(pad, y); bctx.lineTo(w - pad, y); bctx.stroke();
        bctx.fillStyle = '#475569'; bctx.font = '10px Inter'; bctx.textAlign = 'right';
        bctx.fillText(Math.round(maxVal * i / 4), pad - 8, y + 4);
    }

    labels.forEach((label, i) => {
        const x = pad + i * ((w - pad * 2) / labels.length) + 4;
        const barH = (values[i] / maxVal) * (h - pad * 2);
        const y = h - pad - barH;

        const grad = bctx.createLinearGradient(x, y, x, h - pad);
        grad.addColorStop(0, colors[i]); grad.addColorStop(1, colors[i] + '60');
        bctx.fillStyle = grad;
        bctx.beginPath(); bctx.roundRect(x, y, barW, barH, [6, 6, 0, 0]); bctx.fill();

        // Glow effect
        bctx.shadowColor = colors[i]; bctx.shadowBlur = 10;
        bctx.fillRect(x, y, barW, 2);
        bctx.shadowBlur = 0;

        bctx.fillStyle = '#94a3b8'; bctx.font = '11px Inter'; bctx.textAlign = 'center';
        bctx.fillText(label, x + barW / 2, h - 15);
        bctx.fillStyle = '#e2e8f0'; bctx.font = 'bold 11px Inter';
        bctx.fillText(values[i], x + barW / 2, y - 8);
    });
}
drawBar();
window.addEventListener('resize', () => { drawPie(); drawBar(); });
</script>
@endsection
