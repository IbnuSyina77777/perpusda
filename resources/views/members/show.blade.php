@extends('layouts.app')

@section('title', 'Detail Anggota')
@section('page-title', 'Detail Anggota')
@section('page-subtitle', $member->name)

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('members.index') }}" class="btn btn-secondary btn-sm" style="margin-bottom:12px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Kembali
        </a>
    </div>
    <div class="btn-group">
        <a href="{{ route('members.edit', $member) }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Edit Data
        </a>
    </div>
</div>

<div class="grid-2">
    {{-- Profil Anggota --}}
    <div class="card">
        <div class="card-body">
            <div style="display:flex;align-items:flex-start;gap:24px;">
                @if($member->foto)
                    <img src="{{ asset('storage/' . $member->foto) }}" alt="{{ $member->name }}" style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:4px solid var(--bg-secondary);box-shadow:var(--shadow-md);">
                @else
                    <div class="avatar-placeholder" style="width:120px;height:120px;font-size:32px;border:4px solid var(--bg-secondary);box-shadow:var(--shadow-md);">{{ $member->initials }}</div>
                @endif
                
                <div style="flex:1;">
                    <h2 style="font-size:24px;font-weight:700;margin-bottom:4px;">{{ $member->name }}</h2>
                    <div style="color:var(--text-secondary);font-size:14px;margin-bottom:12px;">{{ $member->email }}</div>
                    
                    <span class="badge badge-{{ $member->role === 'guru' ? 'primary' : 'info' }}" style="margin-bottom:16px;">
                        {{ ucfirst($member->role) }}
                    </span>
                    
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:16px;">
                        <div>
                            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;">NIS/NIP</div>
                            <div style="font-weight:500;">{{ $member->nis_nip ?: '-' }}</div>
                        </div>
                        <div>
                            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;">No. Telepon</div>
                            <div style="font-weight:500;">{{ $member->no_telp ?: '-' }}</div>
                        </div>
                        
                        @if($member->role === 'siswa')
                        <div>
                            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;">Tingkat</div>
                            <div style="font-weight:500;text-transform:uppercase;">{{ $member->tingkat ?: '-' }}</div>
                        </div>
                        <div>
                            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;">Kelas</div>
                            <div style="font-weight:500;">{{ $member->kelas ?: '-' }}</div>
                        </div>
                        
                        @if($member->jurusan)
                        <div>
                            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;">{{ $member->tingkat === 'smk' ? 'Jurusan' : 'Rombel' }}</div>
                            <div style="font-weight:500;">{{ $member->jurusan }}</div>
                        </div>
                        @endif
                        @endif
                        
                        <div style="grid-column:1/-1;">
                            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;">Alamat</div>
                            <div style="font-weight:500;line-height:1.5;">{{ $member->alamat ?: '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Anggota (Digital) --}}
    <div class="card" style="background:linear-gradient(135deg, var(--primary), var(--accent));color:white;border:none;">
        <div class="card-body" style="display:flex;flex-direction:column;height:100%;justify-content:space-between;position:relative;overflow:hidden;">
            {{-- Background Patterns --}}
            <div style="position:absolute;top:-50px;right:-50px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,0.1);"></div>
            <div style="position:absolute;bottom:-30px;left:-30px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,0.1);"></div>
            
            <div style="position:relative;z-index:1;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:24px;">
                    <div>
                        <div style="font-size:11px;opacity:0.8;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">KARTU ANGGOTA PERPUSTAKAAN</div>
                        <div style="font-weight:800;font-size:18px;">SMK Dharma Agung</div>
                    </div>
                    <div style="width:40px;height:40px;background:rgba(255,255,255,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;backdrop-filter:blur(4px);">
                        📚
                    </div>
                </div>
                
                <div style="display:flex;gap:16px;">
                    @if($member->foto)
                        <img src="{{ asset('storage/' . $member->foto) }}" style="width:70px;height:90px;object-fit:cover;border-radius:6px;border:2px solid rgba(255,255,255,0.3);">
                    @else
                        <div style="width:70px;height:90px;background:rgba(255,255,255,0.2);border-radius:6px;display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,0.3);">👤</div>
                    @endif
                    <div>
                        <div style="font-weight:700;font-size:18px;margin-bottom:4px;text-shadow:0 2px 4px rgba(0,0,0,0.2);">{{ $member->name }}</div>
                        <div style="opacity:0.9;font-size:13px;margin-bottom:2px;">{{ $member->nis_nip ?: 'N/A' }}</div>
                        <div style="opacity:0.9;font-size:13px;">{{ $member->role === 'siswa' ? strtoupper($member->tingkat) . ' ' . $member->kelas . ($member->jurusan ? ' ' . $member->jurusan : '') : 'Guru' }}</div>
                    </div>
                </div>
            </div>
            
            <div style="position:relative;z-index:1;margin-top:24px;border-top:1px solid rgba(255,255,255,0.2);padding-top:12px;display:flex;justify-content:space-between;align-items:center;">
                <div style="font-size:10px;opacity:0.8;">Berlaku selama menjadi warga sekolah</div>
                {{-- Mock Barcode --}}
                <div style="display:flex;gap:2px;height:24px;align-items:center;">
                    @for($i = 0; $i < 20; $i++)
                        <div style="width:{{ rand(1,3) }}px;height:100%;background:white;opacity:0.9;"></div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Riwayat Peminjaman --}}
<div class="card" style="margin-top:24px;">
    <div class="card-header">
        <h3>Riwayat Peminjaman ({{ $member->name }})</h3>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $b)
                    <tr>
                        <td>
                            <div style="font-weight:600;">{{ Str::limit($b->book->judul, 40) }}</div>
                            <div style="font-size:12px;color:var(--text-muted);">{{ $b->book->kode_buku }}</div>
                        </td>
                        <td>{{ $b->tanggal_pinjam->format('d M Y') }}</td>
                        <td>{{ $b->tanggal_harus_kembali->format('d M Y') }}</td>
                        <td><span class="badge badge-{{ $b->status_badge }}">{{ $b->status_label }}</span></td>
                        <td>
                            @if($b->denda > 0)
                                <span style="color:var(--danger);font-weight:600;">Rp {{ number_format($b->denda, 0, ',', '.') }}</span>
                            @else
                                <span style="color:var(--text-muted);">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:var(--text-muted);padding:24px;">Belum ada riwayat peminjaman.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($borrowings->hasPages())
    <div class="card-footer">
        {{ $borrowings->links() }}
    </div>
    @endif
</div>
@endsection
