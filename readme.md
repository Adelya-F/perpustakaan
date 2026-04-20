# 📚 Project Perpustakaan (PHP Native)

## 🚀 Cara Menggunakan Git Branch (Main → Adel)

Dokumentasi ini menjelaskan cara:

* Bekerja dari branch `main`
* Memindahkan perubahan ke branch baru `adel`
* Push ke GitHub
* Ambil perubahan di komputer lain
* Mengatasi error yang sering terjadi

---

## 🔹 1. Kondisi Awal

Project sudah:

* Di-clone dari GitHub
* Menggunakan branch `main`

Cek branch saat ini:

```bash
git branch
```

Jika muncul:

```
* main
```

Berarti kamu sedang di branch `main`.

---

## 🔹 2. Membuat Branch Baru (adel)

Jika kamu sudah ada perubahan di laptop dan tidak ingin tercampur dengan `main`, buat branch baru:

```bash
git checkout -b adel
```

Penjelasan:

* Membuat branch baru bernama `adel`
* Semua perubahan kamu ikut pindah ke branch ini

---

## 🔹 3. Menyimpan Perubahan (Commit)

```bash
git add .
git commit -m "perubahan dari laptop"
```

---

## 🔹 4. Push ke GitHub (Branch Adel)

```bash
git push -u origin adel
```

Setelah ini:

* Branch `adel` akan muncul di GitHub
* Branch `main` tetap aman (tidak berubah)

---

## 🔹 5. Mengambil Branch Adel di Komputer Lain

Masuk ke folder project, lalu:

```bash
git fetch
git checkout adel
```

Jika belum ada:

```bash
git checkout -b adel origin/adel
```
git pull origin adel
---

## 🔹 6. Update Branch Main (Opsional)

Kalau hanya ingin update `main`:

```bash
git pull origin main
```

---

## 🔹 7. Menggabungkan Adel ke Main (Jika Sudah Selesai)

```bash
git checkout main
git merge adel
```

---

# ⚠️ ERROR & SOLUSI

## ❌ 1. Error: "fatal: not a git repository"

**Penyebab:** Belum di folder project

**Solusi:**

```bash
cd path/ke/perpustakaan
git init
```

---

## ❌ 2. Error saat push (permission / login)

**Penyebab:** GitHub tidak menerima password biasa

**Solusi:**

* Login ulang di browser
* Gunakan GitHub Desktop (lebih mudah)
* Atau gunakan token (Personal Access Token)

---

## ❌ 3. Error: "branch already exists"

**Penyebab:** Branch `adel` sudah pernah dibuat

**Solusi:**

```bash
git checkout adel
```

---

## ❌ 4. Error: "nothing to commit"

**Penyebab:** Tidak ada perubahan

**Solusi:**

* Pastikan file sudah diubah
* Cek dengan:

```bash
git status
```

---
## hapus dari git
🔹 Cara 3: Clone lalu “lepas” dari Git

Kalau kamu udah clone tapi mau jadi folder biasa:

rm -rf .git

(di Windows bisa hapus folder .git manual)

✅ Hasil:

Project jadi biasa
Tidak terhubung ke GitHub
Tidak ada branch lagi
## ❌ 5. Error: "failed to push"

**Penyebab:** Branch belum terhubung ke remote

**Solusi:**

```bash
git push -u origin adel
```

---

## ❌ 6. File tidak ikut ke-push

**Penyebab:**

* File ada di `.gitignore`
* Belum di `add`

**Solusi:**

```bash
git add .
git commit -m "fix"
git push
```

---

## ❌ 7. Perubahan tertimpa / konflik

**Solusi:**

```bash
git pull origin adel
```

Lalu resolve conflict manual

---

# 💡 Tips Penting

* Jangan langsung kerja di `main`
* Gunakan branch baru untuk setiap perubahan
* Selalu `git status` sebelum commit
* Gunakan nama branch sesuai fitur (misal: `login`, `dashboard`, dll)

---

# 🔥 Struktur Workflow

```
main  → versi stabil
   \
    adel → perubahan baru
```

---

## 📌 Catatan

Branch `main` digunakan sebagai versi utama (stabil), sedangkan branch `adel` digunakan untuk pengembangan atau perubahan baru agar tidak merusak versi utama.

---

✨ Selesai!
Kalau mengikuti langkah ini, project akan tetap rapi dan aman dari konflik.
