@extends('layouts.app')

@section('title', 'Detail Pengumuman')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-bullhorn me-2"></i>
            Detail Pengumuman
        </h2>
        <div>
            <a href="{{ route('announcements.edit', $announcement) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>
                Edit
            </a>
            <a href="{{ route('announcements.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-1">{{ $announcement->title }}</h4>
                    <div class="text-muted small">
                        <i class="fas fa-user me-1"></i> {{ $announcement->creator->name }}
                        <span class="mx-2">•</span>
                        <i class="fas fa-calendar me-1"></i> {{ $announcement->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>
                <div>
                    @if($announcement->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </div>
            </div>
            <hr>
            <div class="mt-3">
                {!! nl2br(e($announcement->content)) !!}
            </div>
        </div>
    </div>
</div>
@endsection
