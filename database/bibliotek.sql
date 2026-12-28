-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 16, 2021 at 08:54 AM
-- Server version: 10.4.19-MariaDB
-- PHP Version: 8.0.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `book_shop_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(30) NOT NULL,
  `client_id` int(30) NOT NULL,
  `inventory_id` int(30) NOT NULL,
  `price` double NOT NULL,
  `quantity` int(30) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cart`
--


-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(30) NOT NULL,
  `category` varchar(250) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category`, `description`, `status`, `date_created`) VALUES
(1, 'Educational', '&lt;p&gt;Books that teach a skill: programming, data and the English language.&lt;/p&gt;', 1, '2026-09-01 09:00:00'),
(2, 'Fiction', '&lt;p&gt;Classic and modern stories by writers from India and around the world.&lt;/p&gt;', 1, '2026-09-01 09:00:00'),
(3, 'Novels', '&lt;p&gt;Fantasy, mystery and adventure novels you will not want to put down.&lt;/p&gt;', 1, '2026-09-01 09:00:00'),
(4, 'Non-Fiction', '&lt;p&gt;True life stories and books about habits, money and a happier life.&lt;/p&gt;', 1, '2026-09-01 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(30) NOT NULL,
  `firstname` varchar(250) NOT NULL,
  `lastname` varchar(250) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `email` varchar(250) NOT NULL,
  `password` text NOT NULL,
  `default_delivery_address` text NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `firstname`, `lastname`, `gender`, `contact`, `email`, `password`, `default_delivery_address`, `date_created`) VALUES
(1, 'John', 'Smith', 'Male', '091023456789', 'jsmith@sample.com', '1254737c076cf867dc53d60a0364f38e', 'MG Road, Bengaluru', '2021-07-16 10:34:48');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(30) NOT NULL,
  `product_id` int(30) NOT NULL,
  `quantity` double NOT NULL,
  `price` float NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `product_id`, `quantity`, `price`, `date_created`, `date_updated`) VALUES
(1, 1, 40, 499, '2026-09-02 10:05:00', NULL),
(2, 2, 25, 899, '2026-09-05 10:05:00', NULL),
(3, 3, 30, 1299, '2026-12-20 10:05:00', NULL),
(4, 4, 20, 799, '2026-10-11 10:05:00', NULL),
(5, 5, 18, 950, '2026-09-14 10:05:00', NULL),
(6, 6, 22, 1150, '2026-12-18 10:05:00', NULL),
(7, 7, 15, 699, '2026-12-12 10:05:00', NULL),
(8, 8, 26, 850, '2026-12-15 10:05:00', NULL),
(9, 9, 35, 550, '2026-09-20 10:05:00', NULL),
(10, 10, 60, 199, '2026-10-02 10:05:00', NULL),
(11, 11, 12, 650, '2026-09-25 10:05:00', NULL),
(12, 12, 30, 250, '2026-10-05 10:05:00', NULL),
(13, 13, 20, 399, '2026-10-08 10:05:00', NULL),
(14, 14, 18, 450, '2026-11-03 10:05:00', NULL),
(15, 15, 40, 299, '2026-11-06 10:05:00', NULL),
(16, 16, 25, 250, '2026-11-07 10:05:00', NULL),
(17, 17, 16, 499, '2026-11-12 10:05:00', NULL),
(18, 18, 30, 225, '2026-10-15 10:05:00', NULL),
(19, 19, 22, 250, '2026-10-16 10:05:00', NULL),
(20, 20, 20, 299, '2026-11-15 10:05:00', NULL),
(21, 21, 28, 450, '2026-12-08 10:05:00', NULL),
(22, 22, 45, 350, '2026-12-22 10:05:00', NULL),
(23, 23, 24, 399, '2026-12-10 10:05:00', NULL),
(24, 24, 30, 199, '2026-10-20 10:05:00', NULL),
(25, 25, 26, 199, '2026-10-22 10:05:00', NULL),
(26, 26, 20, 499, '2026-12-05 10:05:00', NULL),
(27, 27, 50, 499, '2026-12-24 10:05:00', NULL),
(28, 28, 35, 399, '2026-11-20 10:05:00', NULL),
(29, 29, 30, 399, '2026-11-25 10:05:00', NULL),
(30, 30, 40, 350, '2026-11-28 10:05:00', NULL),
(31, 31, 25, 299, '2026-11-29 10:05:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(30) NOT NULL,
  `client_id` int(30) NOT NULL,
  `delivery_address` text NOT NULL,
  `payment_method` varchar(100) NOT NULL,
  `order_type` tinyint(1) NOT NULL COMMENT '1= pickup,2= deliver',
  `amount` double NOT NULL,
  `status` tinyint(2) NOT NULL DEFAULT 0,
  `paid` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `client_id`, `delivery_address`, `payment_method`, `order_type`, `amount`, `status`, `paid`, `date_created`, `date_updated`) VALUES
(1, 1, 'MG Road, Bengaluru', 'cod', 2, 3299, 3, 1, '2026-11-02 10:15:00', '2026-11-02 10:15:00'),
(2, 1, 'MG Road, Bengaluru', 'cod', 2, 1849, 3, 1, '2026-11-05 18:40:00', '2026-11-05 18:40:00'),
(3, 1, 'MG Road, Bengaluru', 'cod', 2, 2098, 3, 1, '2026-11-09 12:05:00', '2026-11-09 12:05:00'),
(4, 1, 'MG Road, Bengaluru', 'cod', 2, 898, 3, 1, '2026-11-12 20:10:00', '2026-11-12 20:10:00'),
(5, 1, 'MG Road, Bengaluru', 'cod', 2, 898, 3, 1, '2026-11-15 09:30:00', '2026-11-15 09:30:00'),
(6, 1, 'MG Road, Bengaluru', 'cod', 2, 649, 3, 1, '2026-11-18 16:20:00', '2026-11-18 16:20:00'),
(7, 1, 'MG Road, Bengaluru', 'cod', 2, 725, 3, 1, '2026-11-21 11:45:00', '2026-11-21 11:45:00'),
(8, 1, 'MG Road, Bengaluru', 'cod', 2, 800, 3, 1, '2026-11-24 19:05:00', '2026-11-24 19:05:00'),
(9, 1, 'MG Road, Bengaluru', 'cod', 2, 1199, 3, 1, '2026-11-28 13:30:00', '2026-11-28 13:30:00'),
(10, 1, 'MG Road, Bengaluru', 'cod', 2, 749, 3, 1, '2026-12-01 17:15:00', '2026-12-01 17:15:00'),
(11, 1, 'MG Road, Bengaluru', 'cod', 2, 749, 3, 1, '2026-12-04 10:50:00', '2026-12-04 10:50:00'),
(12, 1, 'MG Road, Bengaluru', 'cod', 2, 749, 3, 1, '2026-12-08 15:25:00', '2026-12-08 15:25:00'),
(13, 1, 'MG Road, Bengaluru', 'cod', 2, 398, 3, 1, '2026-12-11 12:40:00', '2026-12-11 12:40:00'),
(14, 1, 'MG Road, Bengaluru', 'cod', 2, 998, 3, 1, '2026-12-15 18:55:00', '2026-12-15 18:55:00'),
(15, 1, 'MG Road, Bengaluru', 'cod', 2, 2149, 3, 1, '2026-12-19 11:10:00', '2026-12-19 11:10:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_list`
--

