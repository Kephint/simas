@extends('layouts.app')

@section('title', 'Tabungan Siswa')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-piggy-bank me-2"></i>
            Tabungan Siswa
        </h2>
        <a href="{{ route('student-savings.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            Tambah Transaksi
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
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($savings as $index => $saving)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($saving->transaction_date)->format('d/m/Y') }}</td>
                                <td>
                                    <div>{{ $saving->student->name }}</div>
                                    <small class="text-muted">NIS: {{ $saving->student->nis }}</small>
                                </td>
                                <td>
                                    @if($saving->transaction_type === 'deposit')
                                        <span class="badge bg-success">Setor</span>
                                    @else
                                        <span class="badge bg-danger">Tarik</span>
                                    @endif
                                </td>
                                <td><strong>Rp {{ number_format($saving->amount, 0, ',', '.') }}</strong></td>
                                <td>{{ \Illuminate\Support\Str::limit($saving->description, 50) }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('student-savings.show', $saving) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('student-savings.edit', $saving) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('student-savings.destroy', $saving) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus transaksi ini?')">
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
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p class="mb-0">Belum ada transaksi tabungan</p>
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
