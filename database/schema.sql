CREATE DATABASE IF NOT EXISTS midterm_db;
USE midterm_db;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'user'
);

CREATE TABLE comments (
    comment_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    content TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- Insert dummy data (Passwords are stored as plain text to easily demonstrate SQLi)
INSERT INTO users (username, password, role) VALUES
('admin', 'admin123', 'admin'),
('victim', 'password', 'user');

INSERT INTO comments (user_id, content) VALUES
(2, 'This is a benign test comment.');
