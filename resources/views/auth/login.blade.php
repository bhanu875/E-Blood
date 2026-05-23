@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="max-w-md mx-auto mt-8 animate-scale-in">
    <div class="glass rounded-3xl p-8 card-hover">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto bg-gradient-to-br from-blood-500 to-blood-700 rounded-2xl flex items-center justify-center shadow-2xl shadow-blood-500/30 mb-4 animate-float">
                <i class="fas fa-tint text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold font-display">Welcome Back</h1>
            <p class="text-sm text-dark-400 mt-1">Sign in to your e-Blood account</p>
        </div>
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-medium text-dark-400 mb-1.5">Email Address</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-dark-500 text-sm"></i>
                    <input type="email" name="email" class="w-full pl-11 pr-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm placeholder-dark-500 focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-dark-400 mb-1.5">Password</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-dark-500 text-sm"></i>
                    <input type="password" name="password" id="login-pw" class="w-full pl-11 pr-11 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm placeholder-dark-500 focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" placeholder="••••••••" required>
                    <button type="button" onclick="togglePw('login-pw',this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-dark-500 hover:text-dark-300 transition-colors"><i class="fas fa-eye text-sm"></i></button>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-dark-900/50 border-white/20 text-blood-500 focus:ring-blood-500">
                    <span class="text-xs text-dark-400 group-hover:text-dark-300 transition-colors">Remember me</span>
                </label>
            </div>
            <button type="submit" class="w-full py-3.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 hover:from-blood-500 hover:to-blood-400 shadow-lg shadow-blood-500/25 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-blood-500/40">
                <i class="fas fa-sign-in-alt mr-2"></i>Sign In
            </button>
        </form>
        <div class="mt-6 text-center">
            <p class="text-sm text-dark-400">Don't have an account? <a href="{{ route('register') }}" class="text-blood-400 hover:text-blood-300 font-semibold transition-colors">Register here</a></p>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
function togglePw(id,btn) {
    const input = document.getElementById(id);
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    btn.innerHTML = `<i class="fas fa-eye${isPassword ? '-slash' : ''} text-sm"></i>`;
}
</script>
@endsection
