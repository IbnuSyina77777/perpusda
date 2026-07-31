# Activity Diagram

Berikut adalah Activity Diagram untuk proses utama dalam aplikasi, yaitu **Peminjaman Buku**, menggunakan format State Diagram dari Mermaid.

```mermaid
stateDiagram-v2
    direction TB
    
    [*] --> Buka_Menu_Peminjaman : Admin Login
    Buka_Menu_Peminjaman --> Pilih_Anggota_Dan_Buku : Admin memilih dari dropdown
    Pilih_Anggota_Dan_Buku --> Klik_Tombol_Pinjam
    Klik_Tombol_Pinjam --> Validasi_Sistem : Sistem Memproses

    state Validasi_Sistem {
        direction LR
        [*] --> Cek_Stok
        
        Cek_Stok --> Cek_Status_Peminjaman_Sama : Stok > 0
        Cek_Stok --> Stok_Habis : Stok == 0
        
        Cek_Status_Peminjaman_Sama --> Lolos_Validasi : Belum Pinjam Buku Ini
        Cek_Status_Peminjaman_Sama --> Sedang_Dipinjam : Masih Meminjam Buku Ini
        
        Stok_Habis --> Gagal
        Sedang_Dipinjam --> Gagal
        Lolos_Validasi --> Berhasil
    }
    
    Gagal --> Tampilkan_Pesan_Error
    Berhasil --> Sistem_Kurangi_Stok
    
    Sistem_Kurangi_Stok --> Sistem_Catat_Peminjaman
    Sistem_Catat_Peminjaman --> Tampilkan_Pesan_Sukses
    
    Tampilkan_Pesan_Error --> [*]
    Tampilkan_Pesan_Sukses --> [*]
```
