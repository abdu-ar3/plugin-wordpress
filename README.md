# 📦 Latest Posts Plugin 

Plugin WordPress sederhana yang menampilkan daftar postingan terbaru (default 5 post) menggunakan shortcode `[latest_posts]`. Plugin ini dibuat untuk demonstrasi kemampuan teknis menggunakan OOP, shortcode, dan pengaturan dinamis melalui dashboard.

---

## 📌 Deskripsi

Plugin ini menampilkan daftar posting terbaru di halaman mana pun menggunakan shortcode:


Setiap post yang ditampilkan mencakup:

- 🖼️ Gambar unggulan (featured image)
- 📝 Judul artikel (link ke detail)
- 📅 Tanggal terbit
- 🆕 Label "Baru" jika diposting hari ini
- 📄 Ringkasan (excerpt)

---

## 🧱 Struktur Plugin

Plugin ini diletakkan di:
wp-content/plugins/latest-posts-plugin/


Dengan file utama:

├── latest-posts-plugin-enhanced.php # File utama plugin
├── class-latest-posts.php # Kode utama (OOP)
└── admin-settings.php # Pengaturan jumlah post


---

## ⚙️ Fitur

- Menggunakan **OOP**
- Shortcode `[latest_posts]`
- Tampilkan judul, tanggal, link, thumbnail & excerpt
- Label “🆕 Baru” untuk post hari ini
- Pengaturan jumlah posting dari dashboard (`Settings → Latest Posts Plugin Enhanced`)

---

## 🛠️ Cara Install

1. Download file plugin `.zip`
2. Masuk ke WordPress Admin → **Plugins → Add New → Upload Plugin**
3. Upload dan aktifkan plugin
4. Buat halaman baru → tambahkan shortcode:
5. Publish halaman dan lihat hasilnya

---

## 🔄 Customisasi

Untuk mengubah jumlah posting yang ditampilkan:

1. Masuk ke **Settings → Latest Posts Plugin Enhanced**
2. Masukkan jumlah yang diinginkan
3. Simpan

---
