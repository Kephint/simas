@extends('layouts.app')

@section('title', 'Detail Galeri')

@section('content')
@php($p = $gallery->file_path)
@php($mediaUrl = \Illuminate\Support\Str::startsWith($p, 'public/') ? Storage::url($p) : (\Illuminate\Support\Str::startsWith($p, 'storage/') ? asset($p) : Storage::url($p)))
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-image me-2"></i>
            Detail Galeri
        </h2>
        <div>
            <a href="{{ route('galleries.edit', $gallery) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>
                Edit
            </a>
            <a href="{{ route('galleries.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="mb-2">{{ $gallery->title }}</h5>
            <div class="text-muted small mb-3">{{ $gallery->media_type === 'image' ? 'Gambar' : 'Video' }} • {{ $gallery->is_active ? 'Aktif' : 'Nonaktif' }}</div>

            <div class="mb-3">
                @if($gallery->media_type === 'image')
                    <img src="{{ $mediaUrl }}" class="img-fluid rounded" alt="{{ $gallery->title }}">
                @else
                    <video class="w-100" controls>
                        <source src="{{ $mediaUrl }}" type="video/mp4">
                    </video>
                @endif
            </div>

            @if($gallery->description)
                <div class="mb-3">
                    {!! nl2br(e($gallery->description)) !!}
                </div>
            @endif

            <div class="text-muted small">
                <i class="fas fa-user me-1"></i> {{ $gallery->creator->name }}
                <span class="mx-2">•</span>
                <i class="fas fa-calendar me-1"></i> {{ $gallery->created_at->format('d/m/Y H:i') }}
            </div>
        </div>
    </div>
</div>
@endsection

@endsection
