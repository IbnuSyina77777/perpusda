# Use Case Diagram

Berikut adalah Use Case Diagram untuk aplikasi Perpustakaan Digital SMK Dharma Agung, yang digambarkan menggunakan *flowchart* Mermaid.

```mermaid
flowchart LR
    %% Pengaturan Gaya (Opsional untuk estetika)
    classDef actor fill:#f9f9f9,stroke:#333,stroke-width:2px,shape:circle;
    classDef usecase fill:#e1f5fe,stroke:#03a9f4,stroke-width:2px,shape:pill;

    %% Aktor
    Admin((Admin)):::actor
    Siswa((Siswa)):::actor
    Guru((Guru)):::actor

    %% Use Cases
    UC1([Login / Autentikasi]):::usecase
    UC2([Kelola Anggota <br>Import/Export Excel]):::usecase
    UC3([Kelola Buku & Kategori <br>Import/Export Excel]):::usecase
    UC4([Proses Peminjaman & Pengembalian]):::usecase
    UC5([Cetak Laporan PDF]):::usecase
    UC6([Ubah Pengaturan Aplikasi <br>Tema & Logo]):::usecase
    UC7([Lihat Katalog Buku]):::usecase
    UC8([Lihat Riwayat Peminjaman]):::usecase

    %% Relasi Admin
    Admin --> UC1
    Admin --> UC2
    Admin --> UC3
    Admin --> UC4
    Admin --> UC5
    Admin --> UC6

    %% Relasi Siswa
    Siswa --> UC1
    Siswa --> UC7
    Siswa --> UC8

    %% Relasi Guru
    Guru --> UC1
    Guru --> UC7
    Guru --> UC8
```
