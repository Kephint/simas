@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-user me-2"></i>
            Detail Siswa
        </h2>
        <div>
            <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>
                Edit
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    @if($student->photo)
                        <img src="{{ asset($student->photo) }}" alt="Foto Siswa" class="rounded-circle mb-3" style="width: 200px; height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 200px; height: 200px;">
                            <i class="fas fa-user fa-4x text-white"></i>
                        </div>
                    @endif
                    
                    <h4 class="mb-1">{{ $student->name }}</h4>
                    <p class="text-muted mb-2">NIS: {{ $student->nis }}</p>
                    
                    @if($student->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-danger">Tidak Aktif</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Informasi Pribadi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>NIS:</strong></td>
                                    <td>{{ $student->nis }}</td>
                                </tr>
                                <tr>
                                    <td><strong>NISN:</strong></td>
                                    <td>{{ $student->nisn }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama:</strong></td>
                                    <td>{{ $student->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $student->email ?: 'Tidak ada' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Telepon:</strong></td>
                                    <td>{{ $student->phone ?: 'Tidak ada' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat:</strong></td>
                                    <td>{{ $student->address }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>Tempat Lahir:</strong></td>
                                    <td>{{ $student->place_of_birth }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal Lahir:</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($student->date_of_birth)->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jenis Kelamin:</strong></td>
                                    <td>
                                        @if($student->gender == 'L')
                                            <span class="badge bg-primary">Laki-laki</span>
                                        @else
                                            <span class="badge bg-pink">Perempuan</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Agama:</strong></td>
                                    <td>{{ $student->religion }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Ayah:</strong></td>
                                    <td>{{ $student->father_name ?: 'Tidak ada' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Ibu:</strong></td>
                                    <td>{{ $student->mother_name ?: 'Tidak ada' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-graduation-cap me-2"></i>
                        Informasi Akademik
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>Rombongan Belajar:</strong></td>
                                    <td>
                                        @if($student->studyGroup)
                                            <span class="badge bg-info">{{ $student->studyGroup->name }}</span>
                                            <br><small class="text-muted">{{ $student->studyGroup->grade_level }}</small>
                                        @else
                                            <span class="badge bg-secondary">Belum ada rombel</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($student->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>Dibuat:</strong></td>
                                    <td>{{ $student->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Diperbarui:</strong></td>
                                    <td>{{ $student->updated_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Usia:</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($student->date_of_birth)->age }} tahun</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            @if($student->studyGroup)
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>
                        Informasi Rombongan Belajar
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>Nama Rombel:</strong></td>
                                    <td>{{ $student->studyGroup->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Kode:</strong></td>
                                    <td>{{ $student->studyGroup->code }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jenjang:</strong></td>
                                    <td>{{ $student->studyGroup->grade_level }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>Kapasitas:</strong></td>
                                    <td>{{ $student->studyGroup->capacity }} siswa</td>
                                </tr>
                                <tr>
                                    <td><strong>Tahun Ajaran:</strong></td>
                                    <td>{{ $student->studyGroup->academicYear->name ?? 'Tidak ada' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($student->studyGroup->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