CREATE TABLE `order_list` (
  `id` int(30) NOT NULL,
  `order_id` int(30) NOT NULL,
  `product_id` int(30) NOT NULL,
  `quantity` int(30) NOT NULL,
  `price` double NOT NULL,
  `total` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_list`
--

INSERT INTO `order_list` (`id`, `order_id`, `product_id`, `quantity`, `price`, `total`) VALUES
(1, 1, 3, 1, 1299, 1299),
(2, 1, 6, 1, 1150, 1150),
(3, 1, 8, 1, 850, 850),
(4, 2, 6, 1, 1150, 1150),
(5, 2, 7, 1, 699, 699),
(6, 3, 3, 1, 1299, 1299),
(7, 3, 4, 1, 799, 799),
(8, 4, 27, 1, 499, 499),
(9, 4, 29, 1, 399, 399),
(10, 5, 27, 1, 499, 499),
(11, 5, 28, 1, 399, 399),
(12, 6, 30, 1, 350, 350),
(13, 6, 31, 1, 299, 299),
(14, 7, 12, 1, 250, 250),
(15, 7, 18, 1, 225, 225),
(16, 7, 19, 1, 250, 250),
(17, 8, 21, 1, 450, 450),
(18, 8, 22, 1, 350, 350),
(19, 9, 22, 2, 350, 700),
(20, 9, 27, 1, 499, 499),
(21, 10, 14, 1, 450, 450),
(22, 10, 15, 1, 299, 299),
(23, 11, 23, 1, 399, 399),
(24, 11, 30, 1, 350, 350),
(25, 12, 9, 1, 550, 550),
(26, 12, 10, 1, 199, 199),
(27, 13, 24, 1, 199, 199),
(28, 13, 25, 1, 199, 199),
(29, 14, 26, 1, 499, 499),
(30, 14, 17, 1, 499, 499),
(31, 15, 3, 1, 1299, 1299),
(32, 15, 8, 1, 850, 850);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(30) NOT NULL,
  `category_id` int(30) NOT NULL,
  `sub_category_id` int(30) NOT NULL,
  `title` varchar(250) NOT NULL,
  `author` text NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `title`, `author`, `description`, `status`, `date_created`) VALUES
(1, 1, 1, 'The Joy of PHP', 'Alan Forbes', '&lt;p&gt;A beginner\'s guide to PHP. It explains variables, loops, forms and MySQL step by step while you build a small database-driven website.&lt;/p&gt;', 1, '2026-09-02 10:00:00'),
(2, 1, 1, 'Modern PHP', 'Josh Lockhart', '&lt;p&gt;Covers newer PHP features such as namespaces, traits and closures, plus good habits for testing, security and deployment.&lt;/p&gt;', 1, '2026-09-05 10:00:00'),
(3, 1, 1, 'Python Crash Course', 'Eric Matthes', '&lt;p&gt;A hands-on introduction to Python. The first half teaches the basics; the second half builds three projects: a game, data charts and a web app.&lt;/p&gt;', 1, '2026-12-20 10:00:00'),
(4, 1, 1, 'Clean Code', 'Robert C. Martin', '&lt;p&gt;Shows how to write code that is easy to read and change, with many before-and-after examples of naming, functions and tests.&lt;/p&gt;', 1, '2026-10-11 10:00:00'),
(5, 1, 1, 'Head First Java', 'Kathy Sierra, Bert Bates', '&lt;p&gt;Teaches Java and object-oriented programming with pictures, puzzles and a relaxed, friendly style.&lt;/p&gt;', 1, '2026-09-14 10:00:00'),
(6, 1, 8, 'Python for Data Analysis', 'Wes McKinney', '&lt;p&gt;Written by the creator of pandas. A practical guide to loading, cleaning, reshaping and analysing data in Python.&lt;/p&gt;', 1, '2026-12-18 10:00:00'),
(7, 1, 8, 'Storytelling with Data', 'Cole Nussbaumer Knaflic', '&lt;p&gt;Explains how to choose the right chart, remove clutter and use charts to tell a clear story to your audience.&lt;/p&gt;', 1, '2026-12-12 10:00:00'),
(8, 1, 8, 'Learning SQL', 'Alan Beaulieu', '&lt;p&gt;A clear introduction to SQL: queries, joins, grouping and subqueries, with exercises at the end of each chapter.&lt;/p&gt;', 1, '2026-12-15 10:00:00'),
(9, 1, 2, 'English Grammar in Use', 'Raymond Murphy', '&lt;p&gt;A self-study grammar book for intermediate learners. Each unit has one page of explanation and one page of exercises.&lt;/p&gt;', 1, '2026-09-20 10:00:00'),
(10, 1, 2, 'Word Power Made Easy', 'Norman Lewis', '&lt;p&gt;Builds your English vocabulary through word roots, short exercises and regular reviews.&lt;/p&gt;', 1, '2026-10-02 10:00:00'),
(11, 1, 2, 'English Grammar for Dummies', 'Geraldine Woods', '&lt;p&gt;Explains everyday grammar rules in simple language, with quizzes to check your progress.&lt;/p&gt;', 1, '2026-09-25 10:00:00'),
(12, 2, 3, 'Pride and Prejudice', 'Jane Austen', '&lt;p&gt;Elizabeth Bennet and Mr Darcy misjudge each other in this witty classic about love, family and first impressions.&lt;/p&gt;', 1, '2026-10-05 10:00:00'),
(13, 2, 3, 'To Kill a Mockingbird', 'Harper Lee', '&lt;p&gt;Through the eyes of young Scout Finch, the novel follows her father as he defends a Black man wrongly accused in a small American town.&lt;/p&gt;', 1, '2026-10-08 10:00:00'),
(14, 2, 3, 'The God of Small Things', 'Arundhati Roy', '&lt;p&gt;Twins Estha and Rahel grow up in Kerala in a family shaped by caste, love and loss. Winner of the 1997 Booker Prize.&lt;/p&gt;', 1, '2026-11-03 10:00:00'),
(15, 2, 3, 'Malgudi Days', 'R. K. Narayan', '&lt;p&gt;Short stories about the everyday people of Malgudi, a small town in South India, told with gentle humour.&lt;/p&gt;', 1, '2026-11-06 10:00:00'),
(16, 2, 3, 'Swami and Friends', 'R. K. Narayan', '&lt;p&gt;The adventures of ten-year-old Swaminathan and his school friends in the town of Malgudi.&lt;/p&gt;', 1, '2026-11-07 10:00:00'),
(17, 2, 4, 'The Book Thief', 'Markus Zusak', '&lt;p&gt;In Nazi Germany, a young girl finds comfort in stealing books and sharing them, while her foster family hides a Jewish man.&lt;/p&gt;', 1, '2026-11-12 10:00:00'),
(18, 2, 4, 'A Tale of Two Cities', 'Charles Dickens', '&lt;p&gt;A story of love and sacrifice set in London and Paris during the French Revolution.&lt;/p&gt;', 1, '2026-10-15 10:00:00'),
(19, 2, 3, 'Great Expectations', 'Charles Dickens', '&lt;p&gt;The orphan Pip suddenly comes into money and slowly learns what really matters in life.&lt;/p&gt;', 1, '2026-10-16 10:00:00'),
(20, 2, 4, 'Train to Pakistan', 'Khushwant Singh', '&lt;p&gt;Set in a peaceful village on the India-Pakistan border during the Partition of 1947.&lt;/p&gt;', 1, '2026-11-15 10:00:00'),
(21, 3, 5, 'The Hobbit', 'J. R. R. Tolkien', '&lt;p&gt;Bilbo Baggins leaves his quiet home to help a group of dwarves win back their treasure from the dragon Smaug.&lt;/p&gt;', 1, '2026-12-08 10:00:00'),
(22, 3, 5, 'The Alchemist', 'Paulo Coelho', '&lt;p&gt;A shepherd boy named Santiago travels from Spain to Egypt in search of treasure and learns to follow his dreams.&lt;/p&gt;', 1, '2026-12-22 10:00:00'),
(23, 3, 5, 'The Immortals of Meluha', 'Amish Tripathi', '&lt;p&gt;The first book of the Shiva Trilogy, a fantasy story in which a Tibetan tribal leader is believed to be a long-awaited saviour.&lt;/p&gt;', 1, '2026-12-10 10:00:00'),
(24, 3, 6, 'Treasure Island', 'Robert Louis Stevenson', '&lt;p&gt;Young Jim Hawkins sails in search of buried treasure and meets the cunning pirate Long John Silver.&lt;/p&gt;', 1, '2026-10-20 10:00:00'),
(25, 3, 6, 'Around the World in Eighty Days', 'Jules Verne', '&lt;p&gt;Phileas Fogg bets that he can travel around the world in eighty days, and sets off with his servant Passepartout.&lt;/p&gt;', 1, '2026-10-22 10:00:00'),
(26, 3, 6, 'The Da Vinci Code', 'Dan Brown', '&lt;p&gt;A symbologist and a cryptologist follow a trail of hidden codes across Paris and London after a murder at the Louvre.&lt;/p&gt;', 1, '2026-12-05 10:00:00'),
(27, 4, 7, 'Atomic Habits', 'James Clear', '&lt;p&gt;Explains how small daily changes add up, with simple rules for building good habits and breaking bad ones.&lt;/p&gt;', 1, '2026-12-24 10:00:00'),
(28, 4, 7, 'Rich Dad Poor Dad', 'Robert T. Kiyosaki', '&lt;p&gt;Compares the money lessons of two father figures and explains assets, liabilities and financial literacy.&lt;/p&gt;', 1, '2026-11-20 10:00:00'),
(29, 4, 7, 'Ikigai', 'Hector Garcia, Francesc Miralles', '&lt;p&gt;Looks at the Japanese idea of ikigai, a reason for living, and the habits of long-living people in Okinawa.&lt;/p&gt;', 1, '2026-11-25 10:00:00'),
(30, 4, 9, 'Wings of Fire', 'A. P. J. Abdul Kalam, Arun Tiwari', '&lt;p&gt;The autobiography of Dr A. P. J. Abdul Kalam, from his childhood in Rameswaram to leading India\'s missile programme.&lt;/p&gt;', 1, '2026-11-28 10:00:00'),
(31, 4, 9, 'Ignited Minds', 'A. P. J. Abdul Kalam', '&lt;p&gt;Dr Kalam\'s message to young Indians about dreaming big and using their talent to build the nation.&lt;/p&gt;', 1, '2026-11-29 10:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(30) NOT NULL,
  `order_id` int(30) NOT NULL,
  `total_amount` double NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `order_id`, `total_amount`, `date_created`) VALUES
(1, 1, 3299, '2026-11-02 10:15:00'),
(2, 2, 1849, '2026-11-05 18:40:00'),
(3, 3, 2098, '2026-11-09 12:05:00'),
(4, 4, 898, '2026-11-12 20:10:00'),
(5, 5, 898, '2026-11-15 09:30:00'),
(6, 6, 649, '2026-11-18 16:20:00'),
(7, 7, 725, '2026-11-21 11:45:00'),
(8, 8, 800, '2026-11-24 19:05:00'),
(9, 9, 1199, '2026-11-28 13:30:00'),
(10, 10, 749, '2026-12-01 17:15:00'),
(11, 11, 749, '2026-12-04 10:50:00'),
(12, 12, 749, '2026-12-08 15:25:00'),
(13, 13, 398, '2026-12-11 12:40:00'),
(14, 14, 998, '2026-12-15 18:55:00'),
(15, 15, 2149, '2026-12-19 11:10:00');

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` int(30) NOT NULL,
  `parent_id` int(30) NOT NULL,
  `sub_category` varchar(250) NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `parent_id`, `sub_category`, `description`, `status`, `date_created`) VALUES
