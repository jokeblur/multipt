@extends('layouts.app')

@section('title', 'Notifikasi')
@section('breadcrumb', 'Notifikasi')

@section('content')
<div class="container-fluid">
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>Notifikasi</h1>
            <p class="text-muted mb-0">{{ $unreadCount }} notifikasi belum dibaca.</p>
        </div>
        @if ($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="btn btn-outline-primary">
                    <i class="fas fa-check-double me-2"></i>Tandai semua dibaca
                </button>
            </form>
        @endif
    </div>

    @forelse ($notifications as $notification)
        @php
            $title = $notification->data['title'] ?? 'Notifikasi';
            $message = $notification->data['message'] ?? '';
        @endphp
        <div class="card {{ $notification->read_at ? 'border-0' : 'border-start border-4 border-primary' }}">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h2 class="h6 fw-bold mb-1">{{ is_string($title) ? $title : 'Notifikasi' }}</h2>
                    <p class="mb-1">{{ is_string($message) ? $message : '' }}</p>
                    <small class="text-muted">{{ $notification->created_at->format('d M Y H:i') }}</small>
                </div>
                @if (! $notification->read_at)
                    <form method="POST" action="{{ route('notifications.read', $notification) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-primary">Buka</button>
                    </form>
                @else
                    <span class="badge bg-secondary">Sudah dibaca</span>
                @endif
            </div>
        </div>
    @empty
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                <i class="fas fa-bell-slash fa-2x mb-3"></i>
                <p class="mb-0">Belum ada notifikasi.</p>
            </div>
        </div>
    @endforelse

    <div class="mt-3">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
