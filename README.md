# Student Achievement Management System (SAMS) 🎓

![SAMS Header](media/header.png)

> **Empowering SparkX HEI through data-driven academic monitoring and student accomplishment tracking.**

---

[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Chart.js](https://img.shields.io/badge/Chart.js-Analytics-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white)](https://www.chartjs.org/)

SAMS is a customized, full-stack management platform designed to bridge the gap between student activity logging and academic monitoring. Built specifically for **SparkX HEI**, it provides real-time insights into student performance, grade tracking, and professional achievement archiving.

## 🌟 Key Highlights

### 👨‍🎓 Student Experience
- **🚀 Dynamic Activity Tracking:** Log learning hours daily with instant visual feedback.
- **📊 Real-time Analytics:** Integrated **Pie Charts** for immediate activity breakdown.
- **🏆 Achievement Vault:** Securely upload and archive professional certificates (PDF/JPEG).
- **📱 Interactive Feed:** A built-in platform for sharing projects and campus updates.

### 👩‍🏫 Faculty & Admin Control
- **📋 Unified Profiles:** Comprehensive views combining registration data, logs, and achievements.
- **📈 Academic Oversight:** Monitor grade trends and performance metrics across departments.
- **📂 Data Export:** One-click export to Excel for official reporting and offline analysis.

## 🛠️ Tech Stack

- **Backend:** Custom PHP Logic with MySQL Database.
- **Frontend:** Responsive HTML5, Vanilla CSS3, and JavaScript.
- **Visuals:** **Chart.js** for high-impact data visualization.
- **Content:** **TinyMCE** integration for rich-text post sharing.

## � Quick Start

### 1. Prerequisites
Ensure you have **XAMPP** (or similar) installed. This project is configured to run on MySQL port **3307**.

### 2. Setup
1. Create a database named `sams_db` in phpMyAdmin.
2. Import `student.sql`.
3. Start Apache and MySQL (Port 3307).

For detailed setup instructions, please refer to the [**Setup Guide**](SETUP_GUIDE.md).

## 🔑 Demo Access

| Role | Username / Email | Password |
| :--- | :--- | :--- |
| **Administrator** | `admin@sams.com` | `admin123` |
| **Faculty** | `teacher@sams.com` | `teacher123` |
| **Student** | `student@sams.com` | `student123` |

## 📁 Project Structure

```text
SAMS/
├── admin/          # Administrator dashboard and controls
├── teacher/        # Faculty monitoring and grade management
├── student/        # Student activity portal
├── Achieve/        # Social feed and achievement module
├── media/          # Project assets and visuals
└── student.sql     # Database schema and sample data
```

---
*Developed with ❤️ for the SparkX HEI initiative.*
