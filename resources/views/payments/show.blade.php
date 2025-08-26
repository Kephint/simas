@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-credit-card me-2"></i>
            Detail Pembayaran
        </h2>
        <div>
            <a href="{{ route('payments.edit', $payment) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>
                Edit
            </a>
            <a href="{{ route('payments.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informasi Pembayaran</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="180"><strong>Tanggal:</strong></td>
                            <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>No. Kwitansi:</strong></td>
                            <td><span class="badge bg-secondary">{{ $payment->receipt_number }}</span></td>
                        </tr>
                        <tr>
                            <td><strong>Jenis:</strong></td>
                            <td>{{ $payment->payment_type }}</td>
                        </tr>
                        <tr>
                            <td><strong>Metode:</strong></td>
                            <td>{{ $payment->payment_method }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jumlah:</strong></td>
                            <td><strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                @if($payment->status === 'paid')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($payment->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge bg-danger">Batal</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Keterangan:</strong></td>
                            <td>{{ $payment->description ?: 'Tidak ada' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informasi Siswa</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="180"><strong>Nama:</strong></td>
                            <td>{{ $payment->student->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>NIS:</strong></td>
                            <td>{{ $payment->student->nis }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td>{{ $payment->student->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Telepon:</strong></td>
                            <td>{{ $payment->student->phone ?: 'Tidak ada' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Meta</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="180"><strong>Dibuat Oleh:</strong></td>
                            <td>{{ $payment->creator->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Dibuat:</strong></td>
                            <td>{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Diperbarui:</strong></td>
                            <td>{{ $payment->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
