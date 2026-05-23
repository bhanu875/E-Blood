@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<div class="flex items-center justify-between mb-8 animate-fade-in">
    <div><h1 class="text-3xl font-black font-display">🔔 Notifications</h1></div>
    @if(auth()->user()->unreadNotifications->count() > 0)
    <form action="{{ route('notifications.readAll') }}" method="POST">@csrf<button class="px-4 py-2.5 rounded-xl text-sm font-semibold text-dark-300 bg-white/5 border border-white/10 hover:bg-white/10 transition-all"><i class="fas fa-check-double mr-1.5"></i>Mark All Read</button></form>
    @endif
</div>
<div class="glass rounded-2xl p-6 animate-slide-up">
    <div class="space-y-3">
    @forelse($notifications as $notif)
        <div class="flex items-start gap-4 p-4 rounded-xl {{ !$notif->read_at ? 'bg-blood-500/5 border-l-2 border-blood-500' : 'bg-dark-900/30' }} border border-white/5 transition-all hover:border-white/10">
            <div class="w-10 h-10 rounded-xl {{ !$notif->read_at ? 'bg-blood-500/10' : 'bg-dark-800' }} flex items-center justify-center flex-shrink-0">
                <i class="fas fa-{{ ($notif->data['type'] ?? '') == 'emergency_blood_request' ? 'exclamation-triangle text-blood-400' : 'bell text-dark-400' }}"></i>
            </div>
            <div class="flex-1">
                <p class="text-sm text-dark-200">{{ $notif->data['message'] ?? 'Notification' }}</p>
                <p class="text-xs text-dark-500 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
            </div>
            @if(!$notif->read_at)
            <form action="{{ route('notifications.read', $notif->id) }}" method="POST">@csrf<button class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white/5 text-dark-300 hover:bg-white/10 transition-all">Read</button></form>
            @endif
        </div>
    @empty
        <div class="text-center py-12"><div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-dark-800 flex items-center justify-center"><i class="fas fa-bell-slash text-dark-600 text-2xl"></i></div><p class="text-dark-500">No notifications</p></div>
    @endforelse
    </div>
    @if(method_exists($notifications, 'links'))<div class="mt-6 flex justify-center">{!! $notifications->links() !!}</div>@endif
</div>
@endsection
