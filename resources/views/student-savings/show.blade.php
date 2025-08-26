@extends('layouts.app')

@section('title', 'Detail Transaksi Tabungan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-piggy-bank me-2"></i>
            Detail Transaksi Tabungan
        </h2>
        <div>
            <a href="{{ route('student-savings.edit', $studentSaving) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>
                Edit
            </a>
            <a href="{{ route('student-savings.index') }}" class="btn btn-secondary">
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
                            <td>{{ \Carbon\Carbon::parse($studentSaving->transaction_date)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jenis:</strong></td>
                            <td>
                                @if($studentSaving->transaction_type === 'deposit')
                                    <span class="badge bg-success">Setor</span>
                                @else
                                    <span class="badge bg-danger">Tarik</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Jumlah:</strong></td>
                            <td><strong>Rp {{ number_format($studentSaving->amount, 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Keterangan:</strong></td>
                            <td>{{ $studentSaving->description ?: 'Tidak ada' }}</td>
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
                            <td>{{ $studentSaving->student->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>NIS:</strong></td>
                            <td>{{ $studentSaving->student->nis }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td>{{ $studentSaving->student->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Telepon:</strong></td>
                            <td>{{ $studentSaving->student->phone ?: 'Tidak ada' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
