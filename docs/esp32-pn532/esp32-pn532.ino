/*
 * Alat absen di gerbang: ESP32 + modul NFC PN532 (mode I2C).
 * Setiap kartu yang ditempel dikirim ke Laravel:  POST /api/tap  {"uid": "04A1B2C3D4E5F6"}
 *
 * Library (Arduino IDE > Library Manager):
 *   - Adafruit PN532
 *   - ArduinoJson (v7)
 *
 * Kabel PN532 (I2C, saklar modul di posisi I2C):
 *   SDA -> GPIO21, SCL -> GPIO22, VCC -> 3.3V, GND -> GND
 *   IRQ -> GPIO4, RSTO -> GPIO5
 *
 * Opsional: LED hijau GPIO25, LED merah GPIO26, buzzer GPIO27.
 */

#include <WiFi.h>
#include <HTTPClient.h>
#include <WiFiClientSecure.h>
#include <Wire.h>
#include <Adafruit_PN532.h>
#include <ArduinoJson.h>

// ---------- Ganti sesuai kebutuhan ----------
const char* WIFI_SSID   = "NAMA_WIFI_SEKOLAH";
const char* WIFI_PASS   = "PASSWORD_WIFI";
const char* API_URL     = "https://absen.sekolahmu.sch.id/api/tap";
const char* TOKEN_ALAT  = "TEMPEL_TOKEN_DARI_php_artisan_alat:buat";
// -------------------------------------------

#define PN532_IRQ   4
#define PN532_RESET 5
#define LED_OK      25
#define LED_ERR     26
#define BUZZER      27

Adafruit_PN532 nfc(PN532_IRQ, PN532_RESET);

String uidTerakhir = "";
unsigned long waktuTerakhir = 0;

void bunyi(bool berhasil) {
  digitalWrite(berhasil ? LED_OK : LED_ERR, HIGH);
  if (berhasil) {
    tone(BUZZER, 2200, 120);
  } else {
    tone(BUZZER, 600, 120); delay(180); tone(BUZZER, 600, 120);
  }
  delay(600);
  digitalWrite(LED_OK, LOW);
  digitalWrite(LED_ERR, LOW);
}

void sambungWifi() {
  if (WiFi.status() == WL_CONNECTED) return;
  WiFi.begin(WIFI_SSID, WIFI_PASS);
  Serial.print("Menyambung WiFi");
  while (WiFi.status() != WL_CONNECTED) { delay(400); Serial.print("."); }
  Serial.println(" tersambung: " + WiFi.localIP().toString());
}

void kirimTap(const String& uid) {
  sambungWifi();

  WiFiClientSecure client;
  // Untuk uji coba saja. Di produksi, pasang sertifikat root CA domainmu dengan client.setCACert(...)
  client.setInsecure();

  HTTPClient http;
  http.begin(client, API_URL);
  http.addHeader("Content-Type", "application/json");
  http.addHeader("Accept", "application/json");
  http.addHeader("Authorization", String("Bearer ") + TOKEN_ALAT);

  int kode = http.POST("{\"uid\":\"" + uid + "\"}");
  String balasan = http.getString();
  http.end();

  JsonDocument doc;
  deserializeJson(doc, balasan);
  bool ok = doc["ok"] | false;
  const char* pesan = doc["pesan"] | "Tidak ada balasan";
  const char* nama = doc["siswa"]["nama"] | "-";

  Serial.printf("[%d] %s: %s\n", kode, nama, pesan);
  bunyi(ok);
}

void setup() {
  Serial.begin(115200);
  pinMode(LED_OK, OUTPUT);
  pinMode(LED_ERR, OUTPUT);
  pinMode(BUZZER, OUTPUT);

  sambungWifi();

  nfc.begin();
  if (!nfc.getFirmwareVersion()) {
    Serial.println("PN532 tidak terdeteksi. Cek kabel dan saklar mode I2C.");
    while (true) { bunyi(false); delay(2000); }
  }
  nfc.SAMConfig();
  Serial.println("Siap. Tempelkan kartu.");
}

void loop() {
  uint8_t uid[7];
  uint8_t panjang;

  if (nfc.readPassiveTargetID(PN532_MIFARE_ISO14443A, uid, &panjang, 500)) {
    String hex = "";
    for (uint8_t i = 0; i < panjang; i++) {
      if (uid[i] < 0x10) hex += "0";
      hex += String(uid[i], HEX);
    }
    hex.toUpperCase();

    // Kartu yang sama dalam 3 detik diabaikan
    if (hex == uidTerakhir && millis() - waktuTerakhir < 3000) return;
    uidTerakhir = hex;
    waktuTerakhir = millis();

    kirimTap(hex);
  }
}
