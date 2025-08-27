@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <form method="GET" action="{{ route('dashboard') }}" class="d-flex justify-content-end mb-3">
        <div class="input-group" style="max-width: 280px;">
            <label class="input-group-text" for="period">Periode</label>
            <select class="form-select" id="period" name="period" onchange="this.form.submit()">
                <option value="today" {{ ($period ?? '')==='today' ? 'selected' : '' }}>Hari ini</option>
                <option value="7d" {{ ($period ?? '')==='7d' ? 'selected' : '' }}>7 hari</option>
                <option value="30d" {{ ($period ?? '30d')==='30d' ? 'selected' : '' }}>30 hari</option>
                <option value="all" {{ ($period ?? '')==='all' ? 'selected' : '' }}>Semua</option>
            </select>
        </div>
    </form>

    <!-- Quick Stats Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <a href="{{ route('incoming-letters.index') }}" class="text-decoration-none d-block">
                <div class="stat-card" style="background: linear-gradient(135deg, #20bf6b, #0fb9b1); border-left-color: #20bf6b; height: 120px;">
                    <div class="d-flex align-items-center h-100">
                        <div class="stat-icon text-white me-3">
                            <i class="fas fa-envelope fa-2x"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="stat-number text-white h3 mb-1">{{ $totalIncomingLetters }}</div>
                            <div class="stat-label text-white-50">Surat Masuk</div>
                        </div>
                        <a href="{{ route('incoming-letters.create') }}" class="btn btn-sm btn-light">+ Tambah</a>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('outgoing-letters.index') }}" class="text-decoration-none d-block">
                <div class="stat-card" style="background: linear-gradient(135deg, #e74c3c, #c0392b); border-left-color: #e74c3c; height: 120px;">
                    <div class="d-flex align-items-center h-100">
                        <div class="stat-icon text-white me-3">
                            <i class="fas fa-envelope-open fa-2x"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="stat-number text-white h3 mb-1">{{ $totalOutgoingLetters }}</div>
                            <div class="stat-label text-white-50">Surat Keluar</div>
                        </div>
                        <a href="{{ route('outgoing-letters.create') }}" class="btn btn-sm btn-light">+ Tambah</a>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('letter-classifications.index') }}" class="text-decoration-none d-block">
                <div class="stat-card" style="background: linear-gradient(135deg, #2ecc71, #27ae60); border-left-color: #2ecc71; height: 120px;">
                    <div class="d-flex align-items-center h-100">
                        <div class="stat-icon text-white me-3">
                            <i class="fas fa-layer-group fa-2x"></i>
                        </div>
                        <div>
                            <div class="stat-number text-white h3 mb-1">{{ $totalClassifications }}</div>
                            <div class="stat-label text-white-50">Klasifikasi</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('users.index') }}" class="text-decoration-none d-block">
                <div class="stat-card" style="background: linear-gradient(135deg, #f39c12, #e67e22); border-left-color: #f39c12; height: 120px;">
                    <div class="d-flex align-items-center h-100">
                        <div class="stat-icon text-white me-3">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <div>
                            <div class="stat-number text-white h3 mb-1">{{ $totalUsers }}</div>
                            <div class="stat-label text-white-50">Pengguna</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row">
        <!-- School Data Summary -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Rekap Data Sekolah</h5>
                    <div class="d-none d-md-block small text-muted">Periode: {{ ($period ?? '30d') }}</div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('teachers.index') }}" class="text-decoration-none d-block">
                                <div class="stat-card" style="background: linear-gradient(135deg, #20bf6b, #0fb9b1); border-left-color: #20bf6b; height: 140px;">
                                    <div class="d-flex align-items-center h-100">
                                        <div class="stat-icon text-white me-3">
                                            <i class="fas fa-graduation-cap fa-2x"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="stat-number text-white h4 mb-1">{{ $totalTeachers }} Guru</div>
                                            <div class="stat-label text-white-50 mb-2">Total Guru</div>
                                            <span class="btn btn-sm btn-light">Lihat Guru</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('teachers.index') }}" class="text-decoration-none d-block">
                                <div class="stat-card" style="background: linear-gradient(135deg, #2ecc71, #27ae60); border-left-color: #2ecc71; height: 140px;">
                                    <div class="d-flex align-items-center h-100">
                                        <div class="stat-icon text-white me-3">
                                            <i class="fas fa-user-tie fa-2x"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="stat-number text-white h4 mb-1">{{ $totalEducationStaff }} Tendik</div>
                                            <div class="stat-label text-white-50 mb-2">Total Tendik</div>
                                            <span class="btn btn-sm btn-light">Lihat GTK</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('students.index') }}" class="text-decoration-none d-block">
                                <div class="stat-card" style="background: linear-gradient(135deg, #f39c12, #e67e22); border-left-color: #f39c12; height: 140px;">
                                    <div class="d-flex align-items-center h-100">
                                        <div class="stat-icon text-white me-3">
                                            <i class="fas fa-user-graduate fa-2x"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="stat-number text-white h4 mb-1">{{ $totalStudents }} Peserta Didik</div>
                                            <div class="stat-label text-white-50 mb-2">Total Peserta Didik</div>
                                            <span class="btn btn-sm btn-light">Lihat Siswa</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('study-groups.index') }}" class="text-decoration-none d-block">
                                <div class="stat-card" style="background: linear-gradient(135deg, #e74c3c, #c0392b); border-left-color: #e74c3c; height: 140px;">
                                    <div class="d-flex align-items-center h-100">
                                        <div class="stat-icon text-white me-3">
                                            <i class="fas fa-users fa-2x"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="stat-number text-white h4 mb-1">{{ $totalStudyGroups }} Rombel</div>
                                            <div class="stat-label text-white-50 mb-2">Total Rombel</div>
                                            <span class="btn btn-sm btn-light">Lihat Rombel</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- School Finance with trend (constrained) -->
        <div class="col-md-4">
            <div class="card" style="max-height: 380px;">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-dollar-sign me-2"></i>
                        Keuangan Sekolah
                    </h5>
                </div>
                <div class="card-body" style="display: flex; flex-direction: column; gap: 12px; overflow: hidden;">
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Jumlah Pemasukan:</span>
                            <strong class="text-success h6 mb-0">Rp {{ number_format($totalIncome, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Jumlah Pengeluaran:</span>
                            <strong class="text-danger h6 mb-0">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    <div style="height: 110px;">
                        <canvas id="financeSparkline"></canvas>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Saldo:</span>
                            <strong class="{{ $balance >= 0 ? 'text-success' : 'text-danger' }} h5 mb-0">
                                Rp {{ number_format($balance, 0, ',', '.') }}
                            </strong>
                        </div>
                    </div>
                    <div>
                        <a href="{{ route('school-finances.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-arrow-right me-2"></i>
                            Kelola Keuangan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Information Panels -->
    <div class="row mt-4">
        <!-- Announcements -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bullhorn me-2"></i>
                        Pengumuman Terbaru
                    </h5>
                    <a href="{{ route('announcements.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @if($latestAnnouncement)
                        <h6 class="mb-1">{{ $latestAnnouncement->title }}</h6>
                        <div class="text-muted small mb-2">{{ optional($latestAnnouncement->created_at)->format('d/m/Y H:i') }}</div>
                        <div class="text-muted">{!! nl2br(e(\Illuminate\Support\Str::limit($latestAnnouncement->content, 200))) !!}</div>
                    @else
                        <p class="text-muted mb-0">Belum ada pengumuman aktif.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-stream me-2"></i>
                        Aktivitas Terbaru
                    </h5>
                </div>
                <div class="card-body">
                    @if(!empty($recentActivities))
                        <ul class="list-unstyled mb-0">
                            @foreach($recentActivities as $act)
                                <li class="mb-3">
                                    <a href="{{ $act['url'] }}" class="text-decoration-none">
                                        <div class="d-flex align-items-start">
                                            <div class="me-2">
                                                @if($act['type']==='incoming')
                                                    <span class="badge bg-success"><i class="fas fa-envelope"></i></span>
                                                @elseif($act['type']==='outgoing')
                                                    <span class="badge bg-danger"><i class="fas fa-envelope-open"></i></span>
                                                @else
                                                    <span class="badge bg-primary"><i class="fas fa-dollar-sign"></i></span>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $act['title'] }}</div>
                                                <div class="text-muted small">{{ $act['when']->diffForHumans() }}</div>
                                                <div class="small">{{ $act['desc'] }}</div>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted mb-0">Belum ada aktivitas.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Persist period selection -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('period');
        if (!select) return;
        const currentPeriod = "{{ $period ?? '30d' }}";
        const saved = localStorage.getItem('dashPeriod');
        if (saved && saved !== currentPeriod) {
            select.value = saved;
            select.form && select.form.submit();
            return;
        }
        select.addEventListener('change', function () {
            localStorage.setItem('dashPeriod', this.value);
        });
    });
