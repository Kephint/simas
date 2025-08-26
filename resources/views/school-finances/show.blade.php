@extends('layouts.app')

@section('title', 'Detail Transaksi Keuangan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-receipt me-2"></i>
            Detail Transaksi Keuangan
        </h2>
        <div>
            <a href="{{ route('school-finances.edit', $schoolFinance) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>
                Edit
            </a>
            <a href="{{ route('school-finances.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informasi Transaksi</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="180"><strong>Tanggal:</strong></td>
                            <td>{{ \Carbon\Carbon::parse($schoolFinance->transaction_date)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jenis:</strong></td>
                            <td>
                                @if($schoolFinance->transaction_type === 'income')
                                    <span class="badge bg-success">Pemasukan</span>
                                @else
                                    <span class="badge bg-danger">Pengeluaran</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Kategori:</strong></td>
                            <td>{{ $schoolFinance->category }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jumlah:</strong></td>
                            <td><strong>Rp {{ number_format($schoolFinance->amount, 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <td><strong>No. Bukti / Kwitansi:</strong></td>
                            <td>{{ $schoolFinance->receipt_number ?: 'Tidak ada' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Keterangan:</strong></td>
                            <td>{{ $schoolFinance->description ?: 'Tidak ada' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Meta</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="180"><strong>Dibuat Oleh:</strong></td>
                            <td>{{ $schoolFinance->creator->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Dibuat:</strong></td>
                            <td>{{ $schoolFinance->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Diperbarui:</strong></td>
                            <td>{{ $schoolFinance->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
