/*
 * ShipTrak ESP32 Configuration
 * 
 * Edit these values to match your setup
 */

#ifndef CONFIG_H
#define CONFIG_H

// ================================
// WiFi Configuration
// ================================
#define WIFI_SSID "Your_WiFi_SSID"
#define WIFI_PASSWORD "Your_WiFi_Password"

// ================================
// MQTT Configuration
// ================================
#define MQTT_SERVER "your-server.com"
#define MQTT_PORT 1883
#define MQTT_USER ""           // Leave empty if no authentication
#define MQTT_PASSWORD ""       // Leave empty if no authentication

// ================================
// Device Configuration
// ================================
#define DEVICE_ID "ESP32_001"  // Unique identifier for this device

// ================================
// API Configuration (HTTP Fallback)
// ================================
#define API_ENDPOINT "http://your-server.com/api/boats/data"
#define API_KEY ""             // Leave empty if no API key required

// ================================
// Pin Configuration
// ================================

// GPS Module (uBlox NEO-6M)
// Connect GPS TX to ESP32 RX (GPIO16)
// Connect GPS RX to ESP32 TX (GPIO17)
#define GPS_RX 16
#define GPS_TX 17
#define GPS_BAUD 9600

// MPU6050 (I2C)
// Connect SDA to GPIO21
// Connect SCL to GPIO22
#define MPU_SDA 21
#define MPU_SCL 22

// ================================
// Timing Configuration
// ================================
// Data send interval in milliseconds
// Recommended: 5000ms (5 seconds) for real-time tracking
// Lower values = more data but higher power consumption
#define SEND_INTERVAL 5000

// ================================
// Safety Thresholds (degrees)
// ================================
// These are for reference only, actual thresholds are set on the server
#define TILT_WARNING_THRESHOLD 15.0
#define TILT_DANGER_THRESHOLD 30.0

#endif // CONFIG_H
