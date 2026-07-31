# Sequence Uc1 Login

```mermaid
sequenceDiagram
    autonumber
    actor Pengguna
    participant View
    participant Controller
    participant Database

    Pengguna->>View: Buka halaman login
    View-->>Pengguna: Tampilkan form login
    Pengguna->>View: Input Email & Password, Klik Login
    View->>Controller: POST /login
    Controller->>Database: Cek kredensial (SELECT * FROM users)
    Database-->>Controller: Return user data (True/False)
    
    alt Jika Kredensial Valid
        Controller-->>View: Redirect ke /dashboard
        View-->>Pengguna: Tampilkan Dashboard Utama
    else Jika Kredensial Invalid
        Controller-->>View: Redirect back with error
        View-->>Pengguna: Tampilkan pesan error
    end
```
