-- Creating the database
CREATE DATABASE IF NOT EXISTS library_reservation;
USE library_reservation;

-- Users who register with the library
CREATE TABLE IF NOT EXISTS users (
    username VARCHAR(50) PRIMARY KEY,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(60) NOT NULL,
    surname VARCHAR(60) NOT NULL,
    address_line1 VARCHAR(120) NOT NULL,
    address_line2 VARCHAR(120) NOT NULL,
    city VARCHAR(80) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    mobile CHAR(10) NOT NULL
);

-- Book categories used in the search dropdown
CREATE TABLE IF NOT EXISTS categories (
    category_id CHAR(3) PRIMARY KEY,
    category_description VARCHAR(80) NOT NULL
);

-- Books held by the library
CREATE TABLE IF NOT EXISTS books (
    isbn VARCHAR(20) PRIMARY KEY,
    book_title VARCHAR(200) NOT NULL,
    author VARCHAR(150) NOT NULL,
    edition INT NOT NULL,
    publication_year INT NOT NULL,
    category_id CHAR(3) NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);

-- Current reservations. ISBN as the primary key allows a book to only have one current reservation at a time
CREATE TABLE IF NOT EXISTS reservations (
    isbn VARCHAR(20) PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    reserved_date DATE NOT NULL,
    FOREIGN KEY (isbn) REFERENCES books(isbn),
    FOREIGN KEY (username) REFERENCES users(username)
);

-- Add categoresise
INSERT IGNORE INTO categories (category_id, category_description) VALUES
('001', 'Health'),
('002', 'Business'),
('003', 'Biography'),
('004', 'Technology'),
('005', 'Travel'),
('006', 'Self-Help'),
('007', 'Cookery'),
('008', 'Fiction');

-- Add example books
INSERT IGNORE INTO books (isbn, book_title, author, edition, publication_year, category_id) VALUES
('093-403992', 'Computers in Business', 'Alicia ONeill', 3, 1997, '002'),
('23472-8729', 'Exploring Peru', 'Stephanie Birchi', 4, 2005, '005'),
('237-34823', 'Business Strategy', 'Joe Peppard', 2, 2002, '002'),
('23u8-923849', 'A Guide to Nutrition', 'John Thorpe', 2, 1997, '001'),
('2983-3494', 'Cooking for Children', 'Anabelle Sharpe', 1, 2003, '007'),
('82n8-308', 'Computers for Idiots', 'Susan ONeill', 5, 1998, '004'),
('9823-23984', 'My Life in Picture', 'Kevin Graham', 8, 2004, '003'),
('9823-2403-0', 'DaVinci Code', 'Dan Brown', 1, 2003, '008'),
('98234-029384', 'My Ranch in Texas', 'George Bush', 2, 2005, '001'),
('9823-98345', 'How to Cook Italian Food', 'Jamie Oliver', 1, 2005, '007'),
('9823-98487', 'Optimising Your Business', 'Cleo Blair', 1, 2001, '002'),
('988745-234', 'Tara Road', 'Maeve Binchy', 4, 2002, '008'),
('993-004-00', 'My Life in Bits', 'John Smith', 2, 2001, '001'),
('9987-0039882', 'Shooting History', 'Jon Snow', 1, 2003, '003'),
('978-0000000001', 'Learning Python', 'Mark Lutz', 5, 2013, '004'),
('978-0000000002', 'Clean Code', 'Robert C. Martin', 1, 2008, '004'),
('978-0000000003', 'The Pragmatic Programmer', 'David Thomas', 2, 2019, '004'),
('978-0000000004', 'Atomic Habits', 'James Clear', 1, 2018, '006'),
('978-0000000005', 'The Psychology of Money', 'Morgan Housel', 1, 2020, '002'),
('978-0000000006', 'The Hobbit', 'J. R. R. Tolkien', 1, 1937, '008');

INSERT IGNORE INTO users (
    username,
    password_hash,
    first_name,
    surname,
    address_line1,
    address_line2,
    city,
    telephone,
    mobile
)
VALUES
(
    'alanjmckenna',
    '$2y$12$HDutqi3lv4B2yze9GnXfq.N4Go.iK0y6r.VwkAhK8G4yrWKvOrNE.',
    'Alan',
    'McKenna',
    '38 Cranley Road',
    'Fairview',
    'Dublin',
    '9998377',
    '0856625567'
),
(
    'joecrotty',
    '$2y$12$AyeNtW6ICgCRz9hVzQvaJe11QopT01B/O.ojpNWhsWU2v7UhiFcDi',
    'Joseph',
    'Crotty',
    'Apt 5 Clyde Road',
    'Donnybrook',
    'Dublin',
    '8887889',
    '0876554456'
),
(
    'tommy100',
    '$2y$12$3twiWYVl5x1TU5sAuGB11OsWkByvsVUeldlTCkLYgx.4R3rJup/4a',
    'tom',
    'behan',
    '14 hyde road',
    'dalkey',
    'dublin',
    '9983747',
    '0876738782'
);