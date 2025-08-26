@extends('layouts.app')

@section('title', 'Detail Rombongan Belajar')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-users me-2"></i>
            Detail Rombongan Belajar
        </h2>
        <div>
            <a href="{{ route('study-groups.edit', $studyGroup) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>
                Edit
            </a>
            <a href="{{ route('study-groups.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-1">{{ $studyGroup->name }}</h4>
                    <p class="text-muted mb-2">Kode: <span class="badge bg-secondary">{{ $studyGroup->code }}</span></p>
                    <p class="mb-2">Jenjang: <span class="badge bg-primary">{{ $studyGroup->grade_level }}</span></p>

                    <div class="mb-2">Tahun Ajaran:<br>
                        @if($studyGroup->academicYear)
                            <span class="badge bg-info">{{ $studyGroup->academicYear->name }}</span>
                            <small class="text-muted">({{ $studyGroup->academicYear->semester }})</small>
                        @else
                            <span class="badge bg-warning">Tidak ada</span>
                        @endif
                    </div>

                    <div class="mb-2">
                        Kapasitas: {{ $studyGroup->students->count() }}/{{ $studyGroup->capacity }}
                        @php
                            $percentage = $studyGroup->capacity > 0 ? ($studyGroup->students->count() / $studyGroup->capacity) * 100 : 0;
                            $widthClass = $percentage >= 100 ? 'w-100' : ($percentage >= 75 ? 'w-75' : ($percentage >= 50 ? 'w-50' : ($percentage > 0 ? 'w-25' : 'w-0')));
                        @endphp
                        <div class="progress mt-1" style="height: 8px;">
                            <div class="progress-bar {{ $percentage >= 90 ? 'bg-danger' : ($percentage >= 75 ? 'bg-warning' : 'bg-success') }} {{ $widthClass }}"></div>
                        </div>
                    </div>

                    <div>Status:
                        @if($studyGroup->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Tidak Aktif</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">Deskripsi</h6>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $studyGroup->description ?: 'Tidak ada deskripsi' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-graduate me-2"></i>
                        Daftar Siswa
                    </h5>
                </div>
                <div class="card-body">
                    @if($studyGroup->students->count() === 0)
                        <p class="text-muted mb-0">Belum ada siswa di rombel ini.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>NIS</th>
                                        <th>Nama</th>
                                        <th>JK</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($studyGroup->students as $index => $student)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $student->nis }}</td>
                                            <td>{{ $student->name }}</td>
                                            <td>{{ $student->gender === 'L' ? 'L' : 'P' }}</td>
                                            <td>{{ $student->email }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
