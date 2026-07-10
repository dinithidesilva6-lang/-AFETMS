# AFETMS - Automated Food Expiry Tracking Management System

![Status](https://img.shields.io/badge/status-active-brightgreen)
![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-database-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-blue)

Smart food expiry tracking system with **FEFO (First-Expiry-First-Out)** logic, multi-role access, and real-time dashboard analytics — built with PHP & MySQL.

---

## 📋 About

AFETMS helps food businesses, restaurants, and inventory managers keep track of stock, categories, and expiry dates efficiently. It reduces food waste by highlighting items that are close to expiring, using **FEFO principles** to prioritize what should be used or sold first.

## ✨ Features

- 📊 **Interactive Dashboard** — real-time stats on total products, categories, sales, and expiry alerts
- 📈 **Monthly Sales Trend** — visual chart tracking sales performance over the year
- 🥫 **Stock Categories Breakdown** — donut chart showing stock distribution (Dairy, Meat & Seafood, Vegetables, Dry Food, etc.)
- ⏰ **FEFO Logic** — First-Expiry-First-Out prioritization to reduce food waste
- 👥 **Multi-Role Access** — Admin, Staff, and Chef roles with different permissions
- 📦 **Product & Stock Management** — add, update, and track inventory items
- 🏷️ **Category Management** — organize products into categories and subcategories
- 🧾 **QR Code Support** — view stock details via QR codes
- 🛒 **Sales Tracking** — record and monitor sales transactions

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript |
| Charts | Chart.js (or similar) |
| Server | Apache (via XAMPP) |

## 🚀 Getting Started

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP)
- A web browser

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/dinithidesilva6-lang/-AFETMS.git
   ```

2. **Move the project into your XAMPP `htdocs` folder**
   ```
   C:\xampp\htdocs\afetms
   ```

3. **Set up the database**
   - Start XAMPP (Apache + MySQL)
   - Open `phpMyAdmin` (`http://localhost/phpmyadmin`)
   - Create a new database (e.g. `afetms_db`)
   - Import the provided `.sql` file (if available)

4. **Configure the database connection**
   - Create a `config.php` file in the project root (this file is excluded from Git via `.gitignore` for security)
   - Add your database credentials:
     ```php
     <?php
     $host = "localhost";
     $db_user = "root";
     $db_pass = "";
     $db_name = "afetms_db";

     $conn = new mysqli($host, $db_user, $db_pass, $db_name);

     if ($conn->connect_error) {
         die("Connection failed: " . $conn->connect_error);
     }
     ?>
     ```

5. **Run the project**
   - Open your browser and go to:
     ```
     http://localhost/afetms/index.php
     ```

## 📁 Project Structure

```
afetms/
├── index.php              # Main dashboard
├── sidebar.php            # Navigation sidebar
├── add_item.php           # Add new product/item
├── add_stock.php          # Add stock entries
├── get_sub_categories.php # Fetch subcategories (AJAX)
├── view_stock.php         # View stock listing
├── view_qr.php            # QR code viewer
├── config.php             # Database config (not tracked in Git)
└── .gitignore
```

## 📸 Screenshots

*Dashboard preview — add your screenshot here*

## 🗺️ Roadmap

- [ ] Expiry notification emails
- [ ] Export reports to PDF/Excel
- [ ] Barcode scanning support
- [ ] Mobile-responsive improvements

## 👩‍💻 Author

**Dinithi Silva**
Student, HNDIT — Badulla Institute of Technology

## 📄 License

This project is open for educational purposes. Feel free to fork and adapt it.
