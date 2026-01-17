CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 email VARCHAR(255) UNIQUE,
 password VARCHAR(255),
 role ENUM('user','admin') DEFAULT 'user'
);

