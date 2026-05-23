<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="e-Blood: Intelligent Blood Donation & Emergency Coordination Platform">
    <title>@yield('title', 'e-Blood') — Blood Donation Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Space Grotesk', 'sans-serif'] },
                    colors: {
                        blood: { 50:'#fef2f2',100:'#fee2e2',200:'#fecaca',300:'#fca5a5',400:'#f87171',500:'#ef4444',600:'#dc2626',700:'#b91c1c',800:'#991b1b',900:'#7f1d1d' },
                        dark: { 50:'#f8fafc',100:'#f1f5f9',200:'#e2e8f0',300:'#cbd5e1',400:'#94a3b8',500:'#64748b',600:'#475569',700:'#334155',800:'#1e293b',900:'#0f172a',950:'#020617' }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 3s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'slide-down': 'slideDown 0.3s ease-out',
                        'scale-in': 'scaleIn 0.3s ease-out',
                        'fade-in': 'fadeIn 0.4s ease-out',
                        'shimmer': 'shimmer 2s linear infinite',
                        'bounce-gentle': 'bounceGentle 2s ease-in-out infinite',
                    },
                    keyframes: {
                        float: { '0%,100%': {transform:'translateY(0)'}, '50%': {transform:'translateY(-10px)'} },
                        glow: { '0%': {boxShadow:'0 0 5px rgba(239,68,68,0.3)'}, '100%': {boxShadow:'0 0 25px rgba(239,68,68,0.6)'} },
                        slideUp: { '0%': {opacity:0,transform:'translateY(20px)'}, '100%': {opacity:1,transform:'translateY(0)'} },
                        slideDown: { '0%': {opacity:0,transform:'translateY(-10px)'}, '100%': {opacity:1,transform:'translateY(0)'} },
                        scaleIn: { '0%': {opacity:0,transform:'scale(0.95)'}, '100%': {opacity:1,transform:'scale(1)'} },
                        fadeIn: { '0%': {opacity:0}, '100%': {opacity:1} },
                        shimmer: { '0%': {backgroundPosition:'-200% 0'}, '100%': {backgroundPosition:'200% 0'} },
                        bounceGentle: { '0%,100%': {transform:'translateY(0)'}, '50%': {transform:'translateY(-5px)'} },
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(15,23,42,0.6); backdrop-filter: blur(20px) saturate(180%); border: 1px solid rgba(255,255,255,0.08); }
        .glass-light { background: rgba(30,41,59,0.5); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.06); }
        .gradient-text { background: linear-gradient(135deg, #ef4444, #f97316, #ef4444); background-size: 200% auto; -webkit-background-clip: text; -webkit-text-fill-color: transparent; animation: shimmer 3s linear infinite; }
        .gradient-border { position: relative; }
        .gradient-border::before { content:''; position:absolute; inset:-1px; background:linear-gradient(135deg,#ef4444,#f97316,#ef4444); border-radius:inherit; z-index:-1; opacity:0.5; transition:opacity 0.3s; }
        .gradient-border:hover::before { opacity:1; }
        .card-hover { transition: all 0.3s cubic-bezier(0.4,0,0.2,1); }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 60px -15px rgba(239,68,68,0.15); }
        .blood-drop { width:36px; height:36px; background:linear-gradient(180deg,#ef4444,#b91c1c); border-radius:50% 50% 50% 50% / 60% 60% 40% 40%; position:relative; }
        .blood-drop::before { content:''; position:absolute; top:-8px; left:50%; transform:translateX(-50%); width:0; height:0; border-left:10px solid transparent; border-right:10px solid transparent; border-bottom:12px solid #ef4444; }
        #particles-canvas { position:fixed; top:0; left:0; width:100%; height:100%; z-index:0; pointer-events:none; }
        .content-layer { position:relative; z-index:1; }
        ::-webkit-scrollbar { width:6px; }
        ::-webkit-scrollbar-track { background:#0f172a; }
        ::-webkit-scrollbar-thumb { background:#334155; border-radius:3px; }
        ::-webkit-scrollbar-thumb:hover { background:#475569; }
        .stat-counter { font-variant-numeric: tabular-nums; }
        .tooltip-container { position:relative; }
        .tooltip-container .tooltip { visibility:hidden; opacity:0; position:absolute; bottom:calc(100% + 8px); left:50%; transform:translateX(-50%); background:#1e293b; color:#e2e8f0; padding:6px 12px; border-radius:8px; font-size:0.75rem; white-space:nowrap; transition:all 0.2s; z-index:50; border:1px solid rgba(255,255,255,0.1); }
        .tooltip-container:hover .tooltip { visibility:visible; opacity:1; }
        select { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2394a3b8' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 12px center; }
    </style>
    @yield('styles')
</head>
<body class="bg-dark-950 text-dark-100 min-h-screen antialiased">
    <!-- Particle Canvas Background -->
    <canvas id="particles-canvas"></canvas>

    <!-- Navbar -->
    <nav class="glass sticky top-0 z-50 border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-blood-500 to-blood-700 rounded-xl flex items-center justify-center shadow-lg shadow-blood-500/30 group-hover:shadow-blood-500/50 transition-all duration-300 group-hover:scale-110">
                        <i class="fas fa-tint text-white text-lg"></i>
                    </div>
                    <span class="text-xl font-bold font-display tracking-tight">e<span class="text-blood-500">Blood</span></span>
                </a>

                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-dark-300 hover:text-white hover:bg-white/5 transition-all duration-200 {{ request()->routeIs('home') ? 'text-white bg-white/5' : '' }}">
                        <i class="fas fa-home mr-1.5"></i>Home
                    </a>
                    <a href="{{ route('search') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-dark-300 hover:text-white hover:bg-white/5 transition-all duration-200 {{ request()->routeIs('search') ? 'text-white bg-white/5' : '' }}">
                        <i class="fas fa-search mr-1.5"></i>Search
                    </a>
                    <a href="{{ route('emergency') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-blood-400 hover:text-blood-300 hover:bg-blood-500/10 transition-all duration-200 animate-pulse-slow">
                        <i class="fas fa-exclamation-triangle mr-1.5"></i>Emergency
                    </a>
                    @guest
                        <div class="ml-3 flex items-center gap-2">
                            <a href="{{ route('login') }}" class="px-5 py-2 rounded-xl text-sm font-semibold text-dark-200 bg-white/5 border border-white/10 hover:bg-white/10 hover:border-white/20 transition-all duration-200">Login</a>
                            <a href="{{ route('register') }}" class="px-5 py-2 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-blood-600 to-blood-500 hover:from-blood-500 hover:to-blood-400 shadow-lg shadow-blood-500/25 hover:shadow-blood-500/40 transition-all duration-300 hover:-translate-y-0.5">Register</a>
                        </div>
                    @else
                        @php $dashRoute = match(auth()->user()->role) { 'admin'=>'admin.dashboard','hospital'=>'hospital.dashboard','donor'=>'donor.dashboard','receiver'=>'receiver.dashboard', default=>'home' }; @endphp
                        <a href="{{ route($dashRoute) }}" class="px-4 py-2 rounded-lg text-sm font-medium text-dark-300 hover:text-white hover:bg-white/5 transition-all duration-200">
                            <i class="fas fa-th-large mr-1.5"></i>Dashboard
                        </a>
                        @if(auth()->user()->role == 'admin')
                        <a href="{{ route('admin.campaigns') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-dark-300 hover:text-white hover:bg-white/5 transition-all duration-200">
                            <i class="fas fa-campground mr-1.5"></i>Blood Drives
                        </a>
                        @endif
                        @if(auth()->user()->role == 'donor')
                        <a href="{{ route('donor.campaigns') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-dark-300 hover:text-white hover:bg-white/5 transition-all duration-200">
                            <i class="fas fa-campground mr-1.5"></i>Blood Drives
                        </a>
                        @elseif(auth()->user()->role == 'hospital')
                        <a href="{{ route('hospital.campaigns') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-dark-300 hover:text-white hover:bg-white/5 transition-all duration-200">
                            <i class="fas fa-campground mr-1.5"></i>Campaigns
                        </a>
                        @endif
                        <a href="{{ route('notifications') }}" class="relative px-3 py-2 rounded-lg text-dark-300 hover:text-white hover:bg-white/5 transition-all">
                            <i class="fas fa-bell"></i>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-blood-500 rounded-full text-[10px] font-bold flex items-center justify-center animate-bounce-gentle">{{ auth()->user()->unreadNotifications->count() }}</span>
                            @endif
                        </a>
                        <div class="ml-2 flex items-center gap-3">
                            <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/5">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-blood-500 to-orange-500 flex items-center justify-center text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                                <span class="text-sm font-medium text-dark-200 hidden lg:block">{{ auth()->user()->name }}</span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">@csrf
                                <button class="px-3 py-2 rounded-lg text-sm text-dark-400 hover:text-blood-400 hover:bg-blood-500/10 transition-all"><i class="fas fa-sign-out-alt"></i></button>
                            </form>
                        </div>
                    @endguest
                </div>

                <!-- Mobile menu button -->
                <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="md:hidden p-2 rounded-lg text-dark-400 hover:text-white hover:bg-white/5">
                    <i class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-white/5 pb-4 px-4">
            <a href="{{ route('home') }}" class="block py-2 text-sm text-dark-300 hover:text-white">Home</a>
            <a href="{{ route('search') }}" class="block py-2 text-sm text-dark-300 hover:text-white">Search</a>
            <a href="{{ route('emergency') }}" class="block py-2 text-sm text-blood-400">Emergency</a>
            @guest
                <a href="{{ route('login') }}" class="block py-2 text-sm text-dark-300">Login</a>
                <a href="{{ route('register') }}" class="block py-2 text-sm text-blood-400">Register</a>
            @endguest
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="content-layer max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if(session('success'))
            <div class="mb-6 animate-slide-down">
                <div class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400">
                    <div class="w-8 h-8 rounded-full bg-emerald-500/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-check text-sm"></i></div>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-emerald-400/60 hover:text-emerald-400"><i class="fas fa-times"></i></button>
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 animate-slide-down">
                <div class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-blood-500/10 border border-blood-500/20 text-blood-400">
                    <div class="w-8 h-8 rounded-full bg-blood-500/20 flex items-center justify-center flex-shrink-0"><i class="fas fa-exclamation-circle text-sm"></i></div>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-blood-400/60 hover:text-blood-400"><i class="fas fa-times"></i></button>
                </div>
            </div>
        @endif
        @if($errors->any())
            <div class="mb-6 animate-slide-down">
                <div class="px-5 py-4 rounded-2xl bg-blood-500/10 border border-blood-500/20 text-blood-400">
                    @foreach($errors->all() as $error)<p class="text-sm font-medium flex items-center gap-2"><i class="fas fa-exclamation-circle text-xs"></i>{{ $error }}</p>@endforeach
                </div>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="content-layer border-t border-white/5 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-blood-500 to-blood-700 rounded-xl flex items-center justify-center"><i class="fas fa-tint text-white"></i></div>
                        <span class="text-lg font-bold font-display">e<span class="text-blood-500">Blood</span></span>
                    </div>
                    <p class="text-dark-400 text-sm max-w-md">Intelligent Blood Donation & Emergency Coordination Platform. Connecting donors, hospitals, and patients for a healthier world.</p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-dark-200 mb-3">Quick Links</h4>
                    <div class="space-y-2">
                        <a href="{{ route('search') }}" class="block text-sm text-dark-400 hover:text-blood-400 transition-colors">Find Blood</a>
                        <a href="{{ route('register') }}" class="block text-sm text-dark-400 hover:text-blood-400 transition-colors">Become a Donor</a>
                        <a href="{{ route('emergency') }}" class="block text-sm text-dark-400 hover:text-blood-400 transition-colors">Emergency</a>
                    </div>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-dark-200 mb-3">Platform</h4>
                    <div class="space-y-2">
                        <a href="{{ route('login') }}" class="block text-sm text-dark-400 hover:text-blood-400 transition-colors">Login</a>
                        <a href="#" class="block text-sm text-dark-400 hover:text-blood-400 transition-colors">API Docs</a>
                        <a href="#" class="block text-sm text-dark-400 hover:text-blood-400 transition-colors">Support</a>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-dark-500 text-xs">&copy; {{ date('Y') }} e-Blood Platform. Every drop counts. 🩸</p>
                <div class="flex items-center gap-4">
                    <a href="#" class="text-dark-500 hover:text-blood-400 transition-colors"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-dark-500 hover:text-blood-400 transition-colors"><i class="fab fa-github"></i></a>
                    <a href="#" class="text-dark-500 hover:text-blood-400 transition-colors"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Particle Animation Script -->
    <script>
    const canvas = document.getElementById('particles-canvas');
    const ctx = canvas.getContext('2d');
    let particles = [];
    let mouse = { x: null, y: null };

    function resizeCanvas() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);
    window.addEventListener('mousemove', e => { mouse.x = e.x; mouse.y = e.y; });

    class Particle {
        constructor() { this.reset(); }
        reset() {
            this.x = Math.random() * canvas.width;
            this.y = Math.random() * canvas.height;
            this.size = Math.random() * 2 + 0.5;
            this.speedX = (Math.random() - 0.5) * 0.3;
            this.speedY = (Math.random() - 0.5) * 0.3;
            this.opacity = Math.random() * 0.4 + 0.1;
            this.color = Math.random() > 0.7 ? `rgba(239,68,68,${this.opacity})` : `rgba(148,163,184,${this.opacity * 0.5})`;
        }
        update() {
            this.x += this.speedX;
            this.y += this.speedY;
            if (mouse.x !== null) {
                const dx = mouse.x - this.x, dy = mouse.y - this.y;
                const dist = Math.sqrt(dx*dx + dy*dy);
                if (dist < 120) {
                    this.x -= dx * 0.01;
                    this.y -= dy * 0.01;
                    this.opacity = Math.min(0.8, this.opacity + 0.02);
                }
            }
            if (this.x < 0 || this.x > canvas.width || this.y < 0 || this.y > canvas.height) this.reset();
        }
        draw() {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fillStyle = this.color;
            ctx.fill();
        }
    }

    for (let i = 0; i < 60; i++) particles.push(new Particle());

    function connectParticles() {
        for (let i = 0; i < particles.length; i++) {
            for (let j = i + 1; j < particles.length; j++) {
                const dx = particles[i].x - particles[j].x;
                const dy = particles[i].y - particles[j].y;
                const dist = Math.sqrt(dx*dx + dy*dy);
                if (dist < 150) {
                    ctx.beginPath();
                    ctx.strokeStyle = `rgba(239,68,68,${0.05 * (1 - dist/150)})`;
                    ctx.lineWidth = 0.5;
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(particles[j].x, particles[j].y);
                    ctx.stroke();
                }
            }
        }
    }

    function animateParticles() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        particles.forEach(p => { p.update(); p.draw(); });
        connectParticles();
        requestAnimationFrame(animateParticles);
    }
    animateParticles();

    // Animated counters
    function animateCounter(el) {
        const target = parseInt(el.dataset.target);
        const duration = 1500;
        const start = performance.now();
        function step(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(eased * target);
            if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }
    const observer = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting) { animateCounter(e.target); observer.unobserve(e.target); } });
    });
    document.querySelectorAll('[data-target]').forEach(el => observer.observe(el));
    </script>
    @yield('scripts')
</body>
</html>
