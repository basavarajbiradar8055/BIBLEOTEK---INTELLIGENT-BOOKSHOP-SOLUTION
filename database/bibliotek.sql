-- =========================================================
-- Bibliotek - online bookshop database (MySQL / MariaDB)
-- 8 tables. Run setup.php once, or import this file in phpMyAdmin.
-- =========================================================

-- admins who manage the shop (password is stored with password_hash)
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL
);

-- customers who buy books
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- main groups, for example Fiction
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
);

-- smaller groups inside a category, for example Historical (inside Fiction)
CREATE TABLE sub_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- books: a book belongs to one sub category (and so to its category)
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sub_category_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    cover VARCHAR(255),
    active TINYINT NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sub_category_id) REFERENCES sub_categories(id)
);

-- books a customer has added but not ordered yet (one row per book)
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    UNIQUE (customer_id, book_id),
    FOREIGN KEY (customer_id) REFERENCES customers(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);

-- one row per order. status: Pending, Packed, Shipped, Delivered or Cancelled
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    address TEXT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    paid TINYINT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id)
);

-- the books inside each order, with the price paid at that time
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);

-- ---------------- sample data ----------------
-- admin login: admin / admin123
INSERT INTO admins (id, username, password, name) VALUES
(1, 'admin', '$2y$10$q2VyJyB88aZE1ReNOGzBQek99rsKA4e4thdZsttajt2gHUl78en9y', 'Shop Admin');

-- customer login: rahul@example.com / rahul123
INSERT INTO customers (id, name, email, password, phone, address, created_at) VALUES
(1, 'Rahul Sharma', 'rahul@example.com', '$2y$10$xDjZj3vWYoGVPFwFtpkTcuq92EVqq22X8.oG9n.P9Ol.NpA0MfQtq', '9876543210', '12, MG Road, Bengaluru 560001', '2026-10-01 10:00:00');

INSERT INTO categories (id, name, description) VALUES
(1, 'Educational', 'Books that teach a skill: programming, data and the English language.'),
(2, 'Fiction', 'Classic and modern stories by writers from India and around the world.'),
(3, 'Novels', 'Fantasy, mystery and adventure novels you will not want to put down.'),
(4, 'Non-Fiction', 'True life stories and books about habits, money and a happier life.');

INSERT INTO sub_categories (id, category_id, name) VALUES
(1, 1, 'Programming'),
(2, 1, 'Grammar'),
(3, 2, 'Literary'),
(4, 2, 'Historical'),
(5, 3, 'Fantasy'),
(6, 3, 'Action and Adventure'),
(7, 4, 'Self Help'),
(8, 1, 'Data Science'),
(9, 4, 'Biography');

