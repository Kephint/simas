@extends('layouts.app')

@section('title', 'Surat Masuk')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-envelope-open me-2"></i>
            Surat Masuk
        </h2>
        <div class="d-flex gap-2">
            <a href="{{ route('incoming-letters.print', request()->query()) }}" target="_blank" class="btn btn-outline-secondary">
                <i class="fas fa-print me-2"></i>
                Cetak
            </a>
            <a href="{{ route('incoming-letters.export', request()->query()) }}" class="btn btn-success">
                <i class="fas fa-file-export me-2"></i>
                Export CSV
            </a>
            <a href="{{ route('incoming-letters.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>
                Tambah Surat Masuk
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
            <form method="GET" action="{{ route('incoming-letters.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Klasifikasi</label>
                    <select name="classification_id" class="form-select">
                        <option value="">Semua</option>
                        @isset($classifications)
                            @foreach($classifications as $c)
                                <option value="{{ $c->id }}" {{ request('classification_id')==$c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">No. Surat</label>
                    <input type="text" name="letter_number" class="form-control" value="{{ request('letter_number') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pengirim</label>
                    <input type="text" name="sender_name" class="form-control" value="{{ request('sender_name') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Perihal</label>
                    <input type="text" name="subject" class="form-control" value="{{ request('subject') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-secondary" type="submit"><i class="fas fa-filter me-2"></i>Filter</button>
                    <a href="{{ route('incoming-letters.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                            <th>No. Surat</th>
                            <th>Tgl Surat</th>
                            <th>Pengirim</th>
                            <th>Perihal</th>
                            <th>Klasifikasi</th>
                            <th>Lampiran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($incomingLetters as $index => $letter)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $letter->letter_number }}</td>
                                <td>{{ \Carbon\Carbon::parse($letter->letter_date)->format('d/m/Y') }}</td>
                                <td>
                                    <div>{{ $letter->sender_name }}</div>
                                    <small class="text-muted">{{ $letter->sender_address }}</small>
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit($letter->subject, 60) }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $letter->classification->name }}</span>
                                </td>
                                <td>
                                    @if($letter->file_path)
                                        <a href="{{ asset($letter->file_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-paperclip me-1"></i> File
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('incoming-letters.show', $letter) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('incoming-letters.edit', $letter) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('incoming-letters.destroy', $letter) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus surat ini?')">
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
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p class="mb-0">Belum ada surat masuk</p>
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
