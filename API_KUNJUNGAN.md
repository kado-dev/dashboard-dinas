# API Dokumentasi - Kunjungan Pasien Rawat Jalan

API ini digunakan untuk membaca jumlah kunjungan pasien rawat jalan dari tabel `tbpasienrj_{suffix}`.

## Autentikasi

Semua endpoint memerlukan autentikasi menggunakan **Sanctum Token**. 

### Cara Mendapatkan Token

1. Login ke aplikasi dashboarddinas
2. Buka halaman **API Tokens** di profile
3. Buat token baru dengan permission yang sesuai
4. Gunakan token tersebut di header request

### Cara Menggunakan Token

```
Authorization: Bearer {your-token-here}
```

## Base URL

```
http://your-domain.com/api
```

## Endpoints

### 1. Get Kunjungan (Fleksibel)

Mendapatkan jumlah kunjungan dengan parameter lengkap.

**Endpoint:** `GET /api/kunjungan`

**Query Parameters:**
- `table_suffix` (required) - Suffix nama tabel (contoh: "LINGGAR", "2024", dll)
- `tahun` (optional) - Tahun (default: tahun sekarang)
- `bulan` (optional) - Bulan (1-12)
- `tanggal` (optional) - Tanggal spesifik (format: YYYY-MM-DD)
- `kode_puskesmas` (optional) - Filter berdasarkan kode puskesmas

**Contoh Request:**
```bash
curl -X GET "http://your-domain.com/api/kunjungan?table_suffix=LINGGAR&tahun=2024&bulan=11&kode_puskesmas=P001" \
  -H "Authorization: Bearer your-token-here" \
  -H "Accept: application/json"
```

**Response:**
```json
{
  "response": {
    "kunjungan_hari": 25,
    "kunjungan_bulan": 450,
    "kunjungan_tahun": 5200,
    "tanggal": "2024-11-15",
    "bulan": 11,
    "tahun": 2024,
    "table_suffix": "LINGGAR"
  },
  "metadata": {
    "code": 200,
    "message": "Berhasil"
  }
}
```

---

### 2. Get Kunjungan Hari Ini

Mendapatkan jumlah kunjungan untuk hari ini.

**Endpoint:** `GET /api/kunjungan/{tableSuffix}/hari-ini`

**Path Parameters:**
- `tableSuffix` - Suffix nama tabel

**Query Parameters:**
- `kode_puskesmas` (optional) - Filter berdasarkan kode puskesmas

**Contoh Request:**
```bash
curl -X GET "http://your-domain.com/api/kunjungan/LINGGAR/hari-ini?kode_puskesmas=P001" \
  -H "Authorization: Bearer your-token-here" \
  -H "Accept: application/json"
```

**Response:**
```json
{
  "response": {
    "kunjungan_hari": 25,
    "tanggal": "2024-11-15"
  },
  "metadata": {
    "code": 200,
    "message": "Berhasil"
  }
}
```

---

### 3. Get Kunjungan Per Bulan

Mendapatkan jumlah kunjungan untuk bulan tertentu.

**Endpoint:** `GET /api/kunjungan/{tableSuffix}/bulan/{tahun}/{bulan}`

**Path Parameters:**
- `tableSuffix` - Suffix nama tabel
- `tahun` - Tahun (2000-2100)
- `bulan` - Bulan (1-12)

**Query Parameters:**
- `kode_puskesmas` (optional) - Filter berdasarkan kode puskesmas

**Contoh Request:**
```bash
curl -X GET "http://your-domain.com/api/kunjungan/LINGGAR/bulan/2024/11?kode_puskesmas=P001" \
  -H "Authorization: Bearer your-token-here" \
  -H "Accept: application/json"
```

**Response:**
```json
{
  "response": {
    "kunjungan_bulan": 450,
    "tahun": 2024,
    "bulan": 11
  },
  "metadata": {
    "code": 200,
    "message": "Berhasil"
  }
}
```

---

### 4. Get Kunjungan Per Tahun

Mendapatkan jumlah kunjungan untuk tahun tertentu.

**Endpoint:** `GET /api/kunjungan/{tableSuffix}/tahun/{tahun}`

**Path Parameters:**
- `tableSuffix` - Suffix nama tabel
- `tahun` - Tahun (2000-2100)

**Query Parameters:**
- `kode_puskesmas` (optional) - Filter berdasarkan kode puskesmas

**Contoh Request:**
```bash
curl -X GET "http://your-domain.com/api/kunjungan/LINGGAR/tahun/2024?kode_puskesmas=P001" \
  -H "Authorization: Bearer your-token-here" \
  -H "Accept: application/json"
```

**Response:**
```json
{
  "response": {
    "kunjungan_tahun": 5200,
    "tahun": 2024
  },
  "metadata": {
    "code": 200,
    "message": "Berhasil"
  }
}
```

---

### 5. Get Detail Kunjungan (dengan Pagination)

Mendapatkan detail data kunjungan dengan pagination.

**Endpoint:** `GET /api/kunjungan/{tableSuffix}/detail`

**Path Parameters:**
- `tableSuffix` - Suffix nama tabel

**Query Parameters:**
- `tahun` (optional) - Filter berdasarkan tahun
- `bulan` (optional) - Filter berdasarkan bulan (harus dengan tahun)
- `tanggal` (optional) - Filter berdasarkan tanggal spesifik
- `kode_puskesmas` (optional) - Filter berdasarkan kode puskesmas
- `per_page` (optional) - Jumlah data per halaman (default: 15, max: 100)
- `page` (optional) - Halaman (default: 1)

**Contoh Request:**
```bash
curl -X GET "http://your-domain.com/api/kunjungan/LINGGAR/detail?tahun=2024&bulan=11&per_page=20&page=1" \
  -H "Authorization: Bearer your-token-here" \
  -H "Accept: application/json"
```

**Response:**
```json
{
  "response": {
    "data": [
      {
        "IdPasienrj": 1,
        "IdPasien": 123,
        "TanggalRegistrasi": "2024-11-15",
        "KodePuskesmas": "P001",
        "KodePoli": "001",
        "NamaPoli": "POLI UMUM",
        "NamaPasien": "John Doe",
        ...
      }
    ],
    "pagination": {
      "current_page": 1,
      "per_page": 20,
      "total": 450,
      "last_page": 23
    }
  },
  "metadata": {
    "code": 200,
    "message": "Berhasil"
  }
}
```

---

## Error Responses

### 400 Bad Request (Validation Error)
```json
{
  "metadata": {
    "code": 400,
    "message": "Validation Error",
    "errors": {
      "table_suffix": ["The table suffix field is required."]
    }
  }
}
```

### 401 Unauthorized (Token Invalid/Missing)
```json
{
  "message": "Unauthenticated."
}
```

### 500 Internal Server Error
```json
{
  "metadata": {
    "code": 500,
    "message": "Internal Server Error",
    "error": "Error message details"
  }
}
```

---

## Contoh Penggunaan dengan JavaScript (Fetch API)

```javascript
// Get kunjungan hari ini
async function getKunjunganHariIni() {
  const token = 'your-token-here';
  const tableSuffix = 'LINGGAR';
  
  const response = await fetch(
    `http://your-domain.com/api/kunjungan/${tableSuffix}/hari-ini`,
    {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      }
    }
  );
  
  const data = await response.json();
  console.log(data);
}

// Get kunjungan per bulan
async function getKunjunganBulan() {
  const token = 'your-token-here';
  const tableSuffix = 'LINGGAR';
  const tahun = 2024;
  const bulan = 11;
  
  const response = await fetch(
    `http://your-domain.com/api/kunjungan/${tableSuffix}/bulan/${tahun}/${bulan}`,
    {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      }
    }
  );
  
  const data = await response.json();
  console.log(data);
}
```

---

## Contoh Penggunaan dengan PHP (cURL)

```php
<?php

$token = 'your-token-here';
$baseUrl = 'http://your-domain.com/api';
$tableSuffix = 'LINGGAR';

// Get kunjungan hari ini
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "$baseUrl/kunjungan/$tableSuffix/hari-ini");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $token",
    "Accept: application/json"
]);

$response = curl_exec($ch);
$data = json_decode($response, true);
curl_close($ch);

print_r($data);
```

---

## Catatan Penting

1. **Table Suffix**: Nama tabel dinamis menggunakan format `tbpasienrj_{suffix}`. Suffix bisa berupa:
   - Nama puskesmas (contoh: "LINGGAR")
   - Bulan (contoh: "2024", "11")
   - Kombinasi lainnya sesuai struktur database

2. **Token Permissions**: Pastikan token memiliki permission yang sesuai untuk membaca data.

3. **Rate Limiting**: API mungkin memiliki rate limiting, pastikan tidak melakukan request terlalu sering.

4. **Date Format**: Gunakan format tanggal `YYYY-MM-DD` untuk parameter tanggal.

