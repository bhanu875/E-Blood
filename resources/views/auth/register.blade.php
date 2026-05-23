@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="max-w-lg mx-auto mt-6 animate-scale-in">
    <div class="glass rounded-3xl p-8 card-hover">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto bg-gradient-to-br from-blood-500 to-blood-700 rounded-2xl flex items-center justify-center shadow-2xl shadow-blood-500/30 mb-4 animate-float">
                <i class="fas fa-user-plus text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold font-display">Join e-Blood</h1>
            <p class="text-sm text-dark-400 mt-1">Create your account and start saving lives</p>
        </div>
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-dark-400 mb-1.5">Full Name</label>
                <div class="relative">
                    <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-dark-500 text-sm"></i>
                    <input type="text" name="name" class="w-full pl-11 pr-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm placeholder-dark-500 focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" value="{{ old('name') }}" placeholder="John Doe" required>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-dark-400 mb-1.5">Email Address</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-dark-500 text-sm"></i>
                    <input type="email" name="email" class="w-full pl-11 pr-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm placeholder-dark-500 focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" value="{{ old('email') }}" placeholder="you@example.com" required>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-dark-400 mb-1.5">Password</label>
                    <input type="password" name="password" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm placeholder-dark-500 focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" placeholder="••••••••" required>
                </div>
                <div>
                    <label class="block text-xs font-medium text-dark-400 mb-1.5">Confirm</label>
                    <input type="password" name="password_confirmation" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm placeholder-dark-500 focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" placeholder="••••••••" required>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-dark-400 mb-2">I am a...</label>
                <div class="grid grid-cols-3 gap-3">
                    @php $roles = [['donor','fa-tint','Donor','blood'],['receiver','fa-hospital','Receiver','blue'],['hospital','fa-building','Hospital','purple']]; @endphp
                    @foreach($roles as $r)
                    <label class="role-card cursor-pointer">
                        <input type="radio" name="role" value="{{ $r[0] }}" class="sr-only peer" {{ old('role',$r[0]) == $r[0] && $loop->first ? 'checked' : '' }} required>
                        <div class="p-4 rounded-xl bg-dark-900/50 border border-white/10 text-center transition-all duration-200 peer-checked:border-blood-500 peer-checked:bg-blood-500/10 hover:bg-white/5">
                            <i class="fas {{ $r[1] }} text-xl text-dark-400 peer-checked:text-blood-400 mb-2 block"></i>
                            <p class="text-xs font-semibold text-dark-300">{{ $r[2] }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-dark-400 mb-1.5">Phone (Optional)</label>
                <div class="relative">
                    <i class="fas fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-dark-500 text-sm"></i>
                    <input type="text" name="phone" class="w-full pl-11 pr-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm placeholder-dark-500 focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" value="{{ old('phone') }}" placeholder="+91 9876543210">
                </div>
            </div>
            <button type="submit" class="w-full py-3.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 hover:from-blood-500 hover:to-blood-400 shadow-lg shadow-blood-500/25 transition-all duration-300 hover:-translate-y-0.5">
                <i class="fas fa-user-plus mr-2"></i>Create Account
            </button>
        </form>
        <p class="mt-6 text-center text-sm text-dark-400">Already have an account? <a href="{{ route('login') }}" class="text-blood-400 hover:text-blood-300 font-semibold">Sign in</a></p>
    </div>
</div>
@endsection
