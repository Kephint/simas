@extends('layouts.app')

@section('title', 'Keuangan Sekolah')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-chart-line me-2"></i>
            Keuangan Sekolah
        </h2>
        <div class="d-flex gap-2">
            <a href="{{ route('school-finances.print', request()->query()) }}" target="_blank" class="btn btn-outline-secondary">
                <i class="fas fa-print me-2"></i>
                Cetak
            </a>
            <a href="{{ route('school-finances.export', request()->query()) }}" class="btn btn-success">
                <i class="fas fa-file-export me-2"></i>
                Export CSV
            </a>
            <a href="{{ route('school-finances.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>
                Tambah Transaksi
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="text-muted">Total Pemasukan</div>
                    <div class="h4 text-success mt-2">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="text-muted">Total Pengeluaran</div>
                    <div class="h4 text-danger mt-2">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="text-muted">Saldo</div>
                    <div class="h4 {{ $balance >= 0 ? 'text-success' : 'text-danger' }} mt-2">Rp {{ number_format($balance, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('school-finances.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Jenis</label>
                    <select name="transaction_type" class="form-select">
                        <option value="">Semua</option>
                        <option value="income" {{ request('transaction_type')==='income' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="expense" {{ request('transaction_type')==='expense' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" class="form-control" name="category" value="{{ request('category') }}" placeholder="Kategori">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" class="form-control" name="date_from" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai</label>
                    <input type="date" class="form-control" name="date_to" value="{{ request('date_to') }}">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-secondary" type="submit"><i class="fas fa-filter me-2"></i>Filter</button>
                    <a href="{{ route('school-finances.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($finances as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->transaction_date)->format('d/m/Y') }}</td>
                                <td>
                                    @if($item->transaction_type === 'income')
                                        <span class="badge bg-success">Pemasukan</span>
                                    @else
                                        <span class="badge bg-danger">Pengeluaran</span>
                                    @endif
                                </td>
                                <td>{{ $item->category }}</td>
                                <td><strong>Rp {{ number_format($item->amount, 0, ',', '.') }}</strong></td>
                                <td>{{ \Illuminate\Support\Str::limit($item->description, 60) }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('school-finances.show', $item) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('school-finances.edit', $item) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('school-finances.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus transaksi ini?')">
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
                                        <p class="mb-0">Belum ada transaksi</p>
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
