@extends('layouts.app')

@section('title', 'Detail Surat Keluar')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-envelope me-2"></i>
            Detail Surat Keluar
        </h2>
        <div>
            <a href="{{ route('outgoing-letters.edit', $outgoingLetter) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>
                Edit
            </a>
            <a href="{{ route('outgoing-letters.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informasi Surat</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="180"><strong>Nomor Surat:</strong></td>
                            <td>{{ $outgoingLetter->letter_number }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Surat:</strong></td>
                            <td>{{ \Carbon\Carbon::parse($outgoingLetter->letter_date)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Perihal:</strong></td>
                            <td>{{ $outgoingLetter->subject }}</td>
                        </tr>
                        <tr>
                            <td><strong>Klasifikasi:</strong></td>
                            <td>
                                <span class="badge bg-info">{{ $outgoingLetter->classification->name }}</span>
                                <small class="text-muted">({{ $outgoingLetter->classification->code }})</small>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Keterangan:</strong></td>
                            <td>{{ $outgoingLetter->description ?: 'Tidak ada' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Lampiran</h5>
                </div>
                <div class="card-body">
                    @if($outgoingLetter->file_path)
                        <a href="{{ asset($outgoingLetter->file_path) }}" target="_blank" class="btn btn-outline-secondary">
                            <i class="fas fa-paperclip me-2"></i>
                            Buka Lampiran
                        </a>
                    @else
                        <p class="text-muted mb-0">Tidak ada lampiran</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Penerima</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="140"><strong>Nama:</strong></td>
                            <td>{{ $outgoingLetter->recipient_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Alamat:</strong></td>
                            <td>{{ $outgoingLetter->recipient_address ?: 'Tidak ada' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Meta</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="140"><strong>Dibuat Oleh:</strong></td>
                            <td>{{ $outgoingLetter->creator->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Dibuat:</strong></td>
                            <td>{{ $outgoingLetter->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Diperbarui:</strong></td>
                            <td>{{ $outgoingLetter->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
