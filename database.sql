CREATE DATABASE gym_mvp;
USE gym_mvp;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255)
);

CREATE TABLE challenges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    challenge_name VARCHAR(255),
    completed BOOLEAN DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
