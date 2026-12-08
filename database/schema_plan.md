# Database Schema Plan: inventory_db

## 1. Table: users (Authentication & RBAC)
- id -> INT PRIMARY KEY AUTO_INCREMENT
- username -> VARCHAR(50) NOT NULL UNIQUE
- password_hash -> VARCHAR(255) NOT NULL
- role -> ENUM('admin', 'user') NOT NULL DEFAULT 'user'
- created_at -> TIMESTAMP DEFAULT CURRENT_TIMESTAMP

## 2. Table: devices (Core Inventory)
- id -> INT PRIMARY KEY AUTO_INCREMENT
- device_name -> VARCHAR(100) NOT NULL
- category -> VARCHAR(50) NOT NULL
- serial_number -> VARCHAR(100) NOT NULL UNIQUE
- status -> ENUM('available', 'loaned', 'defective') NOT NULL DEFAULT 'available'
- created_at -> TIMESTAMP DEFAULT CURRENT_TIMESTAMP

## 3. Table: audit_logs (Revision & IP Tracking)
- id -> INT PRIMARY KEY AUTO_INCREMENT
- user_id -> INT NOT NULL (FOREIGN KEY -> users.id)
- device_id -> INT NULL (FOREIGN KEY -> devices.id)
- action -> ENUM('CREATE', 'UPDATE', 'DELETE', 'LOGIN') NOT NULL
- change_details -> TEXT NOT NULL
- ip_address -> VARCHAR(45) NOT NULL
- created_at -> TIMESTAMP DEFAULT CURRENT_TIMESTAMP
