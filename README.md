# Sistem Informasi Sarana dan Prasarana

Project UAS baru untuk CRUD data sarana dan prasarana.

## Identitas
- Nama: Decky Pramudia
- NIM: 251011700296

## Menjalankan
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Deployment
Project dapat dijalankan sebagai container melalui Dockerfile:
```bash
docker build -t crud-uas .
docker run -p 8080:8080 crud-uas
```
