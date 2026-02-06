CREATE DATABASE IF NOT EXISTS simple_blog;
USE simple_blog;

CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed some data
INSERT INTO comments (author, content) VALUES 
('Alice', 'This is a great article!'),
('Bob', 'I disagree with point number 2, but good read.');