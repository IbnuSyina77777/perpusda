# Activity Uc6 Pengaturan

```mermaid
stateDiagram-v2
    [*] --> Buka_Menu_Pengaturan
    Buka_Menu_Pengaturan --> Ubah_Warna_Tema
    Ubah_Warna_Tema --> Upload_Logo_Atau_Background
    Upload_Logo_Atau_Background --> Klik_Simpan
    Klik_Simpan --> Hapus_Gambar_Lama_Jika_Ada
    Hapus_Gambar_Lama_Jika_Ada --> Simpan_Data_Baru
    Simpan_Data_Baru --> Sukses
    Sukses --> [*]
```
