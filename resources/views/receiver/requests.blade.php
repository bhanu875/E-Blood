@extends('layouts.app')
@section('title', 'My Requests')
@section('content')
<div class="flex items-center justify-between mb-8 animate-fade-in">
    <div><h1 class="text-3xl font-black font-display">📋 My Blood Requests</h1></div>
    <a href="{{ route('receiver.requests.create') }}" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blood-600 to-blood-500 shadow-lg shadow-blood-500/25 hover:-translate-y-0.5 transition-all"><i class="fas fa-plus mr-1.5"></i>New Request</a>
</div>
<div class="glass rounded-2xl p-6 animate-slide-up">
    <div class="overflow-x-auto rounded-xl">
        <table class="w-full">
            <thead><tr class="border-b border-white/5">
                <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Blood</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Units</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Urgency</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Status</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Date</th><th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Actions</th>
            </tr></thead>
            <tbody class="divide-y divide-white/5">
            @forelse($requests as $req)
            <tr class="hover:bg-white/[0.02] transition-colors">
                <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg bg-blood-500/10 text-blood-400 text-xs font-black">{{ $req->blood_group }}</span></td>
                <td class="px-4 py-3 text-sm font-semibold">{{ $req->units_needed }}</td>
                <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $req->urgency == 'critical' ? 'bg-blood-500/10 text-blood-400' : ($req->urgency == 'urgent' ? 'bg-amber-500/10 text-amber-400' : 'bg-blue-500/10 text-blue-400') }}">{{ ucfirst($req->urgency) }}</span></td>
                <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $req->status == 'fulfilled' ? 'bg-emerald-500/10 text-emerald-400' : ($req->status == 'pending' ? 'bg-amber-500/10 text-amber-400' : 'bg-dark-700 text-dark-400') }}">{{ ucfirst($req->status) }}</span></td>
                <td class="px-4 py-3 text-sm text-dark-300">{{ $req->created_at->format('M d, Y') }}</td>
                <td class="px-4 py-3">@if($req->status == 'pending')<form action="{{ route('receiver.requests.cancel', $req) }}" method="POST" class="inline">@csrf<button onclick="return confirm('Cancel?')" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-blood-500/10 text-blood-400 hover:bg-blood-500/20 transition-colors">Cancel</button></form>@endif</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-10 text-dark-500">No requests yet</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($requests, 'links'))<div class="mt-6 flex justify-center">{!! $requests->links() !!}</div>@endif
</div>
@endsection
