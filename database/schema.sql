-- HappyPulse Database Schema
-- MySQL Database Creation Script

-- Create database
CREATE DATABASE IF NOT EXISTS happypulse_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE happypulse_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT 1,
    last_login TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_username (username)
) ENGINE=InnoDB;

-- Mood entries table
CREATE TABLE IF NOT EXISTS mood_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    mood ENUM('happy', 'sad', 'angry', 'neutral') NOT NULL,
    entry_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_mood (mood),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- Contact messages table (for contact form)
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- User sessions table (for better session management)
CREATE TABLE IF NOT EXISTS user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_id VARCHAR(128) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL,
    is_active BOOLEAN DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_session_id (session_id),
    INDEX idx_user_id (user_id),
    INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB;

-- Security logs table
CREATE TABLE IF NOT EXISTS security_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    event_type VARCHAR(50) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_event_type (event_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- Insert sample data (optional)
-- INSERT INTO users (username, email, password) VALUES 
-- ('demo_user', 'demo@happypulse.com', '$2y$10$example_hashed_password');

-- Views for easier data access
CREATE VIEW user_mood_stats AS
SELECT 
    u.id as user_id,
    u.username,
    COUNT(me.id) as total_entries,
    COUNT(CASE WHEN me.mood = 'happy' THEN 1 END) as happy_count,
    COUNT(CASE WHEN me.mood = 'sad' THEN 1 END) as sad_count,
    COUNT(CASE WHEN me.mood = 'angry' THEN 1 END) as angry_count,
    COUNT(CASE WHEN me.mood = 'neutral' THEN 1 END) as neutral_count,
    MAX(me.created_at) as last_entry_date
FROM users u
LEFT JOIN mood_entries me ON u.id = me.user_id
GROUP BY u.id, u.username;

-- Stored procedure for cleaning old sessions
DELIMITER //
CREATE PROCEDURE CleanExpiredSessions()
BEGIN
    DELETE FROM user_sessions 
    WHERE expires_at < NOW() OR is_active = 0;
END //
DELIMITER ;

-- Event scheduler to clean expired sessions daily (optional)
-- SET GLOBAL event_scheduler = ON;
-- CREATE EVENT IF NOT EXISTS clean_sessions_daily
-- ON SCHEDULE EVERY 1 DAY
-- DO CALL CleanExpiredSessions();

-- Triggers for automatic logging
DELIMITER //
CREATE TRIGGER after_user_insert
    AFTER INSERT ON users
    FOR EACH ROW
BEGIN
    INSERT INTO security_logs (user_id, event_type, description)
    VALUES (NEW.id, 'USER_REGISTERED', CONCAT('New user registered: ', NEW.username));
END //

CREATE TRIGGER after_mood_entry_insert
    AFTER INSERT ON mood_entries
    FOR EACH ROW
BEGIN
    UPDATE users SET updated_at = NOW() WHERE id = NEW.user_id;
END //
DELIMITER ;

-- Add indexes for better performance
CREATE INDEX idx_mood_entries_user_date ON mood_entries(user_id, created_at);
CREATE INDEX idx_users_active ON users(is_active);

-- Add constraints
ALTER TABLE users ADD CONSTRAINT chk_email_format 
CHECK (email REGEXP '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$');

ALTER TABLE users ADD CONSTRAINT chk_username_length 
CHECK (CHAR_LENGTH(username) >= 3);

COMMIT; 