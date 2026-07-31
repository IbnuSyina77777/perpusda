# Activity Uc2 Anggota

```mermaid
stateDiagram-v2
    [*] --> Buka_Menu_Anggota
    Buka_Menu_Anggota --> Klik_Tombol_Import
    Klik_Tombol_Import --> Upload_File_Excel
    Upload_File_Excel --> Validasi_Sistem

    state Validasi_Sistem {
        [*] --> Cek_Format_File
        Cek_Format_File --> Valid : Sesuai Template
        Cek_Format_File --> Invalid : Format Salah
    }

    Invalid --> Tampilkan_Error
    Valid --> Looping_Data_Excel
    Looping_Data_Excel --> Simpan_Ke_Database
    Simpan_Ke_Database --> Tampilkan_Pesan_Sukses
    
    Tampilkan_Error --> [*]
    Tampilkan_Pesan_Sukses --> [*]
```
