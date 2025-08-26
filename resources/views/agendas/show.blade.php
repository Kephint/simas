@extends('layouts.app')

@section('title', 'Detail Agenda')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-book me-2"></i>
            Detail Agenda
        </h2>
        <div>
            <a href="{{ route('agendas.edit', $agenda) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>
                Edit
            </a>
            <a href="{{ route('agendas.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="mb-2"><strong>Tanggal:</strong> {{ $agenda->event_date->format('d/m/Y') }}</div>
                    <div class="mb-2"><strong>Waktu:</strong> {{ $agenda->start_time ? $agenda->start_time . ' - ' . ($agenda->end_time ?? '-') : '-' }}</div>
                    <div class="mb-2"><strong>Judul:</strong> {{ $agenda->title }}</div>
                    <div class="mb-2"><strong>Lokasi:</strong> {{ $agenda->location ?? '-' }}</div>
                </div>
                <div class="col-md-6 text-md-end">
                    @if($agenda->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </div>
            </div>
            <hr>
            <div class="mt-3">
                <h5>Deskripsi</h5>
                <div>{!! nl2br(e($agenda->description)) !!}</div>
            </div>
            <hr>
            <div class="text-muted small">
                <i class="fas fa-user me-1"></i> {{ $agenda->creator->name }}
                <span class="mx-2">•</span>
                <i class="fas fa-calendar me-1"></i> {{ $agenda->created_at->format('d/m/Y H:i') }}
            </div>
        </div>
    </div>
</div>
@endsection
