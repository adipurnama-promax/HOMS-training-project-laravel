# Checklist sebelum dipakai

- [ ] Jalankan migrasi di database development kosong.
- [ ] Jalankan seeder dengan email/password admin dari `.env`.
- [ ] Login sebagai admin dan ubah password sebelum demo ke pihak lain.
- [ ] Tambahkan departemen yang benar (departemen awal `Umum / Fasilitas` hanya seed awal).
- [ ] Tambahkan gedung/lantai/ruangan dan tes QR pada HP menggunakan URL yang dapat dijangkau HP.
- [ ] Buat akun supervisor, petugas, pegawai; tes batas akses tiap role.
- [ ] Tes laporan publik dengan dan tanpa foto.
- [ ] Tes alur verifikasi → work order → penugasan → progres → ajukan verifikasi → tutup.
- [ ] Uji backup/restore, batas upload, HTTPS, rate-limit dan kebijakan privasi sebelum production.
- [ ] Tambahkan automated tests dan periksa seluruh edge case sebelum deploy.
