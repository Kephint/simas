@extends('layouts.app')

@section('title', 'Tambah Surat Masuk')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-plus me-2"></i>
            Tambah Surat Masuk
        </h2>
        <a href="{{ route('incoming-letters.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('incoming-letters.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="letter_number" class="form-label">No. Surat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('letter_number') is-invalid @enderror" id="letter_number" name="letter_number" value="{{ old('letter_number') }}" required>
                                @error('letter_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="letter_date" class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('letter_date') is-invalid @enderror" id="letter_date" name="letter_date" value="{{ old('letter_date') }}" required>
                                @error('letter_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="sender_name" class="form-label">Nama Pengirim <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('sender_name') is-invalid @enderror" id="sender_name" name="sender_name" value="{{ old('sender_name') }}" required>
                                @error('sender_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sender_address" class="form-label">Alamat Pengirim</label>
                                <input type="text" class="form-control @error('sender_address') is-invalid @enderror" id="sender_address" name="sender_address" value="{{ old('sender_address') }}">
                                @error('sender_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Perihal <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Keterangan</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="classification_id" class="form-label">Klasifikasi <span class="text-danger">*</span></label>
                            <select class="form-select @error('classification_id') is-invalid @enderror" id="classification_id" name="classification_id" required>
                                <option value="">Pilih Klasifikasi</option>
                                @foreach($classifications as $class)
                                    <option value="{{ $class->id }}" {{ old('classification_id') == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }} ({{ $class->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('classification_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="file" class="form-label">Lampiran (PDF/JPG/PNG/DOC) - max 5MB</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            File lampiran opsional. Format yang didukung: PDF, JPG, PNG, DOC, DOCX.
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('incoming-letters.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
