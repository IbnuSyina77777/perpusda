# Activity Uc4 Sirkulasi

```mermaid
stateDiagram-v2
    [*] --> Buka_Data_Peminjaman
    Buka_Data_Peminjaman --> Cari_Peminjaman_Siswa
    Cari_Peminjaman_Siswa --> Klik_Tombol_Kembalikan
    Klik_Tombol_Kembalikan --> Konfirmasi_Pengembalian
    Konfirmasi_Pengembalian --> Update_Status_DB
    Update_Status_DB --> Tambah_Stok_Buku
    Tambah_Stok_Buku --> Tampilkan_Sukses
    Tampilkan_Sukses --> [*]
```
