# Activity Uc3 Buku

```mermaid
stateDiagram-v2
    [*] --> Buka_Menu_Buku
    Buka_Menu_Buku --> Klik_Tambah_Buku
    Klik_Tambah_Buku --> Isi_Form_Buku
    Isi_Form_Buku --> Klik_Simpan
    Klik_Simpan --> Validasi_Form

    state Validasi_Form {
        [*] --> Cek_Wajib_Isi
        Cek_Wajib_Isi --> Lolos : Data Lengkap
        Cek_Wajib_Isi --> Gagal : Ada yang kosong
    }

    Gagal --> Tampilkan_Error
    Lolos --> Upload_Gambar_Sampul
    Upload_Gambar_Sampul --> Simpan_Data_Buku
    Simpan_Data_Buku --> Pesan_Sukses

    Tampilkan_Error --> [*]
    Pesan_Sukses --> [*]
```
