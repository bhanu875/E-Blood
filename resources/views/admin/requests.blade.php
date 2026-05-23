@extends('layouts.app')
@section('title', 'All Requests')
@section('content')
<div class="mb-8 animate-fade-in flex items-center justify-between">
    <h1 class="text-3xl font-black font-display">📋 All Blood Requests</h1>
</div>

<div class="glass rounded-2xl p-6 animate-slide-up">
    <div class="overflow-x-auto rounded-xl">
        <table class="w-full">
            <thead>
                <tr class="border-b border-white/5">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">User</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Blood</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Units</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Urgency</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-dark-400 uppercase">Date</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-dark-400 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
            @foreach($requests as $req)
            <tr class="hover:bg-white/[0.02] transition-colors">
                <td class="px-4 py-3 text-sm text-dark-400">#{{ $req->id }}</td>
                <td class="px-4 py-3 text-sm font-medium">
                    <div class="flex flex-col">
                        <span>{{ $req->user->name }}</span>
                        <span class="text-[10px] text-dark-500">{{ $req->is_emergency ? '🚨 Emergency' : 'Standard' }}</span>
                    </div>
                </td>
                <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg bg-blood-500/10 text-blood-400 text-xs font-black">{{ $req->blood_group }}</span></td>
                <td class="px-4 py-3 text-sm font-semibold">{{ $req->units_needed }}</td>
                <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $req->urgency=='critical'?'bg-blood-500/10 text-blood-400':($req->urgency=='urgent'?'bg-amber-500/10 text-amber-400':'bg-blue-500/10 text-blue-400') }}">{{ ucfirst($req->urgency) }}</span></td>
                <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $req->status=='fulfilled'?'bg-emerald-500/10 text-emerald-400':($req->status=='pending'?'bg-amber-500/10 text-amber-400':'bg-dark-700 text-dark-400') }}">{{ ucfirst($req->status) }}</span></td>
                <td class="px-4 py-3 text-sm text-dark-300">{{ $req->created_at->format('M d, Y') }}</td>
                <td class="px-4 py-3 text-right">
                    <div class="flex items-center justify-end gap-2">
                        @if($req->status == 'pending')
                        <form action="{{ route('admin.requests.updateStatus', $req) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="fulfilled">
                            <button type="submit" class="p-2 rounded-lg bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500 hover:text-white transition-all tooltip-container">
                                <i class="fas fa-check"></i>
                                <span class="tooltip">Fulfill Request</span>
                            </button>
                        </form>
                        <form action="{{ route('admin.requests.updateStatus', $req) }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="cancelled">
                            <button type="submit" class="p-2 rounded-lg bg-blood-500/10 text-blood-400 hover:bg-blood-500 hover:text-white transition-all tooltip-container">
                                <i class="fas fa-times"></i>
                                <span class="tooltip">Cancel Request</span>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6 flex justify-center">{!! $requests->links() !!}</div>
</div>
@endsection
