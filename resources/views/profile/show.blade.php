@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-user me-2"></i>
            Profil
        </h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Password (opsional)</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" name="password_confirmation">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Foto Profil</label>
                    <input type="file" class="form-control @error('profile_photo') is-invalid @enderror" name="profile_photo" accept="image/*">
                    @error('profile_photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="form-text text-muted">Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.</small>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    @if($user->profile_photo)
                        @php
                            $photoUrl = $user->profile_photo;
                            if (str_starts_with($photoUrl, 'storage/')) {
                                $photoUrl = asset($photoUrl);
                            } elseif (str_starts_with($photoUrl, 'public/')) {
                                $photoUrl = asset('storage/' . substr($photoUrl, 7));
                            } else {
                                $photoUrl = Storage::url($photoUrl);
                            }
                        @endphp
                        <img src="{{ $photoUrl }}" alt="Foto Profil" class="rounded" style="height:80px; width:80px; object-fit:cover; border: 2px solid #dee2e6;">
                    @else
                        <div class="d-flex align-items-center justify-content-center rounded" style="height:80px; width:80px; background-color: #f8f9fa; border: 2px solid #dee2e6;">
                            <i class="fas fa-user-circle fa-2x text-secondary"></i>
                        </div>
                    @endif
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-save me-2"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