(1, 1, 'Programming', '&lt;p&gt;Learn to write code in PHP, Python and Java.&lt;/p&gt;', 1, '2026-09-01 09:30:00'),
(2, 1, 'Grammar', '&lt;p&gt;Improve your English grammar and vocabulary.&lt;/p&gt;', 1, '2026-09-01 09:30:00'),
(3, 2, 'Literary', '&lt;p&gt;Classic and modern literary fiction.&lt;/p&gt;', 1, '2026-09-01 09:30:00'),
(4, 2, 'Historical', '&lt;p&gt;Stories set in important moments of history.&lt;/p&gt;', 1, '2026-09-01 09:30:00'),
(5, 3, 'Fantasy', '&lt;p&gt;Magic, myths and other worlds.&lt;/p&gt;', 1, '2026-09-01 09:30:00'),
(6, 3, 'Action and Adventure', '&lt;p&gt;Journeys, treasure hunts and thrillers.&lt;/p&gt;', 1, '2026-09-01 09:30:00'),
(7, 4, 'Self Help', '&lt;p&gt;Books about habits, money and a happy life.&lt;/p&gt;', 1, '2026-09-01 09:30:00'),
(8, 1, 'Data Science', '&lt;p&gt;Work with data using Python, SQL and charts.&lt;/p&gt;', 1, '2026-09-01 09:30:00'),
(9, 4, 'Biography', '&lt;p&gt;True life stories of inspiring people.&lt;/p&gt;', 1, '2026-09-01 09:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `system_info`
--

CREATE TABLE `system_info` (
  `id` int(30) NOT NULL,
  `meta_field` text NOT NULL,
  `meta_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `system_info`
--

INSERT INTO `system_info` (`id`, `meta_field`, `meta_value`) VALUES
(1, 'name', 'Bibliotek - Intelligent Bookshop'),
(6, 'short_name', 'Bibliotek'),
(11, 'logo', 'uploads/1626397500_book_logo.jpg'),
(13, 'user_avatar', 'uploads/user_avatar.jpg'),
(14, 'cover', 'uploads/1626397620_books.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(50) NOT NULL,
  `firstname` varchar(250) NOT NULL,
  `lastname` varchar(250) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `avatar` text DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `type` tinyint(1) NOT NULL DEFAULT 0,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `username`, `password`, `avatar`, `last_login`, `type`, `date_added`, `date_updated`) VALUES
(1, 'Adminstrator', 'Admin', 'admin', '0192023a7bbd73250516f069df18b500', 'uploads/1624240500_avatar.png', NULL, 1, '2021-01-20 14:02:37', '2021-06-21 09:55:07'),
(4, 'John', 'Smith', 'jsmith', '1254737c076cf867dc53d60a0364f38e', NULL, NULL, 0, '2021-06-19 08:36:09', '2021-06-19 10:53:12'),
(5, 'Claire', 'Blake', 'cblake', '4744ddea876b11dcb1d169fadf494418', NULL, NULL, 0, '2021-06-19 10:01:51', '2021-06-19 12:03:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_list`
--
ALTER TABLE `order_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_info`
--
ALTER TABLE `system_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `order_list`
--
ALTER TABLE `order_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `system_info`
--
ALTER TABLE `system_info`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
