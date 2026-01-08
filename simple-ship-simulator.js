/**
 * UNIFIED FISHING BOAT SIMULATOR
 * Simulasi real-time untuk 5 kapal nelayan di Selat Malaka.
 * 
 * Features:
 * - Single file (No external dependencies config)
 * - Realistic Physics (Gaussian random + Wave superposition)
 * - Multi-boat execution (5 threads in 1 process)
 * 
 * Run: node simple-ship-simulator.js
 */

import fetch from 'node-fetch';

// ============================================================================
// 1. DATA KAPAL (FLEET CONFIGURATION)
// ============================================================================
const FLEET = [
    {
        deviceId: 'ESP32_001',
        boatName: 'Nelayan Jaya',
        startLat: 1.5200, startLon: 102.2500, // Selat Malaka
        cruisingSpeed: 5.0
    },
    {
        deviceId: 'ESP32_002',
        boatName: 'Bahari Sejahtera',
        startLat: 1.5500, startLon: 102.2800,
        cruisingSpeed: 6.0
    },
    {
        deviceId: 'ESP32_003',
        boatName: 'Samudra Indah',
        startLat: 1.4800, startLon: 102.2200,
        cruisingSpeed: 4.5
    },
    {
        deviceId: 'ESP32_004',
        boatName: 'Laut Biru',
        startLat: 1.5350, startLon: 102.3000,
        cruisingSpeed: 7.0
    },
    {
        deviceId: 'ESP32_005',
        boatName: 'Mutiara Laut',
        startLat: 1.4950, startLon: 102.2650,
        cruisingSpeed: 5.5
    }
];

// ============================================================================
// 2. SIMULATOR SETTINGS
// ============================================================================
const SETTINGS = {
    apiUrl: 'http://localhost:8000/api/boats/data',
    updateInterval: 2000, // 2 detik

    // Parameter Fisika Laut untuk semua kapal
    physics: {
        naturalPeriodRoll: 4.0,
        naturalPeriodPitch: 2.5,
        maxSpeed: 10.0
    }
};

// ============================================================================
// 3. SIMULATOR CLASS
// ============================================================================
class RealisticBoatSim {
    constructor(config) {
        this.config = config;

        // State Fisika
        this.lat = config.startLat;
        this.lon = config.startLon;
        this.heading = Math.random() * 360;
        this.speed = config.cruisingSpeed;

        // Randomize initial physics state agar tidak semua kapal gerak serempak
        this.time = Math.random() * 1000;
        this.wavePhase1 = Math.random() * Math.PI * 2;
        this.wavePhase2 = Math.random() * Math.PI * 2;

        // Statistik
        this.sentCount = 0;
        this.errorCount = 0;
    }

    randomGaussian(mean = 0, stdev = 1) {
        const u = 1 - Math.random();
        const v = Math.random();
        const z = Math.sqrt(-2.0 * Math.log(u)) * Math.cos(2.0 * Math.PI * v);
        return z * stdev + mean;
    }

    updatePhysics(deltaTime) {
        this.time += deltaTime;

        // --- POSISI & HEADING ---
        const headingDrift = this.randomGaussian(0, 0.5);
        this.heading = (this.heading + headingDrift + 360) % 360;

        const speedNoise = this.randomGaussian(0, 0.3); // Variasi kecepatan
        this.speed = Math.max(2, Math.min(SETTINGS.physics.maxSpeed, this.speed + speedNoise));

        // Hitung pergeseran lat/lon
        const metersPerSecond = this.speed * 0.514444;
        const latDelta = (metersPerSecond * deltaTime) / 111320;
        const lonDelta = (metersPerSecond * deltaTime) / (111320 * Math.cos(this.lat * (Math.PI / 180)));

        const headingRad = this.heading * (Math.PI / 180);
        this.lat += latDelta * Math.cos(headingRad);
        this.lon += lonDelta * Math.sin(headingRad);

        // --- KEMIRINGAN (IMU) ---
        const rollFreq = 2 * Math.PI / SETTINGS.physics.naturalPeriodRoll;
        const pitchFreq = 2 * Math.PI / SETTINGS.physics.naturalPeriodPitch;

        // Superposisi gelombang
        const rollSwell = 8.0 * Math.sin(rollFreq * this.time + this.wavePhase1);
        const rollChop = 2.0 * Math.sin(rollFreq * 2.3 * this.time);
        const rollNoise = this.randomGaussian(0, 0.8);
        this.roll = rollSwell + rollChop + rollNoise;

        const pitchSwell = 3.0 * Math.sin(pitchFreq * this.time + this.wavePhase2);
        const pitchNoise = this.randomGaussian(0, 0.5);
        this.pitch = pitchSwell + pitchNoise;

        this.yaw = this.heading + this.randomGaussian(0, 0.5);

        // Accelerometer
        const rollRad = this.roll * (Math.PI / 180);
        const pitchRad = this.pitch * (Math.PI / 180);
        this.acc_x = Math.sin(rollRad);
        this.acc_y = Math.sin(pitchRad);
        this.acc_z = Math.cos(rollRad) * Math.cos(pitchRad);
    }

