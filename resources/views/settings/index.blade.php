@extends('layouts.app')

@section('title', 'Pengaturan Aplikasi')
@section('page-title', 'Pengaturan')
@section('page-subtitle', 'Sesuaikan tampilan dan informasi aplikasi')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <h3>Form Pengaturan</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Nama Aplikasi</label>
                <input type="text" name="app_name" class="form-control @error('app_name') is-invalid @enderror" value="{{ old('app_name', $settings['app_name'] ?? 'Perpustakaan Digital SMK Dharma Agung') }}" placeholder="Contoh: Perpustakaan Digital SMK...">
                @error('app_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Warna Tema Utama (Background & Aksen)</label>
                <div style="display:flex; gap:12px; align-items:center;">
                    <input type="color" name="primary_color" id="primary_color" class="form-control" style="width: 80px; height: 42px; padding: 4px; cursor: pointer;" value="{{ old('primary_color', $settings['primary_color'] ?? '#6C5CE7') }}">
                    <span style="font-size: 13px; color: var(--text-secondary);">Pilih warna HEX untuk mengubah tema tampilan aplikasi (tombol, sidebar aksen, background autentikasi).</span>
                </div>
                @error('primary_color')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group" style="margin-top:24px;">
                <label class="form-label">Logo Aplikasi</label>
                @if(isset($settings['app_logo']) && $settings['app_logo'])
                    <div style="margin-bottom:12px; background:var(--bg-secondary); padding:16px; border-radius:8px; display:inline-block;">
                        <img src="{{ asset('storage/' . $settings['app_logo']) }}" alt="Logo Saat Ini" style="max-height:80px;">
                    </div>
                @endif
                <div class="file-upload">
                    <input type="file" name="app_logo" accept="image/*" style="display:none;" id="app_logo_input">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    <p>Klik atau drag & drop untuk mengubah logo<br><span class="browse">Pilih File Baru</span> (max 2MB, format gambar)</p>
                </div>
                @error('app_logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group" style="margin-top:24px;">
                <label class="form-label">Background Halaman Login</label>
                @if(isset($settings['login_bg']) && $settings['login_bg'])
                    <div style="margin-bottom:12px; background:var(--bg-secondary); padding:16px; border-radius:8px; display:inline-block;">
                        <img src="{{ asset('storage/' . $settings['login_bg']) }}" alt="Background Saat Ini" style="max-height:120px; border-radius:6px; object-fit:cover;">
                    </div>
                @endif
                <div class="file-upload">
                    <input type="file" name="login_bg" accept="image/*" style="display:none;" id="login_bg_input">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    <p>Klik atau drag & drop untuk mengubah foto background login<br><span class="browse">Pilih File Baru</span> (max 5MB, format gambar)</p>
                </div>
                @error('login_bg')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="btn-group" style="margin-top:24px;">
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
