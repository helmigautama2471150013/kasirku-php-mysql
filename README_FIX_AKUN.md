# Perbaikan Penghapusan Akun

Versi ini mengganti penghapusan permanen akun menjadi aktivasi/nonaktivasi akun.

## File yang diubah

- `config/database.php`: menambahkan kolom `users.status` otomatis.
- `proses/user_hapus.php`: tidak lagi menjalankan `DELETE`; sekarang mengubah status akun.
- `proses/login_proses.php`: hanya akun aktif yang dapat login.
- `proses/forgot_password_proses.php`: reset password hanya untuk admin aktif.
- `akun.php`: menampilkan status serta tombol Nonaktifkan/Aktifkan.
- `assets/css/style.css`: gaya badge dan tombol status akun.

Kolom berikut dibuat otomatis saat aplikasi dibuka:

```sql
status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
```

Riwayat transaksi tetap tersimpan karena baris pada tabel `users` tidak dihapus.
