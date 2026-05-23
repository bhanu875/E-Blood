@extends('layouts.app')
@section('title', 'Manage Users')
@section('content')
<div class="mb-8 animate-fade-in"><h1 class="text-3xl font-black font-display">👥 Manage Users</h1></div>
<div class="glass rounded-2xl p-6 mb-6 animate-slide-up">
    <form method="GET" action="{{ route('admin.users') }}" class="flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-[200px]"><label class="block text-xs font-medium text-dark-400 mb-1.5">Search</label><input type="text" name="search" value="{{ request('search') }}" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all" placeholder="Name or email..."></div>
        <div class="w-40"><label class="block text-xs font-medium text-dark-400 mb-1.5">Role</label>
            <select name="role" class="w-full px-4 py-3 rounded-xl bg-dark-900/50 border border-white/10 text-dark-100 text-sm focus:ring-2 focus:ring-blood-500 focus:border-transparent transition-all appearance-none"><option value="">All</option>@foreach(['donor','receiver','hospital','admin'] as $r)<option value="{{ $r }}" {{ request('role')==$r?'selected':'' }}>{{ ucfirst($r) }}</option>@endforeach</select></div>
        <button class="px-5 py-3 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-search mr-1.5"></i>Filter</button>
    </form>
</div>
<div class="glass rounded-2xl p-6 animate-slide-up">
    <div class="overflow-x-auto rounded-xl">
        <table class="w-full"><thead><tr class="border-b border-white/5"><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">User</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Email</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Role</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Status</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Joined</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Actions</th></tr></thead>
        <tbody class="divide-y divide-white/5">
        @foreach($users as $u)
        <tr class="hover:bg-white/[0.02] transition-colors">
            <td class="px-4 py-3"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-gradient-to-br from-blood-500 to-orange-500 flex items-center justify-center text-white text-xs font-bold">{{ strtoupper(substr($u->name,0,2)) }}</div><span class="text-sm font-medium">{{ $u->name }}</span></div></td>
            <td class="px-4 py-3 text-sm text-dark-300">{{ $u->email }}</td>
            <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $u->role=='admin'?'bg-purple-500/10 text-purple-400':($u->role=='hospital'?'bg-blue-500/10 text-blue-400':($u->role=='donor'?'bg-blood-500/10 text-blood-400':'bg-amber-500/10 text-amber-400')) }}">{{ ucfirst($u->role) }}</span></td>
            <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $u->is_active?'bg-emerald-500/10 text-emerald-400':'bg-blood-500/10 text-blood-400' }}">{{ $u->is_active?'Active':'Disabled' }}</span></td>
            <td class="px-4 py-3 text-sm text-dark-300">{{ $u->created_at->format('M d, Y') }}</td>
            <td class="px-4 py-3"><form action="{{ route('admin.users.toggle', $u) }}" method="POST">@csrf<button class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $u->is_active?'bg-blood-500/10 text-blood-400 hover:bg-blood-500/20':'bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20' }} transition-colors">{{ $u->is_active?'Disable':'Enable' }}</button></form></td>
        </tr>
        @endforeach
        </tbody></table>
    </div>
    <div class="mt-6 flex justify-center">{!! $users->links() !!}</div>
</div>
@endsection
