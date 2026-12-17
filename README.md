# Portfolio Cloud Computing UAS

Starter project portofolio PHP + MariaDB dalam **satu Docker image**.

## Kebutuhan
- Docker Desktop (Windows/macOS) atau Docker Engine (Linux)
- Terminal: PowerShell, CMD, atau terminal Linux/macOS
- Akun Docker Hub untuk publikasi image

## Struktur
- `src/`: halaman portofolio, form, backend PHP, CSS
- `src/config/`: koneksi database
- `database/init.sql`: skema tabel
- `docker/`: entrypoint dan konfigurasi Supervisor
- `Dockerfile`: membangun satu image berisi Apache, PHP, MariaDB

## Build dan jalankan lokal
```bash
docker build -t portfolio-uas:1.0 .
docker run -d --name portfolio-uas -p 8080:80 portfolio-uas:1.0
```
Buka `http://localhost:8080`.

## Uji simpan data
Kirim pesan lewat form kontak. Kemudian:
```bash
docker exec -it portfolio-uas mariadb -uportfolio_user -pportfolio_pass portfolio_db -e "SELECT id,name,email,subject,created_at FROM messages ORDER BY id DESC;"
```

## Uji bersih (simulasi komputer dosen)
```bash
docker rm -f portfolio-uas
docker rmi portfolio-uas:1.0
docker build -t portfolio-uas:1.0 .
docker run -d --name portfolio-uas-clean -p 8080:80 portfolio-uas:1.0
```
Ulangi pengiriman form dan query database.

## Push ke Docker Hub
Ganti `USERNAME_DOCKERHUB` dengan username Docker Hub:
```bash
docker login
docker tag portfolio-uas:1.0 USERNAME_DOCKERHUB/portfolio-uas:1.0
docker push USERNAME_DOCKERHUB/portfolio-uas:1.0
```
Atur repository Docker Hub menjadi **Public**.

## Perintah dosen
```bash
docker pull USERNAME_DOCKERHUB/portfolio-uas:1.0
docker run -d --name portfolio-uas -p 8080:80 USERNAME_DOCKERHUB/portfolio-uas:1.0
```
Lalu buka `http://localhost:8080`.

## Catatan penting
- Port host `8080` dapat diganti jika sedang digunakan.
- Database disimpan pada filesystem container. Menghapus container menghapus data yang tidak disimpan ke volume. Ini sesuai skenario uji image baru; jika ingin persistensi antarpembuatan container, gunakan volume, tetapi instruksi dosen tidak memerlukan konfigurasi tambahan.
- Kredensial database pada starter ini untuk demonstrasi akademik lokal. Jangan gunakan password ini untuk layanan produksi.
- Ganti seluruh identitas dan konten contoh pada `src/index.php` sebelum dikumpulkan.
