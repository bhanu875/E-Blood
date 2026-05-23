@extends('layouts.app')
@section('title', 'Home')
@section('content')

<!-- Hero Section with Canvas -->
<div class="relative overflow-hidden rounded-3xl mb-10 animate-fade-in">
    <canvas id="hero-canvas" class="absolute inset-0 w-full h-full"></canvas>
    <div class="relative z-10 text-center py-20 px-6">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blood-500/10 border border-blood-500/20 text-blood-400 text-xs font-semibold mb-6 animate-bounce-gentle">
            <span class="w-2 h-2 bg-blood-500 rounded-full animate-pulse"></span>
            LIVE PLATFORM — {{ $stats['total_donors'] }} donors active
        </div>
        <h1 class="text-5xl md:text-7xl font-black font-display tracking-tight mb-6 leading-tight">
            Save Lives with<br>
            <span class="gradient-text">e-Blood</span>
        </h1>
        <p class="text-lg md:text-xl text-dark-400 max-w-2xl mx-auto mb-10 leading-relaxed">
            Intelligent Blood Donation & Emergency Coordination Platform.<br class="hidden md:block">
            Real-time matching, smart alerts, and instant emergency response.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('search') }}" class="group relative inline-flex items-center gap-2 px-8 py-4 rounded-2xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-2xl shadow-blood-500/30 hover:shadow-blood-500/50 transition-all duration-300 hover:-translate-y-1">
                <i class="fas fa-search"></i> Find Blood Now
                <span class="absolute inset-0 rounded-2xl bg-gradient-to-r from-blood-500 to-orange-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300 -z-10 blur-xl"></span>
            </a>
            <a href="{{ route('emergency') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl text-sm font-bold text-blood-400 border-2 border-blood-500/30 hover:border-blood-500 hover:bg-blood-500/10 transition-all duration-300 hover:-translate-y-1">
                <i class="fas fa-exclamation-triangle animate-pulse"></i> Emergency Alert
            </a>
            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl text-sm font-bold text-dark-300 bg-white/5 border border-white/10 hover:bg-white/10 hover:border-white/20 transition-all duration-300 hover:-translate-y-1">
                <i class="fas fa-heart"></i> Become a Donor
            </a>
        </div>
    </div>
</div>

