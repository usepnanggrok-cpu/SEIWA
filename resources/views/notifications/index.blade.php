{{--
    File: resources/views/notifications/index.blade.php
    Fungsi: Halaman utama modul notifications
    Deskripsi: Menampilkan antarmuka daftar data, filter pencarian, dan ringkasan informasi modul notifications.
--}}
@extends('layouts.app')

@section('title', 'Pusat Notifikasi - PT. Seiwa Indonesia')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-navy">Pusat Notifikasi</h1>
            <p class="text-sm text-slate-500 mt-1">Pemberitahuan aktivitas QC, alert reject baru, dan status verifikasi.</p>
        </div>
        @if($unreadCount > 0)
        <form action="{{ route('notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-[#005B94] bg-sky-50 hover:bg-sky-100 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Tandai Semua Dibaca
            </button>
        </form>
        @endif
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center justify-between">
            <span class="text-sm font-medium">{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
        </div>
    @endif

    <!-- Tabs: All vs Unread -->
    <div class="border-b border-slate-200">
        <nav class="flex space-x-6">
            <a href="{{ route('notifications.index', ['tab' => 'all']) }}" class="py-3 px-1 border-b-2 font-medium text-sm {{ $tab === 'all' ? 'border-[#00A3E0] text-[#005B94]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                Semua Notifikasi
            </a>
            <a href="{{ route('notifications.index', ['tab' => 'unread']) }}" class="py-3 px-1 border-b-2 font-medium text-sm flex items-center gap-2 {{ $tab === 'unread' ? 'border-[#00A3E0] text-[#005B94]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                Belum Dibaca
                @if($unreadCount > 0)
                    <span class="px-2 py-0.5 text-xs font-bold bg-rose-500 text-white rounded-full">{{ $unreadCount }}</span>
                @endif
            </a>
        </nav>
    </div>

    <!-- Notifications List -->
    <div class="bg-white rounded-xl border border-slate-100 shadow-sm divide-y divide-slate-100 overflow-hidden">
        @forelse($notifications as $notif)
            <div class="p-4 sm:p-5 flex items-start justify-between gap-4 transition {{ $notif->is_read ? 'bg-white hover:bg-slate-50/50' : 'bg-sky-50/50 hover:bg-sky-50/80' }}">
                <div class="flex items-start gap-3">
                    <div class="w-2.5 h-2.5 rounded-full mt-1.5 flex-shrink-0 {{ $notif->is_read ? 'bg-slate-200' : 'bg-[#00A3E0]' }}"></div>
                    <div>
                        <div class="text-sm font-semibold {{ $notif->is_read ? 'text-slate-800' : 'text-navy' }}">
                            {{ $notif->title }}
                        </div>
                        <div class="text-xs text-slate-600 mt-1 leading-relaxed">
                            {{ $notif->message }}
                        </div>
                        <div class="flex items-center gap-3 mt-2 text-[11px] text-slate-400">
                            <span>{{ $notif->created_at->diffForHumans() }}</span>
                            @if($notif->type)
                                <span class="uppercase tracking-wider text-[9px] px-1.5 py-0.5 rounded bg-slate-100 font-semibold text-slate-500">{{ $notif->type }}</span>
                            @endif
                            @if($notif->link)
                                <a href="{{ $notif->link }}" class="text-[#00A3E0] hover:text-[#005B94] hover:underline font-medium">Buka Tautan &rarr;</a>
                            @endif
                        </div>
                    </div>
                </div>

                @if(!$notif->is_read)
                <form action="{{ route('notifications.read', $notif->id) }}" method="POST" class="flex-shrink-0">
                    @csrf
                    <button type="submit" class="p-1.5 text-slate-400 hover:text-[#00A3E0] hover:bg-slate-100 rounded-lg transition" title="Tandai dibaca">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                </form>
                @endif
            </div>
        @empty
            <div class="p-12 text-center">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <div class="text-sm font-semibold text-slate-700">Tidak ada notifikasi</div>
                <div class="text-xs text-slate-400 mt-1">Anda sudah melihat seluruh pemberitahuan yang tersedia.</div>
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div>
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
