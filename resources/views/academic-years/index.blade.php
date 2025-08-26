@extends('layouts.app')

@section('title', 'Tahun Pelajaran')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-calendar-alt me-2"></i>
            Tahun Pelajaran
        </h2>
        <a href="{{ route('academic-years.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            Tambah Tahun Ajaran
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
                            <th>Nama Tahun Ajaran</th>
                            <th>Semester</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th>Jumlah Rombel</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($academicYears as $index => $academicYear)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $academicYear->name }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $academicYear->semester }}</span>
                                </td>
                                <td>
                                    <div>{{ \Carbon\Carbon::parse($academicYear->start_date)->format('d/m/Y') }}</div>
                                    <small class="text-muted">s/d {{ \Carbon\Carbon::parse($academicYear->end_date)->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    @if($academicYear->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $academicYear->studyGroups->count() }} Rombel</span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('academic-years.show', $academicYear) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('academic-years.edit', $academicYear) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('academic-years.destroy', $academicYear) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tahun ajaran ini? Semua data terkait akan terpengaruh.')">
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
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                        <p class="mb-0">Belum ada data tahun ajaran</p>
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

