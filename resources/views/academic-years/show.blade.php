@extends('layouts.app')

@section('title', 'Detail Tahun Ajaran')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-calendar-alt me-2"></i>
            Detail Tahun Ajaran
        </h2>
        <div>
            <a href="{{ route('academic-years.edit', $academicYear) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>
                Edit
            </a>
            <a href="{{ route('academic-years.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 120px; height: 120px;">
                        <i class="fas fa-calendar-alt fa-4x text-white"></i>
                    </div>
                    
                    <h4 class="mb-1">{{ $academicYear->name }}</h4>
                    <p class="text-muted mb-2">{{ $academicYear->semester }}</p>
                    
                    @if($academicYear->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Tidak Aktif</span>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Informasi Umum
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status:</span>
                        <span class="fw-bold">
                            @if($academicYear->is_active)
                                <span class="text-success">Aktif</span>
                            @else
                                <span class="text-secondary">Tidak Aktif</span>
                            @endif
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Dibuat:</span>
                        <span>{{ $academicYear->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Diperbarui:</span>
                        <span>{{ $academicYear->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar me-2"></i>
                        Detail Tahun Ajaran
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>Nama:</strong></td>
                                    <td>{{ $academicYear->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Semester:</strong></td>
                                    <td>
                                        <span class="badge bg-info">{{ $academicYear->semester }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal Mulai:</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($academicYear->start_date)->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal Selesai:</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($academicYear->end_date)->format('d/m/Y') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>Durasi:</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($academicYear->start_date)->diffInDays($academicYear->end_date) }} hari</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($academicYear->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah Rombel:</strong></td>
                                    <td>
                                        <span class="badge bg-primary">{{ $academicYear->studyGroups->count() }} Rombel</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah Siswa:</strong></td>
                                    <td>
                                        @php
                                            $totalStudents = $academicYear->studyGroups->sum(function($studyGroup) {
                                                return $studyGroup->students->count();
                                            });
                                        @endphp
                                        <span class="badge bg-info">{{ $totalStudents }} Siswa</span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            @if($academicYear->studyGroups->count() > 0)
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>
                        Rombongan Belajar
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Rombel</th>
                                    <th>Kode</th>
                                    <th>Jenjang</th>
                                    <th>Kapasitas</th>
                                    <th>Jumlah Siswa</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($academicYear->studyGroups as $index => $studyGroup)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $studyGroup->name }}</strong>
                                        </td>
                                        <td>{{ $studyGroup->code }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $studyGroup->grade_level }}</span>
                                        </td>
                                        <td>{{ $studyGroup->capacity }} siswa</td>
                                        <td>
                                            <span class="badge bg-info">{{ $studyGroup->students->count() }} siswa</span>
                                        </td>
                                        <td>
                                            @if($studyGroup->is_active)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-danger">Tidak Aktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @else
            <div class="card mt-3">
                <div class="card-body text-center">
                    <div class="text-muted">
                        <i class="fas fa-users fa-3x mb-3"></i>
                        <p class="mb-0">Belum ada rombongan belajar untuk tahun ajaran ini</p>
                        <a href="{{ route('study-groups.create') }}" class="btn btn-primary mt-2">
                            <i class="fas fa-plus me-2"></i>
                            Tambah Rombongan Belajar
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