</script>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script id="finance-data" type="application/json">{"labels":{{ json_encode($trendLabels ?? []) }},"income":{{ json_encode($trendIncome ?? []) }},"expense":{{ json_encode($trendExpense ?? []) }}}</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('financeSparkline');
        if (!ctx) return;
        const financeDataEl = document.getElementById('finance-data');
        let labels = [], income = [], expense = [];
        if (financeDataEl && financeDataEl.textContent) {
            try {
                const parsed = JSON.parse(financeDataEl.textContent);
                labels = parsed.labels || [];
                income = parsed.income || [];
                expense = parsed.expense || [];
            } catch (e) {}
        }

        new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: income,
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22, 163, 74, 0.15)',
                        tension: 0.3,
                        pointRadius: 0,
                        borderWidth: 2,
                        fill: true,
                    },
                    {
                        label: 'Pengeluaran',
                        data: expense,
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.15)',
                        tension: 0.3,
                        pointRadius: 0,
                        borderWidth: 2,
                        fill: true,
                    }
                ]
            },
            options: {
                plugins: { legend: { display: false } },
                responsive: true,
                maintainAspectRatio: false,
                elements: { line: { cubicInterpolationMode: 'monotone' } },
                scales: { x: { display: false }, y: { display: false } },
            }
        });
    });
</script>

<!-- Welcome Modal -->
@if(session('welcome_message'))
<div class="modal fade" id="welcomeModal" tabindex="-1" aria-labelledby="welcomeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--primary-color); color: white; border-bottom: none;">
                <h5 class="modal-title" id="welcomeModalLabel">
                    <i class="fas fa-hand-wave me-2"></i>{{ session('welcome_message')['title'] }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="fas fa-user-circle fa-4x mb-3" style="color: var(--primary-color);"></i>
                </div>
                <h6 class="mb-3">{{ session('welcome_message')['message'] }}</h6>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <div class="text-muted small">Waktu Login</div>
                            <div class="fw-semibold">{{ session('welcome_message')['time'] }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small">Tanggal</div>
                        <div class="fw-semibold">{{ session('welcome_message')['date'] }}</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn" style="background: var(--primary-color); color: white; border: none;" data-bs-dismiss="modal">
                    <i class="fas fa-check me-2"></i>Baik, Terima Kasih!
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const welcomeModal = new bootstrap.Modal(document.getElementById('welcomeModal'));
        welcomeModal.show();
    });
</script>
@endif
@endsection