<!-- Live Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
    @php $statCards = [
        ['icon'=>'fa-users','color'=>'from-blood-500 to-rose-600','bg'=>'blood','val'=>$stats['total_donors'],'label'=>'Registered Donors','shadow'=>'shadow-blood-500/20'],
        ['icon'=>'fa-hospital','color'=>'from-blue-500 to-cyan-500','bg'=>'blue','val'=>$stats['total_hospitals'],'label'=>'Partner Hospitals','shadow'=>'shadow-blue-500/20'],
        ['icon'=>'fa-hand-holding-medical','color'=>'from-amber-500 to-orange-500','bg'=>'amber','val'=>$stats['active_requests'],'label'=>'Active Requests','shadow'=>'shadow-amber-500/20'],
        ['icon'=>'fa-heartbeat','color'=>'from-emerald-500 to-green-500','bg'=>'emerald','val'=>$stats['lives_saved'],'label'=>'Lives Saved','shadow'=>'shadow-emerald-500/20'],
    ]; @endphp
    @foreach($statCards as $s)
    <div class="glass-light rounded-2xl p-5 card-hover group animate-slide-up" style="animation-delay: {{ $loop->index * 100 }}ms">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $s['color'] }} flex items-center justify-center shadow-lg {{ $s['shadow'] }} group-hover:scale-110 transition-transform duration-300">
                <i class="fas {{ $s['icon'] }} text-white text-lg"></i>
            </div>
            <div>
                <p class="text-3xl font-black font-display stat-counter" data-target="{{ $s['val'] }}">0</p>
                <p class="text-xs text-dark-400 mt-0.5">{{ $s['label'] }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Blood Compatibility Checker + Quick Search -->
<div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-10">
    <!-- Quick Search -->
    <div class="lg:col-span-3 glass rounded-2xl p-6 card-hover animate-slide-up">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-blood-500/10 flex items-center justify-center"><i class="fas fa-search text-blood-400"></i></div>
            <div>
                <h2 class="text-lg font-bold font-display">Quick Blood Search</h2>
                <p class="text-xs text-dark-400">Find donors and hospital stock instantly</p>
            </div>
        </div>
        <form action="{{ route('search') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-dark-400 mb-1.5">Blood Group Needed</label>
                    <select name="blood_group" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none" required>
                        <option value="">Select Blood Group</option>
                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                            <option value="{{ $bg }}">{{ $bg }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-dark-400 mb-1.5">Search Radius</label>
                    <select name="radius" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none">
                        <option value="10">10 km</option>
                        <option value="25">25 km</option>
                        <option value="50" selected>50 km</option>
                        <option value="100">100 km</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="w-full py-3.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 hover:from-blood-500 hover:to-blood-400 shadow-lg shadow-blood-500/25 transition-all duration-300 hover:-translate-y-0.5">
                <i class="fas fa-search mr-2"></i>Search Donors & Hospitals
            </button>
        </form>
    </div>

    <!-- Blood Compatibility Checker -->
    <div class="lg:col-span-2 glass rounded-2xl p-6 card-hover animate-slide-up" style="animation-delay:100ms">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center"><i class="fas fa-dna text-purple-400"></i></div>
            <div>
                <h2 class="text-lg font-bold font-display">Compatibility Check</h2>
                <p class="text-xs text-dark-400">Check blood type compatibility</p>
            </div>
        </div>
        <div>
            <label class="block text-xs font-medium text-dark-400 mb-1.5">Your Blood Type</label>
            <select id="compat-select" onchange="showCompatibility(this.value)" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all appearance-none mb-4">
                <option value="">Select</option>
                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                    <option value="{{ $bg }}">{{ $bg }}</option>
                @endforeach
            </select>
            <div id="compat-result" class="space-y-2"></div>
        </div>
    </div>
</div>

<!-- Interactive Blood Group Grid -->
<div class="glass rounded-2xl p-6 mb-10 animate-slide-up">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 rounded-xl bg-blood-500/10 flex items-center justify-center"><i class="fas fa-vials text-blood-400"></i></div>
        <div>
            <h2 class="text-lg font-bold font-display">Blood Group Overview</h2>
            <p class="text-xs text-dark-400">Click a group to see details</p>
        </div>
    </div>
    <div class="grid grid-cols-4 md:grid-cols-8 gap-3" id="blood-grid">
        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
        <button onclick="selectBloodGroup('{{ $bg }}')" class="blood-group-btn group relative p-4 rounded-2xl bg-dark-900/50 border border-white/5 hover:border-blood-500/50 hover:bg-blood-500/5 transition-all duration-300 cursor-pointer text-center">
            <p class="text-2xl font-black font-display text-blood-400 group-hover:text-blood-300 transition-colors">{{ $bg }}</p>
            <p class="text-[10px] text-dark-500 mt-1">Click to search</p>
        </button>
        @endforeach
    </div>
</div>

<!-- AI Chatbot -->
<div class="glass rounded-2xl p-6 mb-10 animate-slide-up">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center shadow-lg shadow-violet-500/20">
            <i class="fas fa-robot text-white"></i>
        </div>
        <div>
            <h2 class="text-lg font-bold font-display">Blood Donation Assistant</h2>
            <p class="text-xs text-dark-400">Ask anything about blood donation</p>
        </div>
        <div class="ml-auto flex items-center gap-1.5">
            <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
            <span class="text-xs text-emerald-400 font-medium">Online</span>
        </div>
    </div>
    <div id="chat-container" class="space-y-3 max-h-80 overflow-y-auto mb-4 scroll-smooth" style="scrollbar-width:thin;"></div>
    <div class="flex gap-2">
        <input type="text" id="chat-input" class="flex-1 px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm placeholder-dark-500 focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all" placeholder="Ask about eligibility, blood types, donation process...">
        <button onclick="sendChat()" class="px-5 py-3 rounded-xl bg-gradient-to-r from-violet-600 to-purple-600 text-white text-sm font-bold hover:from-violet-500 hover:to-purple-500 transition-all shadow-lg shadow-violet-500/20 hover:-translate-y-0.5">
            <i class="fas fa-paper-plane"></i>
        </button>
    </div>
    <div class="flex flex-wrap gap-2 mt-3">
        @foreach(['Can I donate?','Blood types','How often?','Side effects?','Emergency help'] as $q)
        <button onclick="document.getElementById('chat-input').value='{{ $q }}';sendChat()" class="px-3 py-1.5 rounded-lg bg-violet-500/10 border border-violet-500/20 text-violet-300 text-xs font-medium hover:bg-violet-500/20 transition-colors">{{ $q }}</button>
        @endforeach
    </div>
</div>

<!-- Features Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    @php $features = [
        ['icon'=>'fa-bolt','color'=>'from-amber-500 to-orange-600','title'=>'Smart Matching','desc'=>'AI-powered donor matching using distance, eligibility, and availability scoring.'],
        ['icon'=>'fa-shield-alt','color'=>'from-emerald-500 to-green-600','title'=>'Safety First','desc'=>'Automatic cooldown enforcement. Male: 90 days, Female: 120 days between donations.'],
        ['icon'=>'fa-bell','color'=>'from-blood-500 to-rose-600','title'=>'Emergency Alerts','desc'=>'Instant notification dispatch to all matching donors within configurable radius.'],
    ]; @endphp
    @foreach($features as $f)
    <div class="glass rounded-2xl p-6 card-hover group animate-slide-up" style="animation-delay:{{ $loop->index*100 }}ms">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br {{ $f['color'] }} flex items-center justify-center shadow-lg mb-4 group-hover:scale-110 transition-transform duration-300">
            <i class="fas {{ $f['icon'] }} text-white text-xl"></i>
        </div>
        <h3 class="text-base font-bold font-display mb-2">{{ $f['title'] }}</h3>
        <p class="text-sm text-dark-400 leading-relaxed">{{ $f['desc'] }}</p>
    </div>
    @endforeach
</div>

@endsection
@section('scripts')
<script>
// Hero Canvas - Blood cells
const heroCanvas = document.getElementById('hero-canvas');
const hctx = heroCanvas.getContext('2d');
function resizeHero() { heroCanvas.width = heroCanvas.parentElement.offsetWidth; heroCanvas.height = heroCanvas.parentElement.offsetHeight; }
resizeHero(); window.addEventListener('resize', resizeHero);

class BloodCell {
    constructor() { this.reset(); }
    reset() {
        this.x = Math.random() * heroCanvas.width;
        this.y = Math.random() * heroCanvas.height;
        this.radius = Math.random() * 8 + 3;
        this.speedX = (Math.random() - 0.5) * 0.8;
        this.speedY = (Math.random() - 0.5) * 0.8;
        this.opacity = Math.random() * 0.15 + 0.05;
        this.hue = Math.random() > 0.5 ? 0 : 15;
    }
    update() {
        this.x += this.speedX; this.y += this.speedY;
        if (this.x < -20 || this.x > heroCanvas.width+20 || this.y < -20 || this.y > heroCanvas.height+20) this.reset();
    }
    draw() {
        hctx.beginPath();
        const gradient = hctx.createRadialGradient(this.x, this.y, 0, this.x, this.y, this.radius);
        gradient.addColorStop(0, `hsla(${this.hue}, 80%, 55%, ${this.opacity})`);
        gradient.addColorStop(0.6, `hsla(${this.hue}, 80%, 45%, ${this.opacity * 0.5})`);
        gradient.addColorStop(1, `hsla(${this.hue}, 80%, 35%, 0)`);
        hctx.fillStyle = gradient;
        hctx.arc(this.x, this.y, this.radius * 2, 0, Math.PI * 2);
        hctx.fill();
    }
}
const cells = Array.from({length: 30}, () => new BloodCell());
function animateCells() {
    hctx.clearRect(0, 0, heroCanvas.width, heroCanvas.height);
    cells.forEach(c => { c.update(); c.draw(); });
    requestAnimationFrame(animateCells);
}
animateCells();

// Compatibility checker
const compat = {
    'A+':  { receive: ['A+','A-','O+','O-'], give: ['A+','AB+'] },
    'A-':  { receive: ['A-','O-'], give: ['A+','A-','AB+','AB-'] },
    'B+':  { receive: ['B+','B-','O+','O-'], give: ['B+','AB+'] },
    'B-':  { receive: ['B-','O-'], give: ['B+','B-','AB+','AB-'] },
    'AB+': { receive: ['A+','A-','B+','B-','AB+','AB-','O+','O-'], give: ['AB+'] },
    'AB-': { receive: ['A-','B-','AB-','O-'], give: ['AB+','AB-'] },
    'O+':  { receive: ['O+','O-'], give: ['A+','B+','AB+','O+'] },
    'O-':  { receive: ['O-'], give: ['A+','A-','B+','B-','AB+','AB-','O+','O-'] },
};
function showCompatibility(bg) {
    const el = document.getElementById('compat-result');
    if (!bg) { el.innerHTML = ''; return; }
    const c = compat[bg];
    el.innerHTML = `
        <div class="p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
            <p class="text-xs font-semibold text-emerald-400 mb-2"><i class="fas fa-arrow-down mr-1"></i>Can receive from:</p>
            <div class="flex flex-wrap gap-1.5">${c.receive.map(g => `<span class="px-2 py-0.5 rounded-md bg-emerald-500/20 text-emerald-300 text-xs font-bold">${g}</span>`).join('')}</div>
        </div>
        <div class="p-3 rounded-xl bg-blue-500/10 border border-blue-500/20">
            <p class="text-xs font-semibold text-blue-400 mb-2"><i class="fas fa-arrow-up mr-1"></i>Can donate to:</p>
            <div class="flex flex-wrap gap-1.5">${c.give.map(g => `<span class="px-2 py-0.5 rounded-md bg-blue-500/20 text-blue-300 text-xs font-bold">${g}</span>`).join('')}</div>
        </div>`;
}

function selectBloodGroup(bg) {
    window.location.href = `/search?blood_group=${encodeURIComponent(bg)}`;
}

// Chatbot
function sendChat() {
    const input = document.getElementById('chat-input');
    const msg = input.value.trim();
    if (!msg) return;
    const container = document.getElementById('chat-container');
    container.innerHTML += `<div class="flex justify-end animate-slide-up"><div class="max-w-[80%] px-4 py-2.5 rounded-2xl rounded-br-md bg-gradient-to-r from-violet-600 to-purple-600 text-white text-sm">${msg}</div></div>`;
    input.value = '';
    container.innerHTML += `<div class="flex justify-start animate-slide-up" id="typing"><div class="px-4 py-2.5 rounded-2xl rounded-bl-md bg-dark-800 border border-white/5 text-dark-300 text-sm"><i class="fas fa-circle-notch fa-spin mr-1"></i>Thinking...</div></div>`;
    container.scrollTop = container.scrollHeight;
    fetch('/api/v1/chatbot', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
        body: JSON.stringify({ message: msg })
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('typing')?.remove();
        container.innerHTML += `<div class="flex justify-start animate-slide-up"><div class="flex items-start gap-2 max-w-[85%]"><div class="w-7 h-7 rounded-full bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center flex-shrink-0 mt-0.5"><i class="fas fa-robot text-white text-xs"></i></div><div class="px-4 py-2.5 rounded-2xl rounded-bl-md bg-dark-800 border border-white/5 text-dark-200 text-sm leading-relaxed">${data.response}</div></div></div>`;
        container.scrollTop = container.scrollHeight;
    });
}
document.getElementById('chat-input').addEventListener('keypress', e => { if (e.key === 'Enter') sendChat(); });
</script>
@endsection
