@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-images me-2"></i>
            Galeri
        </h2>
        <a href="{{ route('galleries.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            Tambah Item
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3">
        @forelse($galleries as $item)
            @php
                $p = trim((string) $item->file_path);
                if (\Illuminate\Support\Str::startsWith($p, ['http://', 'https://'])) {
                    $mediaUrl = $p;
                } elseif (\Illuminate\Support\Str::startsWith($p, ['storage/','/storage/'])) {
                    $mediaUrl = asset(ltrim($p, '/'));
                } elseif (\Illuminate\Support\Str::startsWith($p, ['public/uploads/','/public/uploads/'])) {
                    // Map legacy 'public/uploads/...' to served '/storage/uploads/...'
                    $relative = ltrim(\Illuminate\Support\Str::after($p, 'public/'), '/');
                    $mediaUrl = asset('storage/' . $relative);
                } elseif (\Illuminate\Support\Str::startsWith($p, ['uploads/','/uploads/'])) {
                    // If DB stored 'uploads/...', assume it's on public disk → '/storage/uploads/...'
                    $mediaUrl = asset('storage/' . ltrim($p, '/'));
                } elseif (\Illuminate\Support\Str::startsWith($p, ['public/','/public/'])) {
                    // Generic public/... → map to /storage/...
                    $relative = ltrim(\Illuminate\Support\Str::after($p, 'public/'), '/');
                    $mediaUrl = asset('storage/' . $relative);
                } else {
                    // Assume stored on public disk without prefix (e.g., 'uploads/gallery/...')
                    $mediaUrl = \Illuminate\Support\Facades\Storage::url($p);
                }
            @endphp
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100">
                    @if($item->media_type === 'image')
                        <img src="{{ $mediaUrl }}" class="card-img-top" alt="{{ $item->title }}" style="object-fit: cover; height: 180px;">
                    @else
                        <video class="w-100" controls style="height: 180px; object-fit: cover;">
                            <source src="{{ $mediaUrl }}" type="video/mp4">
                        </video>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title mb-1">{{ $item->title }}</h6>
                        <div class="text-muted small mb-2">{{ $item->media_type === 'image' ? 'Gambar' : 'Video' }} • {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</div>
                        <p class="card-text text-truncate">{{ $item->description }}</p>
                        <div class="mt-auto d-flex justify-content-between">
                            <a href="{{ route('galleries.show', $item) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('galleries.edit', $item) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('galleries.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center text-muted py-5">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p class="mb-0">Belum ada item galeri</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
