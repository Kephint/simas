@extends('layouts.app')

@section('title', 'Rombongan Belajar')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-users me-2"></i>
            Rombongan Belajar
        </h2>
        <a href="{{ route('study-groups.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            Tambah Rombongan Belajar
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Rombel</th>
                            <th>Kode</th>
                            <th>Tahun Ajaran</th>
                            <th>Jenjang</th>
                            <th>Kapasitas</th>
                            <th>Jumlah Siswa</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($studyGroups as $index => $studyGroup)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $studyGroup->name }}</strong>
                                    @if($studyGroup->description)
                                        <br><small class="text-muted">{{ $studyGroup->description }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $studyGroup->code }}</span>
                                </td>
                                <td>
                                    @if($studyGroup->academicYear)
                                        <span class="badge bg-info">{{ $studyGroup->academicYear->name }}</span>
                                        <br><small class="text-muted">{{ $studyGroup->academicYear->semester }}</small>
                                    @else
                                        <span class="badge bg-warning">Tidak ada tahun ajaran</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $studyGroup->grade_level }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span>{{ $studyGroup->students->count() }}/{{ $studyGroup->capacity }}</span>
                                        @php
                                            $percentage = $studyGroup->capacity > 0 ? ($studyGroup->students->count() / $studyGroup->capacity) * 100 : 0;
                                            $widthClass = $percentage >= 100 ? 'w-100' : ($percentage >= 75 ? 'w-75' : ($percentage >= 50 ? 'w-50' : ($percentage > 0 ? 'w-25' : 'w-0')));
                                        @endphp
                                        <div class="progress ms-2" style="width: 60px; height: 6px;">
                                            <div class="progress-bar {{ $percentage >= 90 ? 'bg-danger' : ($percentage >= 75 ? 'bg-warning' : 'bg-success') }} {{ $widthClass }}"></div>
                                        </div>
                                    </div>
                                </td>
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
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('study-groups.show', $studyGroup) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('study-groups.edit', $studyGroup) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('study-groups.destroy', $studyGroup) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus rombongan belajar ini? Semua siswa yang terkait akan terpengaruh.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-users fa-3x mb-3"></i>
                                        <p class="mb-0">Belum ada data rombongan belajar</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
