<div align="center">

<div align="center">
  <img src="logo.png" alt="Centered Image" width="400">
</div>

# Monitr

![ESP32](https://img.shields.io/badge/ESP32-000000?style=for-the-badge&logo=espressif&logoColor=white)
![C++](https://img.shields.io/badge/C++-00599C?style=for-the-badge&logo=c%2B%2B&logoColor=white)
![Python](https://img.shields.io/badge/python-3670A0?style=for-the-badge&logo=python&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=000)

</div>

<br/>

> Smart environment and security monitoring system that combines an ESP32 sensor node, a Python analytics service, and a PHP web dashboard to detect anomalies in real time such as unusual temperature/humidity changes, unexpected motion, or abnormal network bandwidth usage.

---

I am currently expanding an existing ESP32 room monitoring project by developing a new Python analytics layer.

This initiative is heavily inspired by my current summer internship in the Infrastructure and Communications department at Dr. Nélio Mendonça Hospital. In my day to day role, I am developing practical skills in system administration and networking by visiting multiple healthcare centers, where I manage infrastructure and ensure seamless network integration for essential medical hardware.

## Goal

Turn simple room sensor data into actionable alerts, providing a low-cost monitoring solution for spaces like server rooms, storage areas, small offices, or home environments.

## Architecture

```
ESP32 (sensors) → PHP Backend + MySQL (storage) → Python Service (analysis/alerts) → PHP Dashboard (visualization)
```

- **ESP32** — reads temperature, humidity and bandwidth data
- **PHP + MySQL** — receives and stores sensor data, serves the web dashboard
- **Python** — reads stored data, detects anomalies, and triggers alerts

## Tech Stack

- C++ (ESP32 firmware)
- PHP + MySQL (backend & storage)
- Python (data analysis / anomaly detection — pandas, scikit-learn)
- JavaScript / Chart.js (dashboard visualization)

## Project Structure

```
MonitR/
├── sensor/          # ESP32 firmware (C++)
│   ├── sensor.ino
│   └── secret_example.h   # copy to secret.h and fill in WiFi / API settings
├── Backend/
│   └── api.php      # REST endpoint: POST stores readings, GET returns them
└── dataset/         # data collected by the sensor node (CSV export of MySQL)
    ├── temperatura_humidade.csv
    ├── passagens.csv
    └── bandwidth.csv
```

## Dataset

Real data collected by the ESP32 node and exported from the MySQL database `monitr`.
It is used to develop and test the Python anomaly detection service.

| File | Rows | Columns | Sampling |
|------|------|---------|----------|
| `temperatura_humidade.csv` | 1 060 | `ID`, `temperatura` (°C), `humidade` (%), `created_at` | every 60 s |
| `passagens.csv` | 1 029 | `ID`, `distancia` (cm), `created_at` | one row per detected passage (< 80 cm) |
| `bandwidth.csv` | 3 173 | `id`, `bytes_enviados`, `bytes_recebidos`, `created_at` | every 20 s (bytes in that window) |

**Collection period:** a short test on 2026-07-31, then continuous collection from 2026-08-26 14:23 to 2026-08-28 01:52 (~35 h).

**Value ranges:**
- Temperature: 21.6 – 23.8 °C (mean 23.0 °C)
- Humidity: 54.3 – 76.9 % (mean 62.3 %)
- Bandwidth: 0 – 40 477 bytes sent and 0 – 9 316 bytes received per 20 s window

> **Note:** the bandwidth data is **simulated** by the ESP32 (synthetic requests with random traffic spikes), not measured from real network traffic.

### Known issues

- **Passage sensor fault (IDs ~99 – 1000):** between 2026-08-26 22:46 and 2026-08-27 00:00 the ultrasonic sensor got stuck reading ~6.3 cm, producing ~900 false passages in about 70 minutes. Only ~130 rows in `passagens.csv` are real passages. These rows are kept on purpose as an example of a sensor malfunction for the anomaly detection service.
- The `created_at` timestamps are set by the database on insert, not by the ESP32.

## Status

- [x] ESP32 firmware (temperature/humidity, passages, simulated bandwidth)
- [x] PHP API (insert and query)
- [x] Dataset collected
- [ ] Database schema (`schema.sql`)
- [ ] Python anomaly detection service
- [ ] Web dashboard (Chart.js)
- [ ] Setup instructions
