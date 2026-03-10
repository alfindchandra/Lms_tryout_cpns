# 📋 Error Messages Guide - Register & Login

Error messages sekarang tampil dengan design **modern yang lebih menarik** dan pesan **Bahasa Indonesia yang user-friendly**.

---

## 🎨 Error Display Design

Error messages kini ditampilkan dengan:

- ✅ Background merah semi-transparan (`bg-red-500/10`)
- ✅ Border merah subtle (`border-red-500/20`)
- ✅ Icon warning merah (`🚫`)
- ✅ Text yang lebih besar dan readable
- ✅ Padding dan spacing yang proper

**Contoh Visual:**

```
┌─ ⚠️ Email wajib diisi untuk login.
```

---

## 📝 REGISTER PAGE Error Messages

### 1️⃣ **Nama (Name)**

| Kondisi        | Error Message                  |
| -------------- | ------------------------------ |
| Kosong         | ⚠️ Nama wajib diisi.           |
| > 255 karakter | ⚠️ Nama maksimal 255 karakter. |

**Testing:** Biarkan kosong, klik register

---

### 2️⃣ **Username**

| Kondisi         | Error Message                                     |
| --------------- | ------------------------------------------------- |
| Kosong          | ⚠️ Username wajib diisi.                          |
| Sudah terdaftar | ⚠️ Username sudah terdaftar! Pilih username lain. |
| > 255 karakter  | ⚠️ Username maksimal 255 karakter.                |

**Testing:** Gunakan username yang sudah ada (misal: "admin"), submit register

---

### 3️⃣ **Email**

| Kondisi                | Error Message                                                  |
| ---------------------- | -------------------------------------------------------------- |
| Kosong                 | ⚠️ Email wajib diisi.                                          |
| Format salah (tanpa @) | ⚠️ Email harus berupa email yang valid. Contoh: nama@gmail.com |
| Sudah terdaftar        | ⚠️ Email sudah terdaftar dalam sistem kami. Gunakan yang lain. |

**Testing:**

- Biarkan kosong
- Masukkan "test123" (tanpa @)
- Gunakan email yang sudah terdaftar

---

### 4️⃣ **Nomor Telepon (Phone)**

| Kondisi    | Error Message                       |
| ---------- | ----------------------------------- |
| Kosong     | ⚠️ Nomor telepon wajib diisi.       |
| > 20 digit | ⚠️ Nomor telepon maksimal 20 digit. |

**Testing:** Biarkan kosong, submit register

---

### 5️⃣ **Password**

| Kondisi                | Error Message                                                                       |
| ---------------------- | ----------------------------------------------------------------------------------- |
| Kosong                 | ⚠️ Password wajib diisi.                                                            |
| < 8 karakter           | ⚠️ Password minimal 8 karakter.                                                     |
| Tidak kuat\*           | ⚠️ Password must include at least one uppercase letter, one number, and one symbol. |
| Tidak match konfirmasi | ⚠️ Konfirmasi password tidak cocok dengan password.                                 |

**Testing:**

- Biarkan kosong
- Masukkan "123456" (hanya 6 karakter)
- Masukkan "pass" di password, "word" di konfirmasi

\*Password requirements: minimal 8 karakter, 1 huruf besar, 1 angka, 1 simbol

---

### 6️⃣ **Confirm Password**

| Kondisi               | Error Message                       |
| --------------------- | ----------------------------------- |
| Kosong                | ⚠️ Konfirmasi password wajib diisi. |
| Tidak sesuai password | ⚠️ Konfirmasi password tidak cocok. |

**Testing:** Masukkan password berbeda di password & konfirmasi password

---

## 🔐 LOGIN PAGE Error Messages

### 1️⃣ **Email**

| Kondisi      | Error Message                     |
| ------------ | --------------------------------- |
| Kosong       | ⚠️ Email wajib diisi untuk login. |
| Format salah | ⚠️ Format email tidak valid.      |

**Testing:** Biarkan kosong, klik "Masuk Sekarang"

---

### 2️⃣ **Password**

| Kondisi                | Error Message                                              |
| ---------------------- | ---------------------------------------------------------- |
| Kosong                 | ⚠️ Password wajib diisi.                                   |
| Email + Password salah | ⚠️ Email atau password Anda tidak sesuai dengan data kami. |

**Testing:**

- Biarkan kosong
- Masukkan email yang benar tapi password salah

---

