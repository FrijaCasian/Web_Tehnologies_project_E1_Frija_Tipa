<?php
/**
 * Complete Database Schema for BabyInfoWeb
 * Run this script to create all necessary tables
 */

$schema = "

CREATE DATABASE IF NOT EXISTS babyinfoweb;
USE babyinfoweb;

-- ==================== FAMILIES/USERS TABLE ====================
CREATE TABLE IF NOT EXISTS families (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('family', 'admin') NOT NULL DEFAULT 'family',
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    phone VARCHAR(20),
    profile_photo VARCHAR(255),
    bio TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_is_active (is_active),
    INDEX idx_role (role)
);
ALTER TABLE families ADD COLUMN IF NOT EXISTS role ENUM('family', 'admin') NOT NULL DEFAULT 'family';

-- ==================== CHILDREN TABLE ====================
CREATE TABLE IF NOT EXISTS children (
    id INT AUTO_INCREMENT PRIMARY KEY,
    family_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    birth_date DATE NOT NULL,
    gender ENUM('M', 'F', 'Other') DEFAULT NULL,
    photo_path VARCHAR(255),
    blood_type VARCHAR(10),
    allergies TEXT,
    notes TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (family_id) REFERENCES families(id) ON DELETE CASCADE,
    INDEX idx_family_id (family_id),
    INDEX idx_birth_date (birth_date)
);

-- ==================== TIMELINE EVENTS TABLE ====================
CREATE TABLE IF NOT EXISTS timeline_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    child_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    event_type ENUM('feeding', 'sleep', 'medical', 'milestone', 'photo', 'video', 'activity') NOT NULL,
    media_path VARCHAR(255),
    event_date TIMESTAMP NOT NULL,
    is_shared BOOLEAN DEFAULT FALSE,
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (child_id) REFERENCES children(id) ON DELETE CASCADE,
    INDEX idx_child_id (child_id),
    INDEX idx_event_type (event_type),
    INDEX idx_event_date (event_date),
    INDEX idx_is_featured (is_featured)
);

-- ==================== SCHEDULES TABLE ====================
CREATE TABLE IF NOT EXISTS schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    child_id INT NOT NULL,
    schedule_type ENUM('feeding', 'sleep', 'activity', 'medical', 'other') NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    scheduled_date DATE NOT NULL,
    notes TEXT,
    is_completed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (child_id) REFERENCES children(id) ON DELETE CASCADE,
    INDEX idx_child_id (child_id),
    INDEX idx_scheduled_date (scheduled_date),
    INDEX idx_schedule_type (schedule_type)
);

-- ==================== MEDIA TABLE ====================
CREATE TABLE IF NOT EXISTS media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    child_id INT NOT NULL,
    title VARCHAR(150),
    description TEXT,
    file_path VARCHAR(255) NOT NULL,
    media_type ENUM('photo', 'video', 'audio', 'document') NOT NULL,
    file_size INT,
    duration INT,
    mime_type VARCHAR(100),
    is_shared BOOLEAN DEFAULT FALSE,
    uploaded_date TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (child_id) REFERENCES children(id) ON DELETE CASCADE,
    INDEX idx_child_id (child_id),
    INDEX idx_media_type (media_type),
    INDEX idx_uploaded_date (uploaded_date)
);

-- ==================== MEDICAL RECORDS TABLE ====================
CREATE TABLE IF NOT EXISTS medical_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    child_id INT NOT NULL,
    record_type ENUM('vaccination', 'checkup', 'illness', 'medication', 'allergy', 'measurement') NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    record_date DATE NOT NULL,
    healthcare_provider VARCHAR(150),
    notes TEXT,
    attachment_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (child_id) REFERENCES children(id) ON DELETE CASCADE,
    INDEX idx_child_id (child_id),
    INDEX idx_record_type (record_type),
    INDEX idx_record_date (record_date)
);

-- ==================== RELATIONSHIPS TABLE ====================
CREATE TABLE IF NOT EXISTS relationships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    child_id INT NOT NULL,
    related_child_id INT NOT NULL,
    relationship_type ENUM('sibling', 'cousin', 'friend', 'classmate', 'neighbor') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (child_id) REFERENCES children(id) ON DELETE CASCADE,
    FOREIGN KEY (related_child_id) REFERENCES children(id) ON DELETE CASCADE,
    UNIQUE KEY unique_relationship (child_id, related_child_id),
    INDEX idx_child_id (child_id),
    INDEX idx_related_child_id (related_child_id),
    INDEX idx_relationship_type (relationship_type)
);

-- ==================== API TOKENS TABLE ====================
CREATE TABLE IF NOT EXISTS api_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    family_id INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    token_name VARCHAR(100),
    scope VARCHAR(255),
    last_used TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (family_id) REFERENCES families(id) ON DELETE CASCADE,
    INDEX idx_family_id (family_id),
    INDEX idx_token (token),
    INDEX idx_is_active (is_active)
);

-- ==================== AUDIT LOG TABLE ====================
CREATE TABLE IF NOT EXISTS audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    family_id INT,
    action VARCHAR(100) NOT NULL,
    resource_type VARCHAR(50),
    resource_id INT,
    changes JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (family_id) REFERENCES families(id) ON DELETE SET NULL,
    INDEX idx_family_id (family_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
);

-- ==================== SHARING TABLE ====================
CREATE TABLE IF NOT EXISTS sharing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    timeline_event_id INT,
    media_id INT,
    shared_with_email VARCHAR(100),
    share_type ENUM('rss', 'link', 'social') NOT NULL,
    is_public BOOLEAN DEFAULT FALSE,
    access_token VARCHAR(255),
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (timeline_event_id) REFERENCES timeline_events(id) ON DELETE SET NULL,
    FOREIGN KEY (media_id) REFERENCES media(id) ON DELETE SET NULL,
    INDEX idx_access_token (access_token),
    INDEX idx_share_type (share_type)
);

-- ==================== TEST DATA ====================
INSERT INTO families (username, email, password_hash, role, first_name, last_name) 
VALUES ('demo_family', 'demo@babyinfoweb.com', '\$2y\$10\$k3U7avZF8WtC0UIbyQ0sH.CI3YHu3BYjigtRnw4KEyLeCfoeUiEUy', 'admin', 'Demo', 'Family')
ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), role = VALUES(role);

INSERT INTO children (family_id, name, birth_date, gender) 
SELECT id, 'Alex Johnson', '2025-06-15', 'M' FROM families WHERE username = 'demo_family'
ON DUPLICATE KEY UPDATE birth_date = VALUES(birth_date);

INSERT INTO children (family_id, name, birth_date, gender) 
SELECT id, 'Emma Johnson', '2023-03-22', 'F' FROM families WHERE username = 'demo_family'
ON DUPLICATE KEY UPDATE birth_date = VALUES(birth_date);

";

// Return schema string for use in installation script
return $schema;
?>
