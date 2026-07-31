@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang, ' . auth()->user()->name . '!')

@section('content')
{{-- Stat Cards --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format($totalBooks) }}</div>
        <div class="stat-card-label">Total Buku</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format($totalMembers) }}</div>
        <div class="stat-card-label">Total Anggota</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format($activeBorrowings) }}</div>
        <div class="stat-card-label">Peminjaman Aktif</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format($overdueCount) }}</div>
        <div class="stat-card-label">Terlambat</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-header">
            <div class="stat-card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format($booksAvailable) }}</div>
        <div class="stat-card-label">Buku Tersedia</div>
    </div>
</div>

{{-- Charts & Tables --}}
<div class="grid-2">
    {{-- Monthly Chart --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3>Tren Peminjaman</h3>
                <p>6 bulan terakhir</p>
            </div>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="borrowingChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Category Distribution --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3>Distribusi Kategori</h3>
                <p>Jumlah buku per kategori</p>
            </div>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div style="margin-top:20px;"></div>

<div class="grid-2">
    {{-- Popular Books --}}
    <div class="card">
        <div class="card-header">
            <h3>Buku Populer</h3>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Dipinjam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($popularBooks as $book)
                        <tr>
                            <td>
                                <div class="table-user">
                                    <div class="table-user-info">
                                        <div class="name">{{ $book->judul }}</div>
                                        <div class="sub">{{ $book->pengarang }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-primary">{{ $book->borrow_count }}x</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Recent Borrowings --}}
    <div class="card">
        <div class="card-header">
            <h3>Peminjaman Terbaru</h3>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Buku</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBorrowings as $b)
                        <tr>
                            <td>{{ $b->user->name }}</td>
                            <td>{{ Str::limit($b->book->judul, 25) }}</td>
                            <td><span class="badge badge-{{ $b->status_badge }}">{{ $b->status_label }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly borrowing chart
    const monthlyCtx = document.getElementById('borrowingChart');
    if (monthlyCtx) {
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_column($monthlyData, 'month')) !!},
                datasets: [{
                    label: 'Peminjaman',
                    data: {!! json_encode(array_column($monthlyData, 'count')) !!},
                    backgroundColor: 'rgba(108, 92, 231, 0.2)',
                    borderColor: '#6C5CE7',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, color: '#9CA3C2' },
                        grid: { color: 'rgba(156, 163, 194, 0.1)' }
                    },
                    x: {
                        ticks: { color: '#9CA3C2' },
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // Category distribution chart
    const catCtx = document.getElementById('categoryChart');
    if (catCtx) {
        const catColors = ['#6C5CE7', '#0984E3', '#00CEC9', '#00B894', '#FDCB6E', '#E17055', '#A29BFE', '#74B9FF'];
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($categoryData->pluck('nama')) !!},
                datasets: [{
                    data: {!! json_encode($categoryData->pluck('books_count')) !!},
                    backgroundColor: catColors.slice(0, {{ $categoryData->count() }}),
                    borderWidth: 0,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 16, usePointStyle: true, pointStyleWidth: 8, color: '#9CA3C2', font: { size: 12 } }
                    }
                },
                cutout: '65%',
            }
        });
    }
});
</script>
@endpush
