@extends('layouts.app')

@section('title', 'Katalog Buku')
@section('page-title', 'Katalog Buku')
@section('page-subtitle', 'Jelajahi koleksi perpustakaan')

@section('content')
<div class="card" style="margin-bottom:24px;">
    <div class="card-body">
        <form method="GET" class="filter-bar" style="margin-bottom:0;">
            <div class="search-box">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" placeholder="Cari judul buku atau pengarang..." value="{{ request('search') }}">
            </div>
            <select name="category" class="form-control" style="width:auto;min-width:180px;">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->nama }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Cari Buku</button>
            @if(request()->hasAny(['search', 'category']))
                <a href="{{ route('catalog') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="book-grid">
    @forelse($books as $book)
    <a href="{{ route('books.show', $book) }}" class="book-card" style="display:block;text-decoration:none;">
        <div class="book-card-cover">
            @if($book->cover)
                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->judul }}">
            @else
                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:white;font-size:32px;">📖</div>
            @endif
            <div class="book-card-badge">
                <span class="badge badge-info">{{ $book->category->nama }}</span>
            </div>
        </div>
        <div class="book-card-body">
            <h4>{{ $book->judul }}</h4>
            <div class="author">{{ $book->pengarang }}</div>
            <div class="stock {{ $book->stock_status }}">
                {{ $book->jumlah_tersedia > 0 ? 'Tersedia ' . $book->jumlah_tersedia . ' buku' : 'Sedang tidak tersedia' }}
            </div>
        </div>
    </a>
    @empty
    <div style="grid-column:1/-1;">
        <div class="empty-state">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <h3>Buku tidak ditemukan</h3>
            <p>Coba gunakan kata kunci lain atau hapus filter</p>
        </div>
    </div>
    @endforelse
</div>

@if($books->hasPages())
<div class="card" style="margin-top:24px;">
    <div class="card-body" style="padding:8px 24px;">
        <div class="pagination-info" style="margin-bottom:12px;">
            Menampilkan {{ $books->firstItem() }}-{{ $books->lastItem() }} dari {{ $books->total() }} buku
        </div>
        {{ $books->links() }}
    </div>
</div>
@endif
@endsection