### 3️⃣ **Rate Limiting (Brute Force Protection)**

| Kondisi                | Error Message                                                              |
| ---------------------- | -------------------------------------------------------------------------- |
| Terlalu banyak attempt | ⚠️ Terlalu banyak percobaan login. Silakan coba lagi dalam :seconds detik. |

**Testing:** Coba login error 5x berturut-turut (akan di-block sementara)

---

## 🔑 PASSWORD RESET Page Error Messages

### Reset Form

| Kondisi               | Error Message                                          |
| --------------------- | ------------------------------------------------------ |
| Email kosong          | ⚠️ Email wajib diisi.                                  |
| Email tidak terdaftar | ⚠️ Kami tidak menemukan email tersebut di sistem kami. |

**Testing:** Masukkan email yang tidak terdaftar

---

### Reset Password Form

| Kondisi                | Error Message                                              |
| ---------------------- | ---------------------------------------------------------- |
| Token invalid/expired  | ⚠️ Token reset password tidak valid atau telah kadaluarsa. |
| Password kosong        | ⚠️ Password wajib diisi.                                   |
| Password < 8 char      | ⚠️ Password minimal 8 karakter.                            |
| Konfirmasi tidak match | ⚠️ Konfirmasi password tidak cocok dengan password.        |

**Testing:** Buka reset link dari email, lihat apakah error muncul dengan format baru

---

## ✅ SUCCESS Messages

### Register Success

```
✅ Registrasi Berhasil!
Silahkan cek email Anda untuk verifikasi akun.
Email verifikasi telah dikirim ke: email@gmail.com
```

**Form akan disembunyikan setelah sukses**

---

### Login Success

- Page redirect ke dashboard
- Session dimulai
- User ter-autentikasi

---

### Password Reset Success

```
✅ Password Berhasil Direset!
Kami telah mengirimkan link reset password ke email Anda!
```

---

## 🧪 Quick Testing Checklist

```bash
☐ 1. Register - Kosongkan semua field
     └─ Expect: 6 error messages muncul

☐ 2. Register - Username yang sudah ada
     └─ Expect: "Username sudah terdaftar!"

☐ 3. Register - Email format salah
     └─ Expect: "Format email tidak valid"

☐ 4. Register - Password tidak match konfirmasi
     └─ Expect: "Konfirmasi password tidak cocok"

☐ 5. Register - Sukses dengan data valid
     └─ Expect: Green success box muncul

☐ 6. Login - Kosongkan email
     └─ Expect: "Email wajib diisi untuk login"

☐ 7. Login - Password salah
     └─ Expect: "Email atau password tidak sesuai"

☐ 8. Login - Coba 5x error berturut-turut
     └─ Expect: Rate limit error setelah attempt ke-5
```

---

## 🎯 Error Messages File Locations

File-file yang mengatur error messages:

```
lang/id/validation.php  ← Custom messages untuk form validation
lang/id/auth.php        ← Messages untuk login/auth errors
lang/id/passwords.php   ← Messages untuk password reset
resources/views/components/input-error.blade.php  ← Error display styling
```

---

## 💬 Customize Error Messages

Setiap pesan error bisa di-customize. Edit file `lang/id/validation.php`:

### Contoh: Ubah error message untuk email

**Sebelum:**

```php
'email' => ':attribute harus berupa email yang valid. Contoh: nama@gmail.com',
```

**Sesudah:**

```php
'email' => 'Email Anda harus valid dengan format: user@domain.com',
```

Cukup edit value tersebut, clear cache, selesai!

---

## 🎨 Customize Error Visual

Edit file `resources/views/components/input-error.blade.php` untuk ubah styling:

**Opsi 1: Ubah warna dari merah ke warna lain**

```blade
<!-- Ganti 'red' dengan 'yellow', 'orange', 'purple', dll -->
class="mt-2 bg-yellow-500/10 border border-yellow-500/20 rounded-lg p-3 space-y-2"
```

**Opsi 2: Ubah icon dari warning ke yang lain**

```blade
<!-- Ganti SVG path dengan icon lain -->
<svg class="w-4 h-4 text-red-400 ...">
    <!-- Ubah path SVG di sini -->
</svg>
```

---

## 📱 Responsive Design

Error messages tampil responsif di:

- ✅ Desktop (full width)
- ✅ Tablet
- ✅ Mobile (padding otomatis adjust)

---

**Selamat! Error messages sekarang lebih cantik dan user-friendly!** ✨
