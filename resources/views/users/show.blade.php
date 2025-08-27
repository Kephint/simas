@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-user me-2"></i>
            Detail Pengguna
        </h2>
        <div>
            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>
                Edit
            </a>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-3 text-center">
                    @if($user->profile_photo)
                        <img src="{{ asset($user->profile_photo) }}" class="rounded img-fluid" alt="{{ $user->name }}" style="max-width: 200px; height: auto;">
                    @else
                        <i class="fas fa-user-circle fa-6x text-secondary"></i>
                    @endif
                </div>
                <div class="col-md-9">
                    <div class="mb-2"><strong>Nama:</strong> {{ $user->name }}</div>
                    <div class="mb-2"><strong>Email:</strong> {{ $user->email }}</div>
                    <div class="mb-2"><strong>Role:</strong> {{ ucfirst($user->role) }}</div>
                    <div class="mb-2"><strong>Status:</strong> {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</div>
                    <div class="mb-2"><strong>Telepon:</strong> {{ $user->phone ?? '-' }}</div>
                    <div class="mb-2"><strong>Alamat:</strong> {{ $user->address ?? '-' }}</div>
                    <div class="text-muted small">Dibuat: {{ $user->created_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
