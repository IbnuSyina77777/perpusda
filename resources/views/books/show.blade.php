@extends('layouts.app')

@section('title', 'Detail Buku')
@section('page-title', 'Detail Buku')
@section('page-subtitle', $book->judul)

@section('content')
<div class="page-header">
    <div>
        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm" style="margin-bottom:12px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Kembali
        </a>
    </div>
    @if(auth()->user()->isAdmin())
    <div class="btn-group">
        <a href="{{ route('books.edit', $book) }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Edit Buku
        </a>
    </div>
    @endif
</div>

<div class="card" style="margin-bottom:24px;">
    <div class="card-body">
        <div class="detail-header">
            <div class="detail-cover">
                @if($book->cover)
                    <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->judul }}">
                @else
                    <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--primary),var(--secondary));display:flex;align-items:center;justify-content:center;color:white;font-size:48px;">📖</div>
                @endif
            </div>
            <div class="detail-info">
                <h1>{{ $book->judul }}</h1>
                <div class="detail-meta">
                    <span class="badge badge-info">{{ $book->category->nama }}</span>
                    <span class="badge badge-secondary">{{ $book->kode_buku }}</span>
                    <span class="badge badge-{{ $book->stock_status === 'available' ? 'success' : ($book->stock_status === 'low' ? 'warning' : 'danger') }}">
                        Stok: {{ $book->jumlah_tersedia }} dari {{ $book->jumlah_total }}
                    </span>
                </div>
                
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:20px;margin:24px 0;">
                    <div>
                        <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">Pengarang</div>
                        <div style="font-weight:600;color:var(--text-primary);">{{ $book->pengarang }}</div>
                    </div>
                    <div>
                        <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">Penerbit</div>
                        <div style="font-weight:600;color:var(--text-primary);">{{ $book->penerbit }}</div>
                    </div>
                    <div>
                        <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">Tahun Terbit</div>
                        <div style="font-weight:600;color:var(--text-primary);">{{ $book->tahun_terbit }}</div>
                    </div>
                    <div>
                        <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">ISBN</div>
                        <div style="font-weight:600;color:var(--text-primary);">{{ $book->isbn ?: '-' }}</div>
                    </div>
                    <div>
                        <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">Lokasi Rak</div>
                        <div style="font-weight:600;color:var(--text-primary);">{{ $book->lokasi_rak ?: '-' }}</div>
                    </div>
                </div>

                <div>
                    <div style="font-size:12px;color:var(--text-muted);margin-bottom:8px;">Deskripsi</div>
                    <p style="color:var(--text-secondary);line-height:1.6;">{{ $book->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<div class="card">
    <div class="card-header">
        <h3>Riwayat Peminjaman Buku</h3>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBorrowings as $b)
                    <tr>
                        <td>
                            <div class="table-user">
                                <div class="avatar-placeholder" style="width:32px;height:32px;font-size:11px;">{{ $b->user->initials }}</div>
                                <div class="table-user-info">
                                    <div class="name">{{ $b->user->name }}</div>
                                    <div class="sub">{{ $b->user->nis_nip ?: '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $b->tanggal_pinjam->format('d M Y') }}</td>
                        <td><span class="badge badge-{{ $b->status_badge }}">{{ $b->status_label }}</span></td>
                        <td>Rp {{ number_format($b->denda, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada riwayat peminjaman untuk buku ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@endsection