    generatePayload() {
        return {
            device_id: this.config.deviceId,
            timestamp: Math.floor(Date.now() / 1000),
            gps: {
                lat: parseFloat(this.lat.toFixed(6)),
                lon: parseFloat(this.lon.toFixed(6)),
                alt: 0.0,
                speed: parseFloat(this.speed.toFixed(2)),
                heading: parseFloat(this.heading.toFixed(2)),
                satellites: 8 + Math.floor(Math.random() * 4)
            },
            tilt: {
                roll: parseFloat(this.roll.toFixed(2)),
                pitch: parseFloat(this.pitch.toFixed(2)),
                yaw: parseFloat(this.yaw.toFixed(2)),
                acc_x: parseFloat(this.acc_x.toFixed(4)),
                acc_y: parseFloat(this.acc_y.toFixed(4)),
                acc_z: parseFloat(this.acc_z.toFixed(4))
            }
        };
    }

    async sendData() {
        this.updatePhysics(SETTINGS.updateInterval / 1000);
        const payload = this.generatePayload();

        try {
            const response = await fetch(SETTINGS.apiUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            if (response.ok) {
                this.sentCount++;
                return { success: true, boat: this.config.boatName, payload };
            } else {
                this.errorCount++;
                return { success: false, boat: this.config.boatName, msg: `HTTP ${response.status}` };
            }
        } catch (err) {
            this.errorCount++;
            return { success: false, boat: this.config.boatName, msg: err.message };
        }
    }
}

// ============================================================================
// 4. MAIN RUNNER
// ============================================================================

// Inisialisasi Armada
const fleetSimulators = FLEET.map(config => new RealisticBoatSim(config));

console.clear();
console.log(`⚓ STARTING FLEET SIMULATOR (${fleetSimulators.length} BOATS)`);
console.log(`   Target: ${SETTINGS.apiUrl}`);
console.log(`   Interval: ${SETTINGS.updateInterval}ms`);
console.log('='.repeat(60));

// Timer untuk logging agar tidak spamming console setiap millisecond
let globalUpdateCount = 0;

setInterval(async () => {
    globalUpdateCount++;
    console.log(`\n📡 WAVE #${globalUpdateCount} [${new Date().toLocaleTimeString()}]`);

    // Jalankan semua simulasi secara parallel
    const promises = fleetSimulators.map(sim => sim.sendData());
    const results = await Promise.all(promises);

    // Tampilkan Summary Log Rapi
    results.forEach(res => {
        if (res.success) {
            const d = res.payload;
            const rollStr = `R:${d.tilt.roll.toFixed(1)}°`.padEnd(9);
            const pitchStr = `P:${d.tilt.pitch.toFixed(1)}°`.padEnd(9);
            console.log(`   ✅ ${res.boat.padEnd(16)} | ${d.gps.lat},${d.gps.lon} | ${d.gps.speed}kts | ${rollStr} ${pitchStr}`);
        } else {
            console.log(`   ❌ ${res.boat.padEnd(16)} | FAILED: ${res.msg}`);
        }
    });

}, SETTINGS.updateInterval);
