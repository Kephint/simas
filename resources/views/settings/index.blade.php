@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-cog me-2"></i>
            Pengaturan Sistem
        </h2>
        <form action="{{ route('settings.reset-branding') }}" method="POST" onsubmit="return confirm('Kembalikan logo dan warna ke default?')">
            @csrf
            <button type="submit" class="btn btn-outline-danger">
                <i class="fas fa-undo me-2"></i> Reset Branding
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><strong>Tahun Pelajaran Aktif</strong></div>
                    <div class="card-body">
                        <label class="form-label">Pilih Tahun Pelajaran</label>
                        <select name="active_academic_year_id" class="form-select">
                            <option value="">Tidak ditentukan</option>
                            @foreach($years as $y)
                                <option value="{{ $y->id }}" {{ (string)$active_academic_year_id === (string)$y->id ? 'selected' : '' }}>{{ $y->name }} - {{ ucfirst($y->semester) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><strong>Pola Penomoran Surat</strong></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Prefix/Kode Surat</label>
                            <input type="text" class="form-control @error('letter_prefix') is-invalid @enderror" name="letter_prefix" value="{{ old('letter_prefix', $letter_prefix) }}" required>
                            @error('letter_prefix')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Reset Penomoran</label>
                            <select name="letter_reset" class="form-select">
                                <option value="month" {{ $letter_reset==='month' ? 'selected' : '' }}>Bulanan</option>
                                <option value="year" {{ $letter_reset==='year' ? 'selected' : '' }}>Tahunan</option>
                                <option value="never" {{ $letter_reset==='never' ? 'selected' : '' }}>Tidak pernah</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><strong>Tema & Branding</strong></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Warna Utama</label>
                                <input type="color" class="form-control form-control-color" name="theme_primary" value="{{ old('theme_primary', $theme_primary) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Warna Aksen</label>
                                <input type="color" class="form-control form-control-color" name="theme_accent" value="{{ old('theme_accent', $theme_accent) }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Logo Navbar</label>
                                <input type="file" class="form-control" name="navbar_logo" accept="image/*">
                                @if($navbar_logo)
                                    <img src="{{ $navbar_logo }}" class="mt-2" style="height:40px;">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-primary" type="submit"><i class="fas fa-save me-2"></i>Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection

@section('title', 'Pengaturan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-cog me-2"></i>
            Pengaturan Sistem
        </h2>
        <form action="{{ route('settings.reset-branding') }}" method="POST" onsubmit="return confirm('Kembalikan logo dan warna ke default?')">
            @csrf
            <button type="submit" class="btn btn-outline-danger">
                <i class="fas fa-undo me-2"></i> Reset Branding
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><strong>Tahun Pelajaran Aktif</strong></div>
                    <div class="card-body">
                        <label class="form-label">Pilih Tahun Pelajaran</label>
                        <select name="active_academic_year_id" class="form-select">
                            <option value="">Tidak ditentukan</option>
                            @foreach($years as $y)
                                <option value="{{ $y->id }}" {{ (string)$active_academic_year_id === (string)$y->id ? 'selected' : '' }}>{{ $y->name }} - {{ ucfirst($y->semester) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><strong>Pola Penomoran Surat</strong></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Prefix/Kode Surat</label>
                            <input type="text" class="form-control @error('letter_prefix') is-invalid @enderror" name="letter_prefix" value="{{ old('letter_prefix', $letter_prefix) }}" required>
                            @error('letter_prefix')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Reset Penomoran</label>
                            <select name="letter_reset" class="form-select">
                                <option value="month" {{ $letter_reset==='month' ? 'selected' : '' }}>Bulanan</option>
                                <option value="year" {{ $letter_reset==='year' ? 'selected' : '' }}>Tahunan</option>
                                <option value="never" {{ $letter_reset==='never' ? 'selected' : '' }}>Tidak pernah</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><strong>Tema & Branding</strong></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Warna Utama</label>
                                <input type="color" class="form-control form-control-color" name="theme_primary" value="{{ old('theme_primary', $theme_primary) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Warna Aksen</label>
                                <input type="color" class="form-control form-control-color" name="theme_accent" value="{{ old('theme_accent', $theme_accent) }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Logo Navbar</label>
                                <input type="file" class="form-control" name="navbar_logo" accept="image/*">
                                @if($navbar_logo)
                                    <img src="{{ $navbar_logo }}" class="mt-2" style="height:40px;">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-primary" type="submit"><i class="fas fa-save me-2"></i>Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection


