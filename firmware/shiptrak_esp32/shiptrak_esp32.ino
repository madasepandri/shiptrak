/*
 * ShipTrak ESP32 Firmware
 * 
 * Hardware Configuration:
 * - ESP32 DevKit V1
 * - MPU6050 (GY-521) - I2C on GPIO21 (SDA), GPIO22 (SCL)
 * - uBlox NEO-6M GPS - UART on GPIO16 (RX), GPIO17 (TX)
 * 
 * Libraries Required:
 * - PubSubClient (for MQTT)
 * - TinyGPSPlus (for GPS parsing)
 * - ArduinoJson (for JSON handling)
 * - Wire (built-in, for I2C)
 * 
 * Install via Arduino Library Manager or PlatformIO
 */

#include <WiFi.h>
#include <HTTPClient.h>
#include <PubSubClient.h>
#include <TinyGPS++.h>
#include <Wire.h>
#include <ArduinoJson.h>
#include "config.h"

// MPU6050 I2C Address
#define MPU6050_ADDR 0x68

// MPU6050 Registers
#define MPU6050_REG_PWR_MGMT_1 0x6B
#define MPU6050_REG_ACCEL_XOUT_H 0x3B

// GPS Serial
HardwareSerial GPSSerial(1);

// Objects
TinyGPSPlus gps;
WiFiClient wifiClient;
PubSubClient mqttClient(wifiClient);

// Data structure
struct SensorData {
    // GPS Data
    double latitude;
    double longitude;
    double altitude;
    double speed;      // km/h, will convert to knots
    double heading;
    int satellites;
    bool gpsValid;
    
    // MPU6050 Data
    float accX, accY, accZ;
    float roll, pitch, yaw;
};

SensorData sensorData;

// Timing
unsigned long lastSendTime = 0;
unsigned long lastReconnectAttempt = 0;

// Function declarations
void setupWiFi();
void setupMQTT();
void setupMPU6050();
void readMPU6050();
void readGPS();
void calculateTilt();
void sendData();
void sendViaMQTT();
void sendViaHTTP();
bool reconnectMQTT();

void setup() {
    Serial.begin(115200);
    Serial.println("\n================================");
    Serial.println("ShipTrak ESP32 Firmware v1.0");
    Serial.println("================================\n");
    
    // Initialize I2C for MPU6050
    Wire.begin(MPU_SDA, MPU_SCL);
    
    // Initialize GPS Serial
    GPSSerial.begin(GPS_BAUD, SERIAL_8N1, GPS_RX, GPS_TX);
    
    // Initialize sensors
    setupMPU6050();
    
    // Connect to WiFi
    setupWiFi();
    
    // Setup MQTT
    setupMQTT();
    
    Serial.println("\nSetup complete. Starting main loop...\n");
}

void loop() {
    // Handle MQTT connection
    if (!mqttClient.connected()) {
        unsigned long now = millis();
        if (now - lastReconnectAttempt > 5000) {
            lastReconnectAttempt = now;
            if (reconnectMQTT()) {
                lastReconnectAttempt = 0;
            }
        }
    } else {
        mqttClient.loop();
    }
    
    // Read GPS data continuously
    while (GPSSerial.available() > 0) {
        gps.encode(GPSSerial.read());
    }
    
    // Send data at specified interval
    unsigned long now = millis();
    if (now - lastSendTime >= SEND_INTERVAL) {
        lastSendTime = now;
        
        // Read all sensors
        readGPS();
        readMPU6050();
        calculateTilt();
        
        // Send data
        sendData();
    }
}

void setupWiFi() {
    Serial.print("Connecting to WiFi: ");
    Serial.println(WIFI_SSID);
    
    WiFi.mode(WIFI_STA);
    WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
    
    int attempts = 0;
    while (WiFi.status() != WL_CONNECTED && attempts < 30) {
        delay(500);
        Serial.print(".");
        attempts++;
    }
    
    if (WiFi.status() == WL_CONNECTED) {
        Serial.println("\nWiFi connected!");
        Serial.print("IP address: ");
        Serial.println(WiFi.localIP());
    } else {
        Serial.println("\nWiFi connection failed!");
    }
}

void setupMQTT() {
    mqttClient.setServer(MQTT_SERVER, MQTT_PORT);
    Serial.print("MQTT Server: ");
    Serial.print(MQTT_SERVER);
    Serial.print(":");
    Serial.println(MQTT_PORT);
}

bool reconnectMQTT() {
    Serial.print("Attempting MQTT connection...");
    
    String clientId = "ShipTrak_";
    clientId += DEVICE_ID;
    
    bool connected = false;
    
    if (strlen(MQTT_USER) > 0) {
        connected = mqttClient.connect(clientId.c_str(), MQTT_USER, MQTT_PASSWORD);
    } else {
        connected = mqttClient.connect(clientId.c_str());
    }
    
    if (connected) {
        Serial.println("connected!");
        return true;
    } else {
        Serial.print("failed, rc=");
        Serial.print(mqttClient.state());
        Serial.println(" - will retry in 5 seconds");
        return false;
    }
}

void setupMPU6050() {
    Serial.print("Initializing MPU6050...");
    
    // Wake up MPU6050
    Wire.beginTransmission(MPU6050_ADDR);
    Wire.write(MPU6050_REG_PWR_MGMT_1);
    Wire.write(0x00); // Wake up
    byte error = Wire.endTransmission(true);
    
    if (error == 0) {
        Serial.println("OK");
    } else {
        Serial.print("ERROR: ");
        Serial.println(error);
    }
    
    delay(100);
}

void readMPU6050() {
    Wire.beginTransmission(MPU6050_ADDR);
    Wire.write(MPU6050_REG_ACCEL_XOUT_H);
    Wire.endTransmission(false);
    Wire.requestFrom((uint8_t)MPU6050_ADDR, (uint8_t)6, (uint8_t)true);
    
    int16_t accXRaw = Wire.read() << 8 | Wire.read();
    int16_t accYRaw = Wire.read() << 8 | Wire.read();
    int16_t accZRaw = Wire.read() << 8 | Wire.read();
    
    // Convert to g (±2g range, 16384 LSB/g)
    sensorData.accX = accXRaw / 16384.0;
    sensorData.accY = accYRaw / 16384.0;
    sensorData.accZ = accZRaw / 16384.0;
}

void calculateTilt() {
    // Calculate roll and pitch from accelerometer
    // Roll: rotation around X-axis (left/right tilt)
    // Pitch: rotation around Y-axis (front/back tilt)
    
    sensorData.roll = atan2(sensorData.accY, sensorData.accZ) * 180.0 / PI;
    sensorData.pitch = atan2(-sensorData.accX, sqrt(sensorData.accY * sensorData.accY + sensorData.accZ * sensorData.accZ)) * 180.0 / PI;
    
    // Yaw cannot be determined from accelerometer alone
    // Using heading from GPS if available
    sensorData.yaw = sensorData.heading;
}

void readGPS() {
    sensorData.gpsValid = gps.location.isValid();
    
    if (sensorData.gpsValid) {
        sensorData.latitude = gps.location.lat();
        sensorData.longitude = gps.location.lng();
        sensorData.altitude = gps.altitude.meters();
        sensorData.speed = gps.speed.knots();  // Already in knots
        sensorData.heading = gps.course.deg();
        sensorData.satellites = gps.satellites.value();
    }
    
    // Debug output
    Serial.println("--- Sensor Data ---");
    Serial.print("GPS Valid: ");
    Serial.println(sensorData.gpsValid ? "Yes" : "No");
    
    if (sensorData.gpsValid) {
        Serial.print("Position: ");
        Serial.print(sensorData.latitude, 6);
        Serial.print(", ");
        Serial.println(sensorData.longitude, 6);
        Serial.print("Speed: ");
        Serial.print(sensorData.speed);
        Serial.println(" knots");
        Serial.print("Satellites: ");
        Serial.println(sensorData.satellites);
    }
    
    Serial.print("Roll: ");
    Serial.print(sensorData.roll);
    Serial.print("° | Pitch: ");
    Serial.print(sensorData.pitch);
    Serial.println("°");
    Serial.println();
}

void sendData() {
    if (!sensorData.gpsValid) {
        Serial.println("GPS not valid, skipping data send...");
        return;
    }
    
    // Try MQTT first, fallback to HTTP
    if (mqttClient.connected()) {
        sendViaMQTT();
    } else {
        sendViaHTTP();
    }
}

void sendViaMQTT() {
    // Create JSON payload
    StaticJsonDocument<512> doc;
    
    doc["device_id"] = DEVICE_ID;
    doc["timestamp"] = millis() / 1000; // Relative timestamp
    
    JsonObject gpsObj = doc.createNestedObject("gps");
    gpsObj["lat"] = sensorData.latitude;
    gpsObj["lon"] = sensorData.longitude;
    gpsObj["alt"] = sensorData.altitude;
    gpsObj["speed"] = sensorData.speed;
    gpsObj["heading"] = sensorData.heading;
    gpsObj["satellites"] = sensorData.satellites;
    
    JsonObject tiltObj = doc.createNestedObject("tilt");
    tiltObj["roll"] = sensorData.roll;
    tiltObj["pitch"] = sensorData.pitch;
    tiltObj["yaw"] = sensorData.yaw;
    tiltObj["acc_x"] = sensorData.accX;
    tiltObj["acc_y"] = sensorData.accY;
    tiltObj["acc_z"] = sensorData.accZ;
    
    // Serialize to string
    char payload[512];
    serializeJson(doc, payload);
    
    // Build topic: shiptrak/{device_id}/data
    String topic = "shiptrak/";
    topic += DEVICE_ID;
    topic += "/data";
    
    // Publish
    if (mqttClient.publish(topic.c_str(), payload)) {
        Serial.println("MQTT: Data sent successfully");
    } else {
        Serial.println("MQTT: Failed to send data");
        // Fallback to HTTP
        sendViaHTTP();
    }
}

void sendViaHTTP() {
    if (WiFi.status() != WL_CONNECTED) {
        Serial.println("HTTP: WiFi not connected");
        return;
    }
    
    HTTPClient http;
    http.begin(API_ENDPOINT);
    http.addHeader("Content-Type", "application/json");
    
    if (strlen(API_KEY) > 0) {
        http.addHeader("X-API-Key", API_KEY);
    }
    
    // Create JSON payload
    StaticJsonDocument<512> doc;
    
    doc["device_id"] = DEVICE_ID;
    
    JsonObject gpsObj = doc.createNestedObject("gps");
    gpsObj["lat"] = sensorData.latitude;
    gpsObj["lon"] = sensorData.longitude;
    gpsObj["alt"] = sensorData.altitude;
    gpsObj["speed"] = sensorData.speed;
    gpsObj["heading"] = sensorData.heading;
    gpsObj["satellites"] = sensorData.satellites;
    
    JsonObject tiltObj = doc.createNestedObject("tilt");
    tiltObj["roll"] = sensorData.roll;
    tiltObj["pitch"] = sensorData.pitch;
    tiltObj["yaw"] = sensorData.yaw;
    tiltObj["acc_x"] = sensorData.accX;
    tiltObj["acc_y"] = sensorData.accY;
    tiltObj["acc_z"] = sensorData.accZ;
    
    String payload;
    serializeJson(doc, payload);
    
    int httpCode = http.POST(payload);
    
    if (httpCode > 0) {
        Serial.print("HTTP: Response code: ");
        Serial.println(httpCode);
        
        if (httpCode == HTTP_CODE_OK || httpCode == HTTP_CODE_CREATED) {
            String response = http.getString();
            Serial.println("HTTP: Data sent successfully");
        }
    } else {
        Serial.print("HTTP: Error: ");
        Serial.println(http.errorToString(httpCode));
    }
    
    http.end();
}
