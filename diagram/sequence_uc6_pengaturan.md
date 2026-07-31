# Sequence Uc6 Pengaturan

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant View
    participant Controller
    participant Storage
    participant Database

    Admin->>View: Ubah konfigurasi & Upload file gambar
    Admin->>View: Klik "Simpan Pengaturan"
    View->>Controller: POST /settings
    
    opt Jika ada file gambar baru (Logo/Bg)
        Controller->>Database: GET setting lama
        Database-->>Controller: Return path lama
        Controller->>Storage: Hapus file gambar lama
        Controller->>Storage: Simpan gambar baru
        Storage-->>Controller: Return path baru
    end
    
    Controller->>Database: UPDATE settings (key, value)
    Database-->>Controller: Success
    Controller-->>View: Redirect /settings with Success
    View-->>Admin: Tampilkan "Pengaturan berhasil diperbarui"
```
