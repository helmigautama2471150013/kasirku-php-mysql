# Fitur Registrasi Admin dan Lupa Password

## Registrasi akun admin

- Tautan **Daftar akun admin** selalu ditampilkan pada halaman login.
- Halaman registrasi: `register.php`.
- Setiap akun yang dibuat melalui halaman tersebut otomatis memiliki role `admin`.
- Email harus unik, password minimal 8 karakter, dan password disimpan menggunakan `password_hash()`.
- Admin tetap dapat membuat akun admin atau kasir melalui menu **Kelola Akun** setelah login.

> Catatan keamanan: karena registrasi admin dibuka dari halaman login, siapa pun yang dapat mengakses aplikasi dapat mencoba membuat akun admin. Untuk penggunaan publik/produksi, sebaiknya lindungi halaman registrasi dengan kode undangan atau nonaktifkan setelah kebutuhan pembuatan akun selesai.

## Tata letak halaman login

- Tautan **Lupa password admin?** ditempatkan di bawah sisi kanan kotak password.
- Tombol teks **Lihat/Sembunyi** telah diganti dengan ikon mata terbuka dan mata tertutup.
- Ikon mata yang sama juga digunakan pada halaman registrasi dan reset password.

## Lupa password admin

- Halaman permintaan: `forgot_password.php`.
- Reset hanya diproses untuk akun dengan role `admin`.
- Token berlaku selama 60 menit dan hanya dapat dipakai satu kali.
- Tabel `password_reset_tokens` dibuat otomatis oleh `config/database.php`.

### Pengiriman email

Pada server produksi, pastikan fungsi PHP `mail()` telah dikonfigurasi agar tautan reset terkirim ke email admin.

Pada `localhost` atau `127.0.0.1`, aplikasi menampilkan tautan reset pengujian setelah formulir dikirim. Fitur ini memudahkan pengujian lokal dan tidak ditampilkan pada domain produksi.
