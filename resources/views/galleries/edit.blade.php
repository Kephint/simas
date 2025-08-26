@extends('layouts.app')

@section('title', 'Edit Item Galeri')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-edit me-2"></i>
            Edit Item Galeri
        </h2>
        <a href="{{ route('galleries.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="title" class="form-label">Judul <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $gallery->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $gallery->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Preview</label>
                    <div class="border rounded p-2 mb-2">
                        @if($gallery->media_type === 'image')
                            <img src="{{ Storage::url($gallery->file_path) }}" class="img-fluid" style="max-height:200px; object-fit:cover;">
                        @else
                            <video class="w-100" controls style="max-height:200px; object-fit:cover;">
                                <source src="{{ Storage::url($gallery->file_path) }}" type="video/mp4">
                            </video>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label for="file" class="form-label">Ganti File (opsional)</label>
                    <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept="image/*,video/*">
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="media_type" class="form-label">Jenis Media</label>
                    <select class="form-select @error('media_type') is-invalid @enderror" id="media_type" name="media_type">
                        <option value="image" {{ old('media_type', $gallery->media_type)==='image' ? 'selected' : '' }}>Gambar</option>
                        <option value="video" {{ old('media_type', $gallery->media_type)==='video' ? 'selected' : '' }}>Video</option>
                    </select>
                    @error('media_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $gallery->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Aktif</label>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('galleries.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
