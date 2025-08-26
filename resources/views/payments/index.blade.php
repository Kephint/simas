@extends('layouts.app')

@section('title', 'Pembayaran Siswa')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-credit-card me-2"></i>
            Pembayaran Siswa
        </h2>
        <div class="d-flex gap-2">
            <a href="{{ route('payments.print', request()->query()) }}" target="_blank" class="btn btn-outline-secondary">
                <i class="fas fa-print me-2"></i>
                Cetak
            </a>
            <a href="{{ route('payments.export', request()->query()) }}" class="btn btn-success">
                <i class="fas fa-file-export me-2"></i>
                Export CSV
            </a>
            <a href="{{ route('payments.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>
                Tambah Pembayaran
            </a>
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
            <form method="GET" action="{{ route('payments.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Siswa</label>
                    <select name="student_id" class="form-select">
                        <option value="">Semua</option>
                        @isset($students)
                            @foreach($students as $s)
                                <option value="{{ $s->id }}" {{ (request('student_id')==$s->id) ? 'selected' : '' }}>{{ $s->name }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        <option value="paid" {{ request('status')==='paid' ? 'selected' : '' }}>Lunas</option>
                        <option value="pending" {{ request('status')==='pending' ? 'selected' : '' }}>Pending</option>
                        <option value="cancelled" {{ request('status')==='cancelled' ? 'selected' : '' }}>Batal</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jenis Pembayaran</label>
                    <input type="text" class="form-control" name="payment_type" value="{{ request('payment_type') }}" placeholder="SPP, DSP, dsb">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" class="form-control" name="date_from" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sampai</label>
                    <input type="date" class="form-control" name="date_to" value="{{ request('date_to') }}">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-secondary" type="submit"><i class="fas fa-filter me-2"></i>Filter</button>
                    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                            <th>Nomor Kwitansi</th>
                            <th>Siswa</th>
                            <th>Jenis</th>
                            <th>Metode</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $index => $payment)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') }}</td>
                                <td><span class="badge bg-secondary">{{ $payment->receipt_number }}</span></td>
                                <td>
                                    <div>{{ $payment->student->name }}</div>
                                    <small class="text-muted">NIS: {{ $payment->student->nis }}</small>
                                </td>
                                <td>{{ $payment->payment_type }}</td>
                                <td>{{ $payment->payment_method }}</td>
                                <td><strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></td>
                                <td>
                                    @if($payment->status === 'paid')
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($payment->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Batal</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('payments.destroy', $payment) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pembayaran ini?')">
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
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p class="mb-0">Belum ada data pembayaran</p>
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
