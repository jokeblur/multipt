@extends('layouts.app')

@section('title', 'Berita')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-3 rounded-2">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Berita</li>
        </ol>
    </nav>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold"><i class="fas fa-newspaper text-primary me-2"></i>Berita</h1>
            <p class="text-muted mb-0">Kelola berita yang tampil di halaman awal.</p>
        </div>
        <a href="{{ route('news.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Tambah Berita</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            @if ($newsItems->isEmpty())
                <p class="text-muted mb-0">Belum ada berita. Pilih Tambah Berita untuk membuat berita.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Judul</th><th>Status</th><th>Tanggal publikasi</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @foreach ($newsItems as $item)
                                <tr>
                                    <td>{{ $item->title }}</td>
                                    <td><span class="badge {{ $item->published_at ? 'bg-success' : 'bg-secondary' }}">{{ $item->published_at ? 'Dipublikasikan' : 'Draft' }}</span></td>
                                    <td>{{ $item->published_at?->format('d M Y H:i') ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a class="btn btn-sm btn-outline-primary" href="{{ route('news.edit', $item) }}">Edit</a>
                                            @if ($item->published_at)
                                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('news.show', $item) }}">Lihat</a>
                                            @endif
                                            <form action="{{ route('news.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus berita ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $newsItems->links('pagination::bootstrap-5') }}
            @endif
        </div>
    </div>
</div>
@endsection
