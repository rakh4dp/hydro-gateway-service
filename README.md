# Hydro Monitoring Service

Backend sistem monitoring air hidroponik yang dibangun menggunakan arsitektur dua service terpisah. Service A (Node.js) sebagai API Gateway dengan rate limiting, dan Service B (PHP) sebagai service klasifikasi kondisi air berdasarkan nilai pH dan kelembapan udara.

## Arsitektur Sistem

```plaintext
Client
  -> Service A (Node.js) :4072
      -> Service B (PHP)     :4172
          -> MySQL
```

## Daftar Service

| Service   | Port | Teknologi | Tanggung Jawab                              |
|-----------|-----:|-----------|---------------------------------------------|
| Service A | 4072 | Node.js   | API Gateway, rate limiting, routing         |
| Service B | 4172 | PHP Native| Klasifikasi kondisi air, penyimpanan ke DB  |

## Prasyarat

- Node.js dan npm
- PHP
- MySQL

## Setup Database

Jalankan schema SQL dari dalam folder `hydro-data`:

```bash
cd hydro-data
mysql -u root -p < database/schema.sql
```

## Instalasi Service A

```bash
cd hydro-gateway
npm install
```

Sesuaikan file `.env`:

```env
PORT=4072
SERVICE_B_URL=http://localhost:4172
```

## Menjalankan Service

Jalankan kedua service secara bersamaan di terminal terpisah:

**Service B (PHP) — jalankan pertama:**
```bash
cd hydro-data
php -S localhost:4172
```

**Service A (Node.js):**
```bash
cd hydro-gateway
node index.js
```

## Rate Limiting

Service A menerapkan rate limiting pada semua endpoint `/api/`:

- Maksimal **5 request per menit** per IP
- Jika melebihi batas, akan mendapat response **429 Too Many Requests**

## Daftar Endpoint

Seluruh endpoint dipanggil melalui Service A di `http://localhost:4072`.

### Klasifikasi Kondisi Air

| Method | Endpoint           | Deskripsi                              |
|--------|--------------------|----------------------------------------|
| POST   | `/api/klasifikasi` | Kirim data pH dan kelembapan, dapat hasil klasifikasi |
| GET    | `/api/riwayat`     | Lihat semua riwayat hasil klasifikasi  |

### POST `/api/klasifikasi`

Contoh body:

```json
{
    "ph": 6.2,
    "lembap_udara": 70
}
```

Contoh response berhasil:

```json
{
    "status": "success",
    "input": { "ph": 6.2, "lembap_udara": 70 },
    "prediksi": "Ideal",
    "model_confidence": 0.85
}
```

Response 429 jika melebihi batas request:

```json
{
    "status": 429,
    "error": "Terlalu banyak permintaan, coba lagi nanti."
}
```

### Logika Klasifikasi

| Kondisi               | Prediksi        |
|-----------------------|-----------------|
| pH < 5.5              | Terlalu Asam    |
| pH > 7.5              | Terlalu Basa    |
| Kelembapan < 60       | Kering          |
| Kelembapan > 90       | Terlalu Lembap  |
| Selain kondisi di atas| Ideal           |

### GET `/api/riwayat`

Contoh response:

```json
{
    "status": "success",
    "total": 3,
    "data": [
        {
            "id": 3,
            "ph": 6.2,
            "lembap_udara": 70,
            "prediksi": "Ideal",
            "nilai_confidence": 0.85,
            "created_at": "2026-05-11 14:00:00"
        }
    ]
}
```