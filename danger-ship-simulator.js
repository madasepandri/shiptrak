/**
 * DANGER CONDITION SIMULATOR
 * Simulasi kondisi WARNING dan DANGER untuk testing alert system
 * 
 * Severity Levels:
 * - WARNING: 10° - 20° tilt
 * - DANGER: 20° - 30° tilt
 * - CRITICAL: > 30° tilt (extreme cases)
 * 
 * Run: node danger-ship-simulator.js
 */

import fetch from 'node-fetch';

// ============================================================================
// 1. FLEET CONFIGURATION (DANGER SCENARIOS)
// ============================================================================
const FLEET = [
    {
        deviceId: 'ESP32_001',
        boatName: 'Nelayan Jaya',
        startLat: 1.5200, startLon: 102.2500,
        scenario: 'warning',  // Kondisi cuaca buruk sedang
        cruisingSpeed: 3.0    // Kecepatan dikurangi karena cuaca
    },
    {
        deviceId: 'ESP32_002',
        boatName: 'Bahari Sejahtera',
        startLat: 1.5500, startLon: 102.2800,
        scenario: 'danger',   // Ombak besar
        cruisingSpeed: 2.5
    },
    {
        deviceId: 'ESP32_003',
        boatName: 'Samudra Indah',
        startLat: 1.4800, startLon: 102.2200,
        scenario: 'warning',
        cruisingSpeed: 3.5
    },
    {
        deviceId: 'ESP32_004',
        boatName: 'Laut Biru',
        startLat: 1.5350, startLon: 102.3000,
        scenario: 'critical', // Kondisi ekstrem (testing)
        cruisingSpeed: 2.0
    },
    {
        deviceId: 'ESP32_005',
        boatName: 'Mutiara Laut',
        startLat: 1.4950, startLon: 102.2650,
        scenario: 'danger',
        cruisingSpeed: 2.8
    }
];

// ============================================================================
// 2. SIMULATOR SETTINGS
// ============================================================================
const SETTINGS = {
    apiUrl: 'http://localhost:8000/api/boats/data',
    updateInterval: 2000, // 2 detik

    // Scenario Parameters
    scenarios: {
        warning: {
            rollRange: [10, 20],    // 10-20 derajat
            pitchRange: [8, 15],
            waveHeight: 2.5,
            description: '⚠️ WARNING - Cuaca buruk sedang'
        },
        danger: {
            rollRange: [20, 30],    // 20-30 derajat
            pitchRange: [15, 25],
            waveHeight: 4.0,
            description: '🔴 DANGER - Ombak besar'
        },
        critical: {
            rollRange: [30, 40],    // > 30 derajat
            pitchRange: [25, 35],
            waveHeight: 6.0,
            description: '💀 CRITICAL - Kondisi ekstrem'
        }
    }
};

// ============================================================================
// 3. DANGER SIMULATOR CLASS
// ============================================================================
class DangerBoatSim {
    constructor(config) {
        this.config = config;
        this.scenarioParams = SETTINGS.scenarios[config.scenario];

        // State Fisika
        this.lat = config.startLat;
        this.lon = config.startLon;
        this.heading = Math.random() * 360;
        this.speed = config.cruisingSpeed;

        // Wave state
        this.time = Math.random() * 1000;
        this.wavePhase1 = Math.random() * Math.PI * 2;
        this.wavePhase2 = Math.random() * Math.PI * 2;

        // Stats
        this.sentCount = 0;
        this.errorCount = 0;
    }

    randomGaussian(mean = 0, stdev = 1) {
        const u = 1 - Math.random();
        const v = Math.random();
        const z = Math.sqrt(-2.0 * Math.log(u)) * Math.cos(2.0 * Math.PI * v);
        return z * stdev + mean;
    }

    randomInRange(min, max) {
        return min + Math.random() * (max - min);
    }

    updatePhysics(deltaTime) {
        this.time += deltaTime;

        // --- POSISI & HEADING ---
        // Kapal dalam kondisi bahaya cenderung lebih sulit dikendalikan
        const headingDrift = this.randomGaussian(0, 2.0); // Drift lebih besar
        this.heading = (this.heading + headingDrift + 360) % 360;

        // Kecepatan bervariasi lebih ekstrem
        const speedNoise = this.randomGaussian(0, 0.5);
        this.speed = Math.max(1, Math.min(8, this.speed + speedNoise));

        // Pergeseran posisi
        const metersPerSecond = this.speed * 0.514444;
        const latDelta = (metersPerSecond * deltaTime) / 111320;
        const lonDelta = (metersPerSecond * deltaTime) / (111320 * Math.cos(this.lat * (Math.PI / 180)));

        const headingRad = this.heading * (Math.PI / 180);
        this.lat += latDelta * Math.cos(headingRad);
        this.lon += lonDelta * Math.sin(headingRad);

        // --- KEMIRINGAN BERBAHAYA ---
        // Menggunakan base value dari scenario range + wave oscillation
        const [rollMin, rollMax] = this.scenarioParams.rollRange;
        const [pitchMin, pitchMax] = this.scenarioParams.pitchRange;

        // Base tilt dari scenario
        const rollBase = this.randomInRange(rollMin, rollMax);
        const pitchBase = this.randomInRange(pitchMin, pitchMax);

        // Tambahkan oscillation untuk simulasi ombak
        const rollWave = 5.0 * Math.sin(2 * Math.PI * this.time / 3.0 + this.wavePhase1);
        const pitchWave = 3.0 * Math.sin(2 * Math.PI * this.time / 2.0 + this.wavePhase2);

        // Random jerk (hentakan tiba-tiba)
        const rollJerk = this.randomGaussian(0, 2.0);
        const pitchJerk = this.randomGaussian(0, 1.5);

        // Final tilt values
        this.roll = rollBase + rollWave + rollJerk;
        this.pitch = pitchBase + pitchWave + pitchJerk;

        // Randomly flip sign untuk simulasi miring kiri/kanan
        if (Math.random() < 0.3) this.roll *= -1;
        if (Math.random() < 0.3) this.pitch *= -1;

        this.yaw = this.heading + this.randomGaussian(0, 1.0);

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
                satellites: 6 + Math.floor(Math.random() * 5) // 6-10 (cuaca buruk)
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
                return {
                    success: true,
                    boat: this.config.boatName,
                    scenario: this.config.scenario,
                    payload
                };
            } else {
                this.errorCount++;
                return {
                    success: false,
                    boat: this.config.boatName,
                    msg: `HTTP ${response.status}`
                };
            }
        } catch (err) {
            this.errorCount++;
            return {
                success: false,
                boat: this.config.boatName,
                msg: err.message
            };
        }
    }

    getSeverityEmoji(tilt) {
        const maxTilt = Math.max(Math.abs(tilt.roll), Math.abs(tilt.pitch));
        if (maxTilt >= 30) return '💀';
        if (maxTilt >= 20) return '🔴';
        if (maxTilt >= 10) return '⚠️';
        return '🟢';
    }
}

// ============================================================================
// 4. MAIN RUNNER
// ============================================================================

const fleetSimulators = FLEET.map(config => new DangerBoatSim(config));

console.clear();
console.log(`🌊 DANGER CONDITION SIMULATOR (${fleetSimulators.length} BOATS)`);
console.log(`   Target: ${SETTINGS.apiUrl}`);
console.log(`   Interval: ${SETTINGS.updateInterval}ms`);
console.log('='.repeat(70));
console.log('\n📋 SCENARIO SETUP:');
FLEET.forEach(boat => {
    const scenario = SETTINGS.scenarios[boat.scenario];
    console.log(`   ${boat.boatName.padEnd(18)} - ${scenario.description}`);
});
console.log('='.repeat(70));

let globalUpdateCount = 0;

setInterval(async () => {
    globalUpdateCount++;
    console.log(`\n🌊 WAVE #${globalUpdateCount} [${new Date().toLocaleTimeString()}]`);

    const promises = fleetSimulators.map(sim => sim.sendData());
    const results = await Promise.all(promises);

    results.forEach(res => {
        if (res.success) {
            const d = res.payload;
            const severity = res.scenario.toUpperCase().padEnd(8);
            const emoji = fleetSimulators.find(s => s.config.boatName === res.boat)
                .getSeverityEmoji(d.tilt);
            const rollStr = `R:${d.tilt.roll.toFixed(1)}°`.padEnd(10);
            const pitchStr = `P:${d.tilt.pitch.toFixed(1)}°`.padEnd(10);

            console.log(`   ${emoji} ${res.boat.padEnd(18)} [${severity}] | ${rollStr} ${pitchStr} | ${d.gps.speed}kts`);
        } else {
            console.log(`   ❌ ${res.boat.padEnd(18)} | FAILED: ${res.msg}`);
        }
    });

}, SETTINGS.updateInterval);
