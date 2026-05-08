CREATE DATABASE lms_db;


CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    address VARCHAR(150),
    status ENUM('active','inactive') DEFAULT 'active',
    join_date DATE DEFAULT (CURRENT_DATE)
);


CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    author VARCHAR(100),
    category VARCHAR(100),
    quantity INT
);


CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user',
    member_id INT NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE ON UPDATE CASCADE
);


CREATE TABLE borrow (
    borrow_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT,
    book_id INT,
    borrow_date DATE,
    return_date DATE,
    status VARCHAR(20),
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE ON UPDATE CASCADE
);


INSERT INTO users(name,email,password,role)
VALUES('Admin','admin@gmail.com',
'$2y$10$IlzMwPKyFckjWbwBIAnAHeeDuXCuowkg4WaW2JlTU0YqeMRJPEvaq',
'admin');

INSERT INTO users(name,email,password,role,member_id)
VALUES(
'Nimal Perera',
'nimal@gmail.com',
'$2y$10$IlzMwPKyFckjWbwBIAnAHeeDuXCuowkg4WaW2JlTU0YqeMRJPEvaq',
'user',
1
);