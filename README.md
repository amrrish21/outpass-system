# 🏫 Outpass System

A web-based student outpass management system built with PHP and MySQL. This system allows students to log in and submit outpass requests, which can be printed as PDF documents.

---

## 📁 Project Structure

```
outpass-system/
├── fpdf/               # FPDF library for PDF generation
├── images/             # School logo and other images
├── config.php          # Database connection settings
├── login.php           # Student login page
├── form.php            # Outpass request form
├── submit.php          # Form submission handler
├── print_outpass.php   # PDF generation for outpass
├── style.css           # Stylesheet
└── outpass_db.sql      # Database schema
```

---

## ⚙️ Requirements

- [XAMPP](https://www.apachefriends.org/download.html) (includes Apache + MySQL + PHP)
- A modern web browser

---

## 🚀 Installation & Setup

### Step 1 — Install XAMPP

1. Download XAMPP from [https://www.apachefriends.org](https://www.apachefriends.org/download.html)
2. Run the installer and follow the on-screen instructions
3. Open the **XAMPP Control Panel**
4. Start both **Apache** and **MySQL** by clicking their respective **Start** buttons
5. Make sure both show a green status (running) before proceeding

> ⚠️ **Important:** Apache and MySQL must be running every time you use this system.

---

### Step 2 — Set Up the Database

1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click **New** in the left sidebar to create a new database
3. Enter `outpass_db` as the database name and click **Create**
4. Click the **Import** tab
5. Click **Choose File** and select `outpass_db.sql` from the project folder
6. Click **Go** to import the database schema and default user

---

### Step 3 — Change the Default Username & Password

The default login credentials are set in `outpass_db.sql`:

```sql
INSERT INTO users (username, password)
VALUES ('student1', '12345');
```

To change them:

1. Open **phpMyAdmin** → select `outpass_db` → open the `users` table
2. Click **Edit** on the existing row
3. Replace `student1` with your desired username
4. Replace `12345` with your desired password
5. Click **Go** to save

> 🔒 **Note:** Passwords are currently stored as plain text. For production use, consider hashing passwords with `password_hash()` in PHP.

Alternatively, you can edit `outpass_db.sql` directly before importing:

```sql
INSERT INTO users (username, password)
VALUES ('your_username', 'your_password');
```

---

### Step 4 — Add the School Logo

1. Find your school's logo image file
2. Rename it to exactly: **`school_logo`** (e.g., `school_logo.png` or `school_logo.jpg`)
3. Copy it into the `images/` folder inside the project directory

The outpass PDF will automatically display this logo when generating printouts.

---

### Step 5 — Install FPDF Library

This system uses the **FPDF** library to generate outpass PDFs. You need to download it and place it inside the project folder.

1. Go to the official FPDF website: [http://www.fpdf.org](http://www.fpdf.org)
2. Click **Download** and save the zip file
3. Extract the zip — you will get a folder called `fpdf`
4. Move the extracted `fpdf` folder into your `outpass-system` project folder
5. The final path should look like: `C:\xampp\htdocs\outpass-system\fpdf\`

> ⚠️ **Important:** The `fpdf` folder must be placed directly inside the `outpass-system` folder, not anywhere else. If it's missing or misplaced, PDF generation will fail.

---

### Step 6 — Place the Project in XAMPP

1. Copy the entire `outpass-system` project folder
2. Paste it into: `C:\xampp\htdocs\` (on Windows)
3. The final path should look like: `C:\xampp\htdocs\outpass-system\`

---

### Step 7 — Configure the Database Connection

Open `config.php` and verify the settings match your XAMPP setup:

```php
$host = "localhost";
$user = "root";        // default XAMPP MySQL username
$password = "";        // default XAMPP MySQL password (empty)
$database = "outpass_db";
```

> If you have set a custom MySQL password in XAMPP, update the `$password` field accordingly.

---

## 🌐 Running the System

1. Open the XAMPP Control Panel and ensure **Apache** and **MySQL** are **running**
2. Open your browser and navigate to:

```
http://localhost/outpass-system/login.php
```

3. Log in with your username and password
4. Fill in the outpass form and submit
5. Print the outpass as a PDF using the print option

---

## 🛠️ Troubleshooting

| Problem | Solution |
|---|---|
| Page not loading | Make sure Apache is started in XAMPP |
| Database error | Make sure MySQL is started and `outpass_db` is imported |
| Logo not showing on PDF | Ensure the file is named `school_logo` and placed in the `images/` folder |
| Can't log in | Check the `users` table in phpMyAdmin for correct credentials |
| Port conflict on Apache | Change Apache port in XAMPP settings (default: 80) |

---

## 📌 Notes

- This project is intended for local/intranet use within a school environment
- Make sure XAMPP's Apache and MySQL are always started before accessing the system
- The `fpdf/` folder contains the FPDF library — do not delete or modify it

---

*Built for school outpass management. Powered by PHP, MySQL, and FPDF.*
