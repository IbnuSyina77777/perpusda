# Activity Uc7 Katalog

```mermaid
stateDiagram-v2
    [*] --> Buka_Halaman_Katalog
    Buka_Halaman_Katalog --> Ketik_Kata_Kunci
    Ketik_Kata_Kunci --> Tekan_Cari
    Tekan_Cari --> Sistem_Query_Database
    
    state Sistem_Query_Database {
        [*] --> Cek_Hasil
        Cek_Hasil --> Ditemukan : Baris > 0
        Cek_Hasil --> Kosong : Baris == 0
    }
    
    Ditemukan --> Tampilkan_Grid_Buku
    Kosong --> Tampilkan_Pesan_Tidak_Ada
    
    Tampilkan_Grid_Buku --> [*]
    Tampilkan_Pesan_Tidak_Ada --> [*]
```
