@extends('layouts.app')

@section('title', 'Riwayat Login')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-history me-2"></i>
            Riwayat Login
        </h2>
        <a href="{{ route('login-histories.print', request()->query()) }}" target="_blank" class="btn btn-outline-secondary">
            <i class="fas fa-print me-2"></i>
            Cetak
        </a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('login-histories.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Pengguna</label>
                    <select name="user_id" class="form-select">
                        <option value="">Semua</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ request('user_id')==$u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->role }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">IP Address</label>
                    <input type="text" name="ip_address" class="form-control" value="{{ request('ip_address') }}" placeholder="contoh: 127.0.0.1">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sampai</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-secondary" type="submit"><i class="fas fa-filter me-2"></i>Filter</button>
                    <a href="{{ route('login-histories.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                            <th>Waktu Login</th>
                            <th>Waktu Logout</th>
                            <th>Pengguna</th>
                            <th>IP</th>
                            <th>User Agent</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($histories as $index => $h)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ optional($h->login_at)->format('d/m/Y H:i') }}</td>
                                <td>{{ optional($h->logout_at)->format('d/m/Y H:i') ?? '-' }}</td>
                                <td>{{ optional($h->user)->name }} ({{ optional($h->user)->role }})</td>
                                <td>{{ $h->ip_address }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($h->user_agent, 40) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p class="mb-0">Belum ada riwayat login</p>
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
