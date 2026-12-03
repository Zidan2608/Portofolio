-- =====================================================
-- MIGRATION: 4 Features untuk Rental Mobil
-- Run this in phpMyAdmin or mysql CLI
-- =====================================================

-- Add email column to users table
ALTER TABLE users ADD COLUMN email VARCHAR(255) NULL UNIQUE AFTER password;

-- Add password reset fields
ALTER TABLE users ADD COLUMN reset_token VARCHAR(255) NULL AFTER email;
ALTER TABLE users ADD COLUMN reset_expires DATETIME NULL AFTER reset_token;

-- Optional: Update existing admin user with email
-- UPDATE users SET email='admin@rentalmobil.com' WHERE role='admin';