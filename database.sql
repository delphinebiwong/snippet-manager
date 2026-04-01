-- SnipVault Database Schema
-- Run: mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS snippet_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE snippet_manager;

-- Users table
CREATE TABLE IF NOT EXISTS users (
  user_id  INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  email    VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role     ENUM('user','admin') DEFAULT 'user',
  avatar   VARCHAR(255) DEFAULT 'avatar.png',
  bio      TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Snippets table
CREATE TABLE IF NOT EXISTS snippets (
  snippet_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  title      VARCHAR(255) NOT NULL,
  code       TEXT,
  language   VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Tags table
CREATE TABLE IF NOT EXISTS tags (
  tag_id INT AUTO_INCREMENT PRIMARY KEY,
  name   VARCHAR(50) NOT NULL
);

-- Snippet ↔ Tag pivot
CREATE TABLE IF NOT EXISTS snippet_tags (
  snippet_id INT NOT NULL,
  tag_id     INT NOT NULL,
  PRIMARY KEY (snippet_id, tag_id),
  FOREIGN KEY (snippet_id) REFERENCES snippets(snippet_id) ON DELETE CASCADE,
  FOREIGN KEY (tag_id)     REFERENCES tags(tag_id)         ON DELETE CASCADE
);
