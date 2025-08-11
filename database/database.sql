-- Create Database
CREATE DATABASE IF NOT EXISTS patient_registration;

-- Use the created database
USE patient_registration;

-- Create patients table with segmented sections
CREATE TABLE patients (
    -- Section 1: Patient Information
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_uid VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    contact_number VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    date_of_birth DATE NOT NULL,

    -- Section 2: Health Information
    blood_group VARCHAR(10),
    allergies TEXT,
    existing_conditions TEXT,
    current_medication TEXT,

    -- Section 3: Patient Type
    patient_type ENUM('New', 'Returning') DEFAULT 'New',

    -- Section 4: Patient Visit
    visit_reason TEXT,
    visit_date DATETIME DEFAULT CURRENT_TIMESTAMP,

    -- Section 5: Insurance
    employer VARCHAR(100),
    insurance_provider VARCHAR(100),
    insurance_policy_number VARCHAR(50),

    -- Metadata
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create appointments table
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100),
    doctor_name VARCHAR(100),
    appointment_date DATE,
    appointment_time TIME,
    treatment_type VARCHAR(100)
);

-- Create outpatient table
CREATE TABLE outpatient (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100),
    doctor_name VARCHAR(100),
    visit_date DATE,
    symptoms TEXT,
    diagnosis TEXT,
    treatment TEXT,
    medicines TEXT,
    lab_required ENUM('Yes','No')
);

-- Create outpatient billing table
CREATE TABLE outpatient_billing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visit_id INT,
    patient_name VARCHAR(100),
    doctor_name VARCHAR(100),
    amount DECIMAL(10,2),
    status VARCHAR(50),
    FOREIGN KEY (visit_id) REFERENCES outpatient(id)
);

-- Create payroll table
CREATE TABLE payroll (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id VARCHAR(50),
    base_salary DECIMAL(10,2),
    allowances DECIMAL(10,2),
    deductions DECIMAL(10,2),
    net_salary DECIMAL(10,2),
    generated_on DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Create accounts table
CREATE TABLE accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(50),
    description TEXT,
    amount DECIMAL(10,2),
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
);
