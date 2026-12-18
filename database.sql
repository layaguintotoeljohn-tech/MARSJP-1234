CREATE DATABASE IF NOT EXISTS jpp_portfolio
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE jpp_portfolio;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    category VARCHAR(100) DEFAULT 'Design',
    description TEXT,
    image VARCHAR(255) DEFAULT NULL,
    video VARCHAR(255) DEFAULT NULL,
    project_url VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL,
    subject VARCHAR(180) DEFAULT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS site_content (
    id INT PRIMARY KEY,
    full_name VARCHAR(180) NOT NULL DEFAULT 'JOHN PAUL A.PEMENTEL',
    headline VARCHAR(255) NOT NULL DEFAULT 'Multimedia Artist | Animation Technology Student',
    about_text TEXT,
    email VARCHAR(180) DEFAULT 'johnpaulpementel@gmail.com',
    phone VARCHAR(80) DEFAULT '',
    location VARCHAR(180) DEFAULT 'Sagay City, Negros Occidental',
    resume_file VARCHAR(255) DEFAULT NULL
);

ALTER TABLE projects ADD COLUMN IF NOT EXISTS video VARCHAR(255) DEFAULT NULL;

INSERT IGNORE INTO site_content (id, full_name, headline, about_text, email)
VALUES (
    1,
    'JOHN PAUL A.PEMENTEL',
    'Multimedia Artist | Animation Technology Student',
    'I am a BSEMC student majoring in Animation Technology who enjoys bringing ideas to life through movement and visual storytelling. I create 2D and 3D animation, storyboards, and multimedia projects, using tools such as Adobe Animate, Blender, and Photoshop as I continue developing my craft. Each project helps me grow as an animator and explore new ways to make stories engaging, expressive, and memorable.',
    'johnpaulpementel@gmail.com'
);
