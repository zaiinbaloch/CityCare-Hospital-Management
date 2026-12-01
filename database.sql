/* ===== Hospital Management System - COMPLETE DATABASE ===== */
/* Roman Urdu: Ye comments slash-star wale hain, is liye paste karte waqt line break kho bhi jaye to koi masla nahi. */
/* Behtar tareeqa: phpMyAdmin > Import tab se ye poori file upload kar dein. */

CREATE DATABASE IF NOT EXISTS hospital_db;

USE hospital_db;

/* ---------- TABLE 1: users (admin, doctor, patient teeno isi mein) ---------- */
/* UNIQUE email = ek email se ek hi account. VARCHAR(255) password = hash lamba hota hai. */
/* specialization sirf doctors ke liye hai (patient/admin ke liye khali rehti hai). */
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  gender VARCHAR(10) NOT NULL,
  age INT NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'patient',
  specialization VARCHAR(100) NOT NULL DEFAULT '',
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

/* ---------- TABLE 2: appointments (patient ki doctor ke saath booking) ---------- */
/* NAYI CHEEZ (Roman Urdu): FOREIGN KEY do tables ko jorti hai. patient_id/doctor_id users table ki id hi ho sakti hai. */
/* ON DELETE CASCADE ka matlab: agar user delete ho jaye to us ki appointments bhi khud delete ho jayen. */
CREATE TABLE IF NOT EXISTS appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  doctor_id INT NOT NULL,
  appointment_date DATE NOT NULL,
  time_slot VARCHAR(30) NOT NULL,
  reason VARCHAR(255) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE CASCADE
);

/* ---------- TABLE 3: prescriptions (doctor ka likha hua nuskha) ---------- */
/* appointment_id UNIQUE hai: ek appointment ka sirf ek prescription ban sakta hai. */
CREATE TABLE IF NOT EXISTS prescriptions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  appointment_id INT NOT NULL UNIQUE,
  patient_id INT NOT NULL,
  doctor_id INT NOT NULL,
  diagnosis VARCHAR(255) NOT NULL,
  medicines TEXT NOT NULL,
  notes TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
  FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE CASCADE
);
