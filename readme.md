# 🛰️ Simple API for Remote FreeRADIUS & L2TP VPS

API sederhana berbasis **PHP** untuk melakukan **remote control FreeRADIUS** dan **L2TP VPN** di VPS.  
Semua perintah sistem dijalankan menggunakan fungsi `exec()`, jadi pastikan fungsi tersebut **aktif** di konfigurasi PHP.
---

## ⚙️ Persyaratan

- PHP ≥ 7.4  
- Fungsi `exec()` **harus aktif**  
- FreeRADIUS sudah terinstal dan dikonfigurasi  
- L2TP/IPSec VPN aktif di VPS  
- Hak akses `sudo` tanpa password (untuk service management)  

---

## 🚀 Fitur Utama

| File | Method | Deskripsi | Parameter Wajib |
|------|---------|------------|------------------|
| `vpn_api.php` | **POST** | Membuat akun VPN baru | `username`, `password` |
| `delete_vpn.php` | **POST** | Menghapus akun VPN | `username` |
| `start_vpn.php` | **POST** | Menjalankan layanan VPN | — |
| `check_vpn.php` | **POST** | Mengecek status layanan VPN | — |
| `check_vpn_account.php` | **GET** | Mengecek IP akun VPN | `username` |
| `kick_by_ip.php` | **POST** | Memutus user VPN berdasarkan IP | `nas_ip`, `nas_port`, `nas_secret`, `framed_ip` |
| `check_radius.php` | **POST** | Mengecek status FreeRADIUS | — |
| `restart_radius.php` | **POST** | Menyalakan / restart FreeRADIUS | — |
| `stop_radius.php` | **POST** | Menghentikan FreeRADIUS | — |
---

## Installasi
- Download & taruh file di server
- Ketik "sudo visudo" di terminal 
- Tambahkan beberapa baris ini agar script php bisa menjalankan perintah
```
    www-data ALL=(ALL) NOPASSWD: /bin/systemctl restart xl2tpd
    www-data ALL=(ALL) NOPASSWD: /bin/systemctl restart freeradius
    www-data ALL=(ALL) NOPASSWD: /bin/systemctl stop freeradius
    www-data ALL=(ALL) NOPASSWD: /bin/systemctl start xl2tpd
```
- done