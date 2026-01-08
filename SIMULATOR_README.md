# Ship Simulator - ShipTrak

Simulator untuk mensimulasikan pergerakan dan kemiringan kapal nelayan yang terintegrasi dengan aplikasi Laravel ShipTrak.

## 📋 Deskripsi

Terdapat 2 jenis simulator:

### 1. **ship-simulator.js** - Standalone Simulator
Simulator mandiri yang hanya menampilkan data di console tanpa mengirim ke API.

**Fitur:**
- ✅ Simulasi GPS (Latitude, Longitude, Speed, Heading)
- ✅ Simulasi IMU/MPU6050 (Pitch, Roll, Yaw)
- ✅ Kondisi laut dinamis (Calm, Moderate, Rough)
- ✅ Export data ke JSON file
- ✅ Real-time console display

**Cara Menjalankan:**
```bash
npm run simulator
# atau
node ship-simulator.js
```

### 2. **ship-simulator-api.js** - API Integrated Simulator ⭐ (RECOMMENDED)
Simulator yang terintegrasi dengan Laravel API, mensimulasikan ESP32 yang mengirim data real-time.

**Fitur:**
- ✅ Semua fitur dari standalone simulator
- ✅ Kirim data ke Laravel API (`POST /api/boats/data`)
- ✅ Data sesuai dengan BoatSeeder Laravel
- ✅ Real-time tracking di web dashboard
- ✅ Monitoring success/error rate

**Cara Menjalankan:**
```bash
npm run simulator:api
# atau
node ship-simulator-api.js
```

## 🚢 Data Kapal (Perairan Bengkalis, Riau)

Simulator menggunakan data kapal di perairan Bengkalis:

| Device ID | Nama Kapal | Owner | Lokasi Awal (Bengkalis) |
|-----------|------------|-------|-------------------------|
| ESP32_001 | Nelayan Jaya | Pak Ahmad | 1.4650°N, 102.1500°E |
| ESP32_002 | Bahari Sejahtera | Pak Budi | 1.4720°N, 102.1620°E |
| ESP32_003 | Samudra Indah | Pak Candra | 1.4580°N, 102.1380°E |
| ESP32_004 | Laut Biru | Pak Darmawan | 1.4800°N, 102.1550°E |
| ESP32_005 | Mutiara Laut | Pak Eko | 1.4520°N, 102.1450°E |

**Default:** Simulator menggunakan ESP32_001 (Nelayan Jaya)
**Update Interval:** 2 detik (real-time tracking)

## ⚙️ Konfigurasi

Edit file `ship-simulator-api.js` bagian konfigurasi:

```javascript
const config = {
    apiUrl: 'http://localhost:8000/api/boats/data',  // URL API Laravel
    deviceId: 'ESP32_001',                            // ID device (ESP32_001 - ESP32_005)
    boatName: 'Nelayan Jaya',                         // Nama kapal
    startLat: 1.4650,                                 // Latitude awal (Bengkalis)
    startLon: 102.1500,                               // Longitude awal (Bengkalis)
    cruiseSpeed: 5,                                   // Kecepatan jelajah (knots)
    updateInterval: 2000                              // Interval update (2 detik)
};
```

## 📊 Data yang Disimulasikan

### GPS Data
- **Latitude & Longitude**: Pergerakan sinusoidal realistis
- **Speed**: 2-8 knots (kecepatan kapal nelayan)
- **Heading**: 0-360° dengan perubahan smooth
- **Satellites**: 6-12 satelit (GPS quality)

### IMU/MPU6050 Data
- **Roll**: Kemiringan kiri-kanan (±5° - ±25° tergantung kondisi laut)
- **Pitch**: Kemiringan maju-mundur (±3° - ±15°)
- **Yaw**: Rotasi horizontal (mengikuti heading)
- **Accelerometer**: acc_x, acc_y, acc_z (calculated from tilt)

### Kondisi Laut
- **Calm**: Ombak 0.5m, kemiringan ±2-5°
- **Moderate**: Ombak 2.0m, kemiringan ±8-12°
- **Rough**: Ombak 4.0m, kemiringan ±15-25°

## 🎯 Severity Levels

Sistem mendeteksi tingkat bahaya berdasarkan kemiringan:

- 🟢 **NORMAL**: < 10°
- 🟡 **WARNING**: 10° - 20°
- 🟠 **DANGER**: 20° - 30°
- 🔴 **CRITICAL**: > 30°

## 🔧 Instalasi Dependencies

```bash
npm install node-fetch
```

## 🚀 Workflow Penggunaan

1. **Start Laravel Server:**
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

2. **Migrate & Seed Database:**
   ```bash
   php artisan migrate:fresh --seed
   ```

3. **Start Simulator:**
   ```bash
   npm run simulator:api
   ```

4. **Buka Web Dashboard:**
   ```
   http://localhost:8000
   ```

5. **Stop Simulator:**
   Tekan `Ctrl+C` di terminal simulator

## 📡 API Endpoints

Simulator mengirim data ke:
- **POST** `/api/boats/data` - Menerima data dari ESP32/Simulator

Data yang dikirim:
```json
{
  "device_id": "ESP32_001",
  "gps": {
    "lat": -6.8850,
    "lon": 107.5830,
    "alt": 0.0,
    "speed": 5.2,
    "heading": 45.5,
    "satellites": 8
  },
  "tilt": {
    "roll": 3.5,
    "pitch": -1.2,
    "yaw": 45.5,
    "acc_x": 0.0610,
    "acc_y": -0.0209,
    "acc_z": 0.9979
  },
  "timestamp": 1736175000
}
```

## 📈 Monitoring

Simulator menampilkan:
- ✅ Total updates
- ✅ Success count
- ✅ Error count
- ✅ Success rate
- ✅ Real-time GPS & IMU data
- ✅ Visual tilt indicators
- ✅ API response status

## 🎨 Output Console

```
================================================================================
🚢 Nelayan Jaya (ESP32_001)
================================================================================
⏰ Waktu: 06/01/2026 22:30:00
📊 Update #5 | ✅ Success: 5 | ❌ Errors: 0
--------------------------------------------------------------------------------

📍 GPS Data:
   Latitude   : -6.885023°
   Longitude  : 107.583045°
   Speed      : 5.20 knots
   Heading    : 45.50° (NE)
   Satellites : 8

📐 IMU Data (Kemiringan):
   Roll  : 3.50° ➡️ Seimbang
   Pitch : -1.20° ➡️ Datar
   Yaw   : 45.50°

🌊 Kondisi Lingkungan:
   Kondisi Laut : CALM
   Tinggi Ombak : 0.5 meter
   Severity     : 🟢 NORMAL

✅ API Response:
   Status      : SUCCESS
   Boat ID     : 1
   Position ID : 367
   Tilt ID     : 367

📊 Visual Kemiringan:
   Roll : ────────────────●|──────────────── (3.5°)
   Pitch: ──────────────|●────────────────── (-1.2°)
```

## 🔄 Multiple Simulators

Ada 2 cara untuk menjalankan multiple kapal:

### Cara 1: Runner Otomatis (RECOMMENDED) ⭐

**Jalankan 5 kapal sekaligus dalam jendela terpisah (Windows):**
Double click file:
`run-all-boats.bat`

**Atau via terminal (semua output digabung):**
```bash
npm run simulator:all
# atau
node run-all-boats.js
```

### Cara 2: Manual per Kapal
Buka terminal berbeda untuk setiap kapal:

```bash
# Terminal 1 - Kapal 1 (Nelayan Jaya)
node ship-simulator-api.js 0

# Terminal 2 - Kapal 2 (Bahari Sejahtera)
node ship-simulator-api.js 1

# dst... sampai index 4
```

Index kapal sesuai urutan di file `boats-config.js`.

## 📝 Notes

- Simulator menggunakan pola pergerakan yang sama dengan BoatSeeder Laravel
- Data disimpan ke database setiap 5 detik (configurable)
- Kondisi laut berubah secara random untuk simulasi realistis
- Tilt besar (>15°) terjadi secara acak setiap ~50 updates

## 🐛 Troubleshooting

**Simulator tidak bisa connect ke API:**
- Pastikan Laravel server berjalan di `http://localhost:8000`
- Cek firewall/antivirus
- Pastikan database sudah di-migrate

**Data tidak muncul di dashboard:**
- Refresh browser
- Cek console browser untuk error
- Pastikan WebSocket/polling berjalan

**Error "device_id already exists":**
- Ini normal, Laravel akan update data kapal yang sudah ada
- Tidak perlu khawatir

## 📄 License

MIT License - ShipTrak Project