INSERT INTO books (id, sub_category_id, title, author, description, price, stock, cover, created_at) VALUES
(1, 1, 'The Joy of PHP', 'Alan Forbes', 'A beginner''s guide to PHP. It explains variables, loops, forms and MySQL step by step while you build a small database-driven website.', 499, 40, '1.jpg', '2026-09-02 10:00:00'),
(2, 1, 'Modern PHP', 'Josh Lockhart', 'Covers newer PHP features such as namespaces, traits and closures, plus good habits for testing, security and deployment.', 899, 25, '2.jpg', '2026-09-05 10:00:00'),
(3, 1, 'Python Crash Course', 'Eric Matthes', 'A hands-on introduction to Python. The first half teaches the basics; the second half builds three projects: a game, data charts and a web app.', 1299, 27, '3.jpg', '2026-12-20 10:00:00'),
(4, 1, 'Clean Code', 'Robert C. Martin', 'Shows how to write code that is easy to read and change, with many before-and-after examples of naming, functions and tests.', 799, 19, '4.jpg', '2026-10-11 10:00:00'),
(5, 1, 'Head First Java', 'Kathy Sierra, Bert Bates', 'Teaches Java and object-oriented programming with pictures, puzzles and a relaxed, friendly style.', 950, 18, '5.jpg', '2026-09-14 10:00:00'),
(6, 8, 'Python for Data Analysis', 'Wes McKinney', 'Written by the creator of pandas. A practical guide to loading, cleaning, reshaping and analysing data in Python.', 1150, 20, '6.jpg', '2026-12-18 10:00:00'),
(7, 8, 'Storytelling with Data', 'Cole Nussbaumer Knaflic', 'Explains how to choose the right chart, remove clutter and use charts to tell a clear story to your audience.', 699, 4, '7.jpg', '2026-12-12 10:00:00'),
(8, 8, 'Learning SQL', 'Alan Beaulieu', 'A clear introduction to SQL: queries, joins, grouping and subqueries, with exercises at the end of each chapter.', 850, 24, '8.jpg', '2026-12-15 10:00:00'),
(9, 2, 'English Grammar in Use', 'Raymond Murphy', 'A self-study grammar book for intermediate learners. Each unit has one page of explanation and one page of exercises.', 550, 34, '9.jpg', '2026-09-20 10:00:00'),
(10, 2, 'Word Power Made Easy', 'Norman Lewis', 'Builds your English vocabulary through word roots, short exercises and regular reviews.', 199, 59, '10.jpg', '2026-10-02 10:00:00'),
(11, 2, 'English Grammar for Dummies', 'Geraldine Woods', 'Explains everyday grammar rules in simple language, with quizzes to check your progress.', 650, 12, '11.jpg', '2026-09-25 10:00:00'),
(12, 3, 'Pride and Prejudice', 'Jane Austen', 'Elizabeth Bennet and Mr Darcy misjudge each other in this witty classic about love, family and first impressions.', 250, 29, '12.jpg', '2026-10-05 10:00:00'),
(13, 3, 'To Kill a Mockingbird', 'Harper Lee', 'Through the eyes of young Scout Finch, the novel follows her father as he defends a Black man wrongly accused in a small American town.', 399, 3, '13.jpg', '2026-10-08 10:00:00'),
(14, 3, 'The God of Small Things', 'Arundhati Roy', 'Twins Estha and Rahel grow up in Kerala in a family shaped by caste, love and loss. Winner of the 1997 Booker Prize.', 450, 17, '14.jpg', '2026-11-03 10:00:00'),
(15, 3, 'Malgudi Days', 'R. K. Narayan', 'Short stories about the everyday people of Malgudi, a small town in South India, told with gentle humour.', 299, 39, '15.jpg', '2026-11-06 10:00:00'),
(16, 3, 'Swami and Friends', 'R. K. Narayan', 'The adventures of ten-year-old Swaminathan and his school friends in the town of Malgudi.', 250, 25, '16.jpg', '2026-11-07 10:00:00'),
(17, 4, 'The Book Thief', 'Markus Zusak', 'In Nazi Germany, a young girl finds comfort in stealing books and sharing them, while her foster family hides a Jewish man.', 499, 15, '17.jpg', '2026-11-12 10:00:00'),
(18, 4, 'A Tale of Two Cities', 'Charles Dickens', 'A story of love and sacrifice set in London and Paris during the French Revolution.', 225, 29, '18.jpg', '2026-10-15 10:00:00'),
(19, 3, 'Great Expectations', 'Charles Dickens', 'The orphan Pip suddenly comes into money and slowly learns what really matters in life.', 250, 21, '19.jpg', '2026-10-16 10:00:00'),
(20, 4, 'Train to Pakistan', 'Khushwant Singh', 'Set in a peaceful village on the India-Pakistan border during the Partition of 1947.', 299, 20, '20.jpg', '2026-11-15 10:00:00'),
(21, 5, 'The Hobbit', 'J. R. R. Tolkien', 'Bilbo Baggins leaves his quiet home to help a group of dwarves win back their treasure from the dragon Smaug.', 450, 27, '21.jpg', '2026-12-08 10:00:00'),
(22, 5, 'The Alchemist', 'Paulo Coelho', 'A shepherd boy named Santiago travels from Spain to Egypt in search of treasure and learns to follow his dreams.', 350, 42, '22.jpg', '2026-12-22 10:00:00'),
(23, 5, 'The Immortals of Meluha', 'Amish Tripathi', 'The first book of the Shiva Trilogy, a fantasy story in which a Tibetan tribal leader is believed to be a long-awaited saviour.', 399, 23, '23.jpg', '2026-12-10 10:00:00'),
(24, 6, 'Treasure Island', 'Robert Louis Stevenson', 'Young Jim Hawkins sails in search of buried treasure and meets the cunning pirate Long John Silver.', 199, 2, '24.jpg', '2026-10-20 10:00:00'),
(25, 6, 'Around the World in Eighty Days', 'Jules Verne', 'Phileas Fogg bets that he can travel around the world in eighty days, and sets off with his servant Passepartout.', 199, 25, '25.jpg', '2026-10-22 10:00:00'),
(26, 6, 'The Da Vinci Code', 'Dan Brown', 'A symbologist and a cryptologist follow a trail of hidden codes across Paris and London after a murder at the Louvre.', 499, 19, '26.jpg', '2026-12-05 10:00:00'),
(27, 7, 'Atomic Habits', 'James Clear', 'Explains how small daily changes add up, with simple rules for building good habits and breaking bad ones.', 499, 47, '27.jpg', '2026-12-24 10:00:00'),
(28, 7, 'Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'Compares the money lessons of two father figures and explains assets, liabilities and financial literacy.', 399, 34, '28.jpg', '2026-11-20 10:00:00'),
(29, 7, 'Ikigai', 'Hector Garcia, Francesc Miralles', 'Looks at the Japanese idea of ikigai, a reason for living, and the habits of long-living people in Okinawa.', 399, 29, '29.jpg', '2026-11-25 10:00:00'),
(30, 9, 'Wings of Fire', 'A. P. J. Abdul Kalam, Arun Tiwari', 'The autobiography of Dr A. P. J. Abdul Kalam, from his childhood in Rameswaram to leading India''s missile programme.', 350, 38, '30.jpg', '2026-11-28 10:00:00'),
(31, 9, 'Ignited Minds', 'A. P. J. Abdul Kalam', 'Dr Kalam''s message to young Indians about dreaming big and using their talent to build the nation.', 299, 24, '31.jpg', '2026-11-29 10:00:00');

INSERT INTO orders (id, customer_id, address, total, status, paid, created_at) VALUES
(1, 1, '12, MG Road, Bengaluru 560001', 3299, 'Delivered', 1, '2026-11-02 10:15:00'),
(2, 1, '12, MG Road, Bengaluru 560001', 1849, 'Delivered', 1, '2026-11-05 18:40:00'),
(3, 1, '12, MG Road, Bengaluru 560001', 2098, 'Delivered', 1, '2026-11-09 12:05:00'),
(4, 1, '12, MG Road, Bengaluru 560001', 898, 'Delivered', 1, '2026-11-12 20:10:00'),
(5, 1, '12, MG Road, Bengaluru 560001', 898, 'Delivered', 1, '2026-11-15 09:30:00'),
(6, 1, '12, MG Road, Bengaluru 560001', 649, 'Delivered', 1, '2026-11-18 16:20:00'),
(7, 1, '12, MG Road, Bengaluru 560001', 725, 'Delivered', 1, '2026-11-21 11:45:00'),
(8, 1, '12, MG Road, Bengaluru 560001', 800, 'Delivered', 1, '2026-11-24 19:05:00'),
(9, 1, '12, MG Road, Bengaluru 560001', 1199, 'Delivered', 1, '2026-11-28 13:30:00'),
(10, 1, '12, MG Road, Bengaluru 560001', 749, 'Delivered', 1, '2026-12-01 17:15:00'),
(11, 1, '12, MG Road, Bengaluru 560001', 749, 'Delivered', 1, '2026-12-04 10:50:00'),
(12, 1, '12, MG Road, Bengaluru 560001', 749, 'Delivered', 1, '2026-12-08 15:25:00'),
(13, 1, '12, MG Road, Bengaluru 560001', 398, 'Shipped', 0, '2026-12-11 12:40:00'),
(14, 1, '12, MG Road, Bengaluru 560001', 998, 'Pending', 0, '2026-12-15 18:55:00'),
(15, 1, '12, MG Road, Bengaluru 560001', 2149, 'Pending', 0, '2026-12-19 11:10:00');

INSERT INTO order_items (id, order_id, book_id, quantity, price) VALUES
(1, 1, 3, 1, 1299),
(2, 1, 6, 1, 1150),
(3, 1, 8, 1, 850),
(4, 2, 6, 1, 1150),
(5, 2, 7, 1, 699),
(6, 3, 3, 1, 1299),
(7, 3, 4, 1, 799),
(8, 4, 27, 1, 499),
(9, 4, 29, 1, 399),
(10, 5, 27, 1, 499),
(11, 5, 28, 1, 399),
(12, 6, 30, 1, 350),
(13, 6, 31, 1, 299),
(14, 7, 12, 1, 250),
(15, 7, 18, 1, 225),
(16, 7, 19, 1, 250),
(17, 8, 21, 1, 450),
(18, 8, 22, 1, 350),
(19, 9, 22, 2, 350),
(20, 9, 27, 1, 499),
(21, 10, 14, 1, 450),
(22, 10, 15, 1, 299),
(23, 11, 23, 1, 399),
(24, 11, 30, 1, 350),
(25, 12, 9, 1, 550),
(26, 12, 10, 1, 199),
(27, 13, 24, 1, 199),
(28, 13, 25, 1, 199),
(29, 14, 26, 1, 499),
(30, 14, 17, 1, 499),
(31, 15, 3, 1, 1299),
(32, 15, 8, 1, 850);
