# Activity Uc1 Login

```mermaid
stateDiagram-v2
    [*] --> Buka_Halaman_Login
    Buka_Halaman_Login --> Isi_Kredensial
    Isi_Kredensial --> Klik_Login
    Klik_Login --> Validasi_Sistem
    
    state Validasi_Sistem {
        [*] --> Cek_Database
        Cek_Database --> Valid : Kredensial Benar
        Cek_Database --> Invalid : Kredensial Salah
    }
    Valid --> Tampilkan_Dashboard
    Invalid --> Kembali_Ke_Login_Dengan_Error
    Tampilkan_Dashboard --> [*]
    Kembali_Ke_Login_Dengan_Error --> [*]
```
