-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 29, 2025 at 07:31 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `registration`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `last_login`) VALUES
(1, 'admin', '$2b$10$wH8KXxkQkZ9y1bq5kYwY7eZzY3F6k9JH0Q2nZ6FvYzQJ7pX8k3R5G', '2025-03-29 03:19:56'),
(2, 'admin', '$2b$10$8rJr1Y5Yy3WZp6kCq0f8QeXl9h2uKjVw7bNqTzF4aM6sR2dL9cG1O', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`) VALUES
(2, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `CartID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `RoomID` int(11) DEFAULT NULL,
  `Quantity` int(11) DEFAULT 1,
  `AddedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`CartID`, `UserID`, `RoomID`, `Quantity`, `AddedAt`) VALUES
(1, 1, 1, 1, '2025-03-13 22:33:10'),
(2, 1, 2, 2, '2025-03-13 22:33:10');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `comment` varchar(200) NOT NULL,
  `blogid` int(11) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `name`, `comment`, `blogid`, `date`) VALUES
(1, 'Jaden', 'Awesome post guys!!', 6, '2018-07-28 00:15:59'),
(6, 'Cliff', 'I really relate to this', 5, '2018-07-28 01:00:14');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `names` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `names`, `email`, `message`, `date`) VALUES
(1, 'Ethredah', 'ethredah@gmail.com', 'Hello there Ushauri team.', '2018-07-27 16:57:59'),
(2, 'Chao', 'chao@gmail.com', 'Hi there!!', '2018-07-27 16:57:59'),
(4, 'James Mlamba', 'jaymo@gmail.com', 'I am interested in a meeting.', '2018-07-28 01:38:22');

-- --------------------------------------------------------

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE `contact_submissions` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_submissions`
--

INSERT INTO `contact_submissions` (`id`, `username`, `email`, `message`, `created_at`) VALUES
(1, 'test', 'test@test.com', 'test message', '2025-03-29 08:29:36'),
(2, 'admin', 'nicholaskiprotich44@gmail.com', ',kuytrhfghj', '2025-03-29 08:31:05'),
(7, 'admin000', 'nicholaskiprotich44@gmail.com', 'huy', '2025-03-29 09:48:29'),
(8, 'admin100000', 'nicholaskiprotich44@gmail.com', 'weeeewwwwwww', '2025-03-29 09:53:35'),
(9, 'anyone', 'nicholaskiprotichyyy44@gmail.com', 'hello its me', '2025-03-29 10:03:47'),
(10, 'myname', 'myname@gmail.com', 'myname', '2025-03-29 10:06:46'),
(11, 'hey', 'nicholaskiprotich44@gmail.com', 'bravo', '2025-03-29 10:11:26'),
(12, '123', 'nicholaskiprotich44@gmail.com', 'ytyty', '2025-03-29 10:18:02'),
(13, '123', 'nicholaskiprotich44@gmail.com', 'hhcgxg', '2025-03-29 10:19:15'),
(14, 'nicholaskiprotich44@gmail.com', 'nicholaskiprotich44@gmail.com', 'hey', '2025-03-29 10:45:11'),
(15, 'nico', 'nicholaskiprotich44@gmail.com', 'ni mimi', '2025-03-29 10:45:35'),
(16, 'alann', 'alan@gmail.com', 'hello world', '2025-03-29 16:20:07');

-- --------------------------------------------------------

--
-- Table structure for table `gym_services`
--

CREATE TABLE `gym_services` (
  `ServiceID` int(11) NOT NULL,
  `ServiceName` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ImageURL` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gym_services`
--

INSERT INTO `gym_services` (`ServiceID`, `ServiceName`, `Description`, `Price`, `ImageURL`) VALUES
(1, 'Gym and Fitness', 'Our gym and fitness facility with various exercise equipments.', 500.00, './images/gym1.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `houses`
--

CREATE TABLE `houses` (
  `houseID` int(11) NOT NULL,
  `house_name` text NOT NULL,
  `number_of_rooms` int(10) NOT NULL DEFAULT 1,
  `rent_amount` double NOT NULL,
  `location` text NOT NULL,
  `num_of_bedrooms` int(10) NOT NULL,
  `house_status` varchar(50) NOT NULL DEFAULT 'Vacant'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `houses`
--

INSERT INTO `houses` (`houseID`, `house_name`, `number_of_rooms`, `rent_amount`, `location`, `num_of_bedrooms`, `house_status`) VALUES
(11, 'A Blue House', 2, 10000, 'Nairobi Cbd', 2, 'Vacant'),
(12, 'The Palatial House', 0, 70000, 'Nairobi Cbd', 5, 'Occupied'),
(13, 'Telposta House', 12, 3000, 'Mvita', 2, 'Vacant');

-- --------------------------------------------------------

--
-- Table structure for table `house_pics`
--

CREATE TABLE `house_pics` (
  `pic_id` int(11) NOT NULL,
  `pic_name` text NOT NULL,
  `house_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `invoiceNumber` varchar(50) NOT NULL,
  `tenantID` int(11) NOT NULL,
  `dateOfInvoice` text NOT NULL,
  `dateDue` text NOT NULL,
  `amountDue` int(11) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'unpaid',
  `comment` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`invoiceNumber`, `tenantID`, `dateOfInvoice`, `dateDue`, `amountDue`, `status`, `comment`) VALUES
('INV20231019132349', 18, '2023-10-19', '2023-10-26', -4500, 'paid', 'Please pay rent for this month'),
('INV20231019133401', 19, '2023-10-19', '2023-10-25', 7000, 'unpaid', 'This is the rent invoice for this month'),
('INV20231019134119', 20, '2023-10-19', '2023-10-31', 0, 'paid', 'This is the rent invoice for this month');

-- --------------------------------------------------------

--
-- Stand-in structure for view `invoicesview`
-- (See below for the actual view)
--
CREATE TABLE `invoicesview` (
`invoiceNumber` varchar(50)
,`tenant_name` text
,`tenantID` int(11)
,`phone_number` varchar(13)
,`amountDue` int(11)
,`dateOfInvoice` text
,`dateDue` text
,`status` varchar(50)
,`comment` text
);

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `location_name` text NOT NULL,
  `geo_id` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `location_name`, `geo_id`) VALUES
(1, 'Shika Adabu', ''),
(2, 'Mtongwe', ''),
(3, 'Mvita', ''),
(4, 'Nyali', ''),
(5, 'Nairobi Cbd', 'undefined'),
(6, 'Tanga', 'undefined');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `ItemID` int(11) NOT NULL,
  `ItemName` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ImageURL` varchar(255) DEFAULT NULL,
  `Category` enum('Food','Drink') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`ItemID`, `ItemName`, `Description`, `Price`, `ImageURL`, `Category`) VALUES
(1, 'Burger', 'Delicious beef burger with cheese and veggies.', 950.00, './images/Appetizing Double Burger Display.jpeg', 'Food'),
(2, 'Pizza', 'Classic pepperoni pizza with extra cheese.', 750.00, './images/Pepperoni Pizza Slice Close-Up.jpeg', 'Food'),
(3, 'Fried Chicken', 'Glazed Honey Soy Chicken Drumsticks with Sesame and Herbs.', 900.00, './images/Glazed Honey Soy Chicken Drumsticks with Sesame and Herbs.jpeg', 'Food'),
(4, 'Pork Ribs', 'Caramelized Braised Pork Belly with Garnishes.', 800.00, './images/Caramelized Braised Pork Belly with Garnishes.jpeg', 'Food'),
(5, 'Roast Beef', 'Herb-Garnished Mashed and Roasted Potatoes with Onion Gravy-Topped Medium Rare Beef Slice.', 550.00, './images/roast beef.jpeg', 'Food'),
(6, 'Hot Dogs', 'Delicious Gourmet Loaded Cheese Dog.', 400.00, './images/Gourmet Loaded Cheese Dog.jpeg', 'Food'),
(7, 'Soda', 'Refreshing soda in various flavors 500ml.', 100.00, './images/Refreshing Watermelon and Juice Display.jpeg', 'Drink'),
(8, 'Coffee', 'Hot or iced coffee, freshly brewed.', 60.00, './images/Outdoor Café Serenity.jpeg', 'Drink'),
(9, 'Wine', 'Elegant Tabletop Setting with Wine and Lemons.', 1750.00, './images/Elegant Tabletop Setting with Wine and Lemons.jpeg', 'Drink'),
(10, 'Beer', 'Floral Wine Bottle Composition.', 300.00, './images/beer1.jpg', 'Drink'),
(11, 'Spirits Alcohol', 'Refreshing with Variety of Alcoholic Drinks.', 1050.00, './images/Serene Still-Life Scene.jpeg', 'Drink'),
(12, 'Water', 'We offer clean water from anywhere within our hotel.', 100.00, './images/Aqua Essence High-Speed Splash Photography.jpeg', 'Drink'),
(13, 'Burger', 'Delicious beef burger with cheese and veggies.', 1000.00, './images/Appetizing Double Burger Display.jpeg', 'Food'),
(14, 'Pizza', 'Classic pepperoni pizza with extra cheese.', 750.00, './images/Pepperoni Pizza Slice Close-Up.jpeg', 'Food'),
(15, 'ugali', 'very good meal for Africans', 200.00, './images/gym1.jpeg', 'Food'),
(16, 'githeri', 'tamiooohvbksj', 23.00, './images/Serene Spa Room.jpeg', 'Food');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `MessageID` int(11) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Message` text NOT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `content` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`MessageID`, `Name`, `Email`, `Message`, `CreatedAt`, `content`, `created_at`) VALUES
(1, 'Nick Bravo', 'nickb@example.com', '', '2025-03-28 10:01:58', 'Hello! This is a test message for the system.', '2025-03-28 03:14:01');

-- --------------------------------------------------------

--
-- Table structure for table `orderitems`
--

CREATE TABLE `orderitems` (
  `OrderItemID` int(11) NOT NULL,
  `OrderID` int(11) DEFAULT NULL,
  `RoomID` int(11) DEFAULT NULL,
  `Quantity` int(11) DEFAULT NULL,
  `Price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderitems`
--

INSERT INTO `orderitems` (`OrderItemID`, `OrderID`, `RoomID`, `Quantity`, `Price`) VALUES
(1, 1, 1, 1, 2500.00),
(2, 1, 2, 2, 4500.00);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `OrderID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `TotalAmount` decimal(10,2) NOT NULL,
  `OrderDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `ServiceName` varchar(255) NOT NULL,
  `Quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`OrderID`, `UserID`, `TotalAmount`, `OrderDate`, `ServiceName`, `Quantity`) VALUES
(1, 1, 11500.00, '2025-03-13 22:33:10', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `paymentID` int(11) NOT NULL,
  `tenantID` int(11) NOT NULL,
  `invoiceNumber` varchar(50) NOT NULL,
  `expectedAmount` int(11) NOT NULL,
  `amountPaid` int(11) NOT NULL,
  `balance` int(11) NOT NULL,
  `mpesaCode` varchar(30) NOT NULL DEFAULT 'None',
  `dateofPayment` text NOT NULL,
  `comment` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`paymentID`, `tenantID`, `invoiceNumber`, `expectedAmount`, `amountPaid`, `balance`, `mpesaCode`, `dateofPayment`, `comment`) VALUES
(13, 18, 'INV20231019132349', 10000, 7000, 3000, 'gh3423h', '2023-10-19', 'partial payment for the invoice'),
(14, 18, 'INV20231019132349', 3000, 7500, -4500, 'ty28393io', '2023-10-19', 'another payment'),
(15, 19, 'INV20231019133401', 10000, 3000, 7000, 'sdsd434', '2023-10-19', 'partial payment'),
(16, 20, 'INV20231019134119', 70000, 70000, 0, 'er23456', '2023-10-19', 'rent settlement');

-- --------------------------------------------------------

--
-- Stand-in structure for view `paymentsview`
-- (See below for the actual view)
--
CREATE TABLE `paymentsview` (
`paymentID` int(11)
,`tenantID` int(11)
,`tenant_name` text
,`house_name` text
,`invoiceNumber` varchar(50)
,`expectedAmount` int(11)
,`amountPaid` int(11)
,`balance` int(11)
,`mpesaCode` varchar(30)
,`dateofPayment` text
,`comment` text
);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `author` varchar(200) NOT NULL,
  `title` varchar(400) NOT NULL,
  `content` text NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `author`, `title`, `content`, `date`) VALUES
(5, 'Ethredah', 'MENTAL HEALTH IS REAL', 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis,csem.Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu. In enim justo, rhoncus ut, imperdiet a, venenatis vitae, justo. Nullam dictum felis eu pede mollis pretium. Integer tincidunt. Cras dapibus. Vivamus elementum semper nisi. enean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Aliquam lorem ante, dapibus in, viverra quis, feugiat a, tellus. Phasellus viverra nulla ut metus varius laoreet. Quisque rutrum. Aenean imperdiet. Etiam ultricies nisi vel augue. Curabitur ullamcorper ultricies nisi. Nam eget dui. Etiam rhoncus. Maecenas tempus, tellus eget condimentum rhoncus, sem quam semper libero, sit amet adipiscing sem neque sed ipsum. Nam quam nunc, blandit vel, luctus pulvinar,\r\n\r\n', '2018-07-27 15:28:31'),
(6, 'Derick', 'Ushauri Lending a hand', 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem.Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu. In enim justo, rhoncus ut, imperdiet a, venenatis vitae, justo. Nullam dictum felis eu pede mollis pretium. Integer tincidunt. Cras dapibus. Vivamus elementum semper nisi. enean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim. Aliquam lorem ante, dapibus in, viverra quis, feugiat a, tellus. Phasellus viverra nulla ut metus varius laoreet. Quisque rutrum. Aenean imperdiet. Etiam ultricies nisi vel augue. Curabitur ullamcorper ultricies nisi. Nam eget dui. Etiam rhoncus. Maecenas tempus, tellus eget condimentum rhoncus, sem quam semper libero, sit amet adipiscing sem neque sed ipsum. Nam quam nunc, blandit vel, luctus pulvinar,\r\n\r\n', '2018-07-27 15:50:04');

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `RoomID` int(11) NOT NULL,
  `RoomName` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ImageURL` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`RoomID`, `RoomName`, `Description`, `Price`, `ImageURL`) VALUES
(1, 'Bedsitter Rooms', 'A spacious bedsitter room with a fancy bed and a balcony outside', 2500.00, './images/bedsitter.jpeg'),
(2, 'One Bedroom Rooms', 'Fantastic one Bedrooms with sofa seats, two beds and a kitchen', 4500.00, './images/onebedroom.jpeg'),
(3, 'Two Bedroom Rooms', 'A living room, kitchen and two bedrooms with one each.', 10000.00, './images/twobedroom.jpeg'),
(4, 'Three Bedroom Rooms', 'Contains three bedrooms, a kitchen, a living room and a balcony', 13000.00, './images/threebedroom.jpeg'),
(5, 'Conference Room', 'Our conference room contains ample space, projector, chairs and desks.', 15000.00, './images/conference.jpg'),
(6, 'Dining Hall Rooms', 'Our dining hall contains ample space, chairs, and tables.', 13000.00, './images/conference.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `ServiceID` int(11) NOT NULL,
  `ServiceName` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `spa_services`
--

CREATE TABLE `spa_services` (
  `ServiceID` int(11) NOT NULL,
  `ServiceName` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ImageURL` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `spa_services`
--

INSERT INTO `spa_services` (`ServiceID`, `ServiceName`, `Description`, `Price`, `ImageURL`) VALUES
(7, 'The Weekend Treat', 'Get your weekend spa services with your family and enjoy our fantastic deals over the weekend.', 7000.00, './images/Serene Spa Room.jpeg'),
(8, 'Supreme CEO', 'Book a session to get the CEO supreme package and get yourself awesome services.', 12000.00, './images/Contemplative Portrait.jpeg'),
(9, 'The Baby Spa', 'Bring your baby for the fantastic treatment. Our services provide love, gifts, and unforgettable getaways.', 3000.00, './images/Baby in Baseball Uniform.jpeg'),
(10, 'The Pregnant Treat', 'Allow us to protect your unborn by making sure you get the best services with good prices.', 10000.00, './images/Pregnant Woman Close-Up.jpeg'),
(11, 'My Queens Reset', 'Make yourself a queen after making a booking and visiting us for some services and get amazing offers.', 10000.00, './images/Serenity_in_Skincare.jpeg'),
(12, 'Gentleman Refresh', 'We provide spa refresh services for men with good offers and affordable pricing.', 5000.00, './images/Textured Serenity.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `date`) VALUES
(3, 'ethredah@gmail.com', '2018-07-27 18:21:30'),
(4, 'james@hack3.io', '2018-07-27 18:21:30'),
(6, 'admin@pikash.sales', '2018-07-28 01:49:21');

-- --------------------------------------------------------

--
-- Table structure for table `swimming_pools`
--

CREATE TABLE `swimming_pools` (
  `PoolID` int(11) NOT NULL,
  `PoolName` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ImageURL` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `swimming_pools`
--

INSERT INTO `swimming_pools` (`PoolID`, `PoolName`, `Description`, `Price`, `ImageURL`) VALUES
(1, 'Main Pool', 'A magnificent swimming pool with ample space for swimming and clear water', 500.00, './images/pool2.jpeg'),
(2, 'Baby Pool', 'A pool with shallow depths for the young ones', 300.00, './images/babypool1.jpeg'),
(3, 'Main Pool', 'A magnificent swimming pool with ample space for swimming and clear water', 500.00, './images/pool2.jpeg'),
(4, 'Baby Pool', 'A pool with shallow depths for the young ones', 250.00, './images/babypool1.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

CREATE TABLE `tenants` (
  `tenantID` int(11) NOT NULL,
  `houseNumber` int(10) NOT NULL,
  `tenant_name` text NOT NULL,
  `email` text NOT NULL,
  `ID_number` int(10) NOT NULL,
  `profession` text NOT NULL,
  `phone_number` varchar(13) NOT NULL,
  `agreement_file` text DEFAULT NULL,
  `dateAdmitted` text DEFAULT NULL,
  `account` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tenants`
--

INSERT INTO `tenants` (`tenantID`, `houseNumber`, `tenant_name`, `email`, `ID_number`, `profession`, `phone_number`, `agreement_file`, `dateAdmitted`, `account`) VALUES
(18, 11, 'Obed Paul', 'paulnyaxx@gmail.com', 32160902, 'Programmer', '+254706748162', NULL, '2023-10-19', 1500),
(19, 11, 'Ann Tenant', 'ann@localhost.com', 32160902, 'Teacher', '+254789489393', NULL, '2023-10-19', -7000),
(20, 12, 'Someone Watching', 'someone@localhost.com', 12345623, 'Being Rich.', '+25478934756', NULL, '2023-10-19', -70000);

-- --------------------------------------------------------

--
-- Stand-in structure for view `tenantsview`
-- (See below for the actual view)
--
CREATE TABLE `tenantsview` (
`tenantID` int(11)
,`houseNumber` int(10)
,`tenant_name` text
,`email` text
,`ID_number` int(10)
,`profession` text
,`phone_number` varchar(13)
,`dateAdmitted` text
,`agreement_file` text
,`house_name` text
,`number_of_rooms` int(10)
,`house_status` varchar(50)
,`rent_amount` double
,`houseID` int(11)
);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `actor` text DEFAULT NULL,
  `time` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `seen` varchar(10) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `actor`, `time`, `description`, `seen`) VALUES
(21, 'Admin (obed)', '2023-10-19 : 13:18:23', 'obed added a new house (A Blue House) with 4 rentable units, and 2 bedrooms per unit located in Nairobi Cbd', 'YES'),
(22, 'Admin (obed)', '2023-10-19 : 13:20:16', 'obed admitted a new tenant (Obed Paul) at 2023-10-19 : 13:20:16', 'YES'),
(23, 'Admin (obed)', '2023-10-19 : 13:23:49', 'obed added a new rental invoice (INV20231019132349) for tenant (Obed Paul) at 2023-10-19 : 13:23:49.', 'YES'),
(24, 'Admin (obed)', '2023-10-19 : 13:25:50', 'obed added payment of 7000 for Obed Paul, under invoice ID: INV20231019132349', 'YES'),
(25, 'Admin (obed)', '2023-10-19 : 13:27:25', 'obed added payment of 7500 for Obed Paul, under invoice ID: INV20231019132349', 'YES'),
(26, 'Admin (obed)', '2023-10-19 : 13:31:52', 'obed admitted a new tenant (Ann Tenant) at 2023-10-19 : 13:31:52', 'YES'),
(27, 'Admin (obed)', '2023-10-19 : 13:34:01', 'obed added a new rental invoice (INV20231019133401) for tenant (Ann Tenant) at 2023-10-19 : 13:34:01.', 'YES'),
(28, 'Admin (obed)', '2023-10-19 : 13:35:21', 'obed added payment of 3000 for Ann Tenant, under invoice ID: INV20231019133401', 'YES'),
(29, 'Admin (obed)', '2023-10-19 : 13:37:33', 'obed added a new house (The Palatial House) with 1 rentable units, and 5 bedrooms per unit located in Nairobi Cbd', 'YES'),
(30, 'Admin (obed)', '2023-10-19 : 13:39:10', 'obed admitted a new tenant (Someone Watching) at 2023-10-19 : 13:39:10', 'YES'),
(31, 'Admin (obed)', '2023-10-19 : 13:41:19', 'obed added a new rental invoice (INV20231019134119) for tenant (Someone Watching) at 2023-10-19 : 13:41:19.', 'YES'),
(32, 'Admin (obed)', '2023-10-19 : 13:42:34', 'obed added payment of 70000 for Someone Watching, under invoice ID: INV20231019134119', 'YES'),
(33, 'Admin (obed)', '2024-01-25 : 10:17:45', 'obed added a new house (Telposta House) with 12 rentable units, and 2 bedrooms per unit located in Mvita', 'NO');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `phone`) VALUES
(10, 'malanga', 'mnk@gmail.com', '$2y$10$TSCCMtrmrNrHP..icewNP.y2/bBFFrOkQweYHM.jDa3CcIOz7xC9m', NULL),
(11, 'nico', 'nicholaskiprotich44@gmail.com', '$2y$10$ai061B3Gk8R819ZCM6SVBO5dnenk3eDtiTO7fpBEo1RDnq7oHvXvy', NULL),
(15, 'admin', 'admin@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL),
(16, 'kiprotich', 'nicholaskiprotich56@gmail.com', '$2y$10$jttWekp2r4/3hlhaGV7qp.R.t5Fl5bDG6NYTbrMnb3aQLbhztv5iS', '0768532510'),
(17, 'web', 'adminis@gmail.com', '$2y$10$E.vSRKj6VXe1TGOMsQALTOoyaKdJFEtInVamHIz7Nhs6d.XmM5jiq', NULL);

-- --------------------------------------------------------

--
-- Structure for view `invoicesview`
--
DROP TABLE IF EXISTS `invoicesview`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `invoicesview`  AS SELECT `invoices`.`invoiceNumber` AS `invoiceNumber`, `tenants`.`tenant_name` AS `tenant_name`, `invoices`.`tenantID` AS `tenantID`, `tenants`.`phone_number` AS `phone_number`, `invoices`.`amountDue` AS `amountDue`, `invoices`.`dateOfInvoice` AS `dateOfInvoice`, `invoices`.`dateDue` AS `dateDue`, `invoices`.`status` AS `status`, `invoices`.`comment` AS `comment` FROM (`invoices` left join `tenants` on(`invoices`.`tenantID` = `tenants`.`tenantID`)) ;

-- --------------------------------------------------------

--
-- Structure for view `paymentsview`
--
DROP TABLE IF EXISTS `paymentsview`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `paymentsview`  AS SELECT `payments`.`paymentID` AS `paymentID`, `payments`.`tenantID` AS `tenantID`, `tenantsview`.`tenant_name` AS `tenant_name`, `tenantsview`.`house_name` AS `house_name`, `payments`.`invoiceNumber` AS `invoiceNumber`, `payments`.`expectedAmount` AS `expectedAmount`, `payments`.`amountPaid` AS `amountPaid`, `payments`.`balance` AS `balance`, `payments`.`mpesaCode` AS `mpesaCode`, `payments`.`dateofPayment` AS `dateofPayment`, `payments`.`comment` AS `comment` FROM (`payments` left join `tenantsview` on(`payments`.`tenantID` = `tenantsview`.`tenantID`)) ;

-- --------------------------------------------------------

--
-- Structure for view `tenantsview`
--
DROP TABLE IF EXISTS `tenantsview`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `tenantsview`  AS SELECT `tenants`.`tenantID` AS `tenantID`, `tenants`.`houseNumber` AS `houseNumber`, `tenants`.`tenant_name` AS `tenant_name`, `tenants`.`email` AS `email`, `tenants`.`ID_number` AS `ID_number`, `tenants`.`profession` AS `profession`, `tenants`.`phone_number` AS `phone_number`, `tenants`.`dateAdmitted` AS `dateAdmitted`, `tenants`.`agreement_file` AS `agreement_file`, `houses`.`house_name` AS `house_name`, `houses`.`number_of_rooms` AS `number_of_rooms`, `houses`.`house_status` AS `house_status`, `houses`.`rent_amount` AS `rent_amount`, `houses`.`houseID` AS `houseID` FROM (`tenants` left join `houses` on(`tenants`.`houseNumber` = `houses`.`houseID`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`CartID`),
  ADD KEY `RoomID` (`RoomID`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blogid` (`blogid`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gym_services`
--
ALTER TABLE `gym_services`
  ADD PRIMARY KEY (`ServiceID`);

--
-- Indexes for table `houses`
--
ALTER TABLE `houses`
  ADD PRIMARY KEY (`houseID`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`invoiceNumber`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`ItemID`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`MessageID`);

--
-- Indexes for table `orderitems`
--
ALTER TABLE `orderitems`
  ADD PRIMARY KEY (`OrderItemID`),
  ADD KEY `OrderID` (`OrderID`),
  ADD KEY `RoomID` (`RoomID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`OrderID`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`paymentID`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`RoomID`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`ServiceID`);

--
-- Indexes for table `spa_services`
--
ALTER TABLE `spa_services`
  ADD PRIMARY KEY (`ServiceID`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `swimming_pools`
--
ALTER TABLE `swimming_pools`
  ADD PRIMARY KEY (`PoolID`);

--
-- Indexes for table `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`tenantID`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `CartID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `gym_services`
--
ALTER TABLE `gym_services`
  MODIFY `ServiceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `ItemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `MessageID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orderitems`
--
ALTER TABLE `orderitems`
  MODIFY `OrderItemID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `OrderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `RoomID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `ServiceID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `spa_services`
--
ALTER TABLE `spa_services`
  MODIFY `ServiceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `swimming_pools`
--
ALTER TABLE `swimming_pools`
  MODIFY `PoolID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`RoomID`) REFERENCES `rooms` (`RoomID`);

--
-- Constraints for table `orderitems`
--
ALTER TABLE `orderitems`
  ADD CONSTRAINT `orderitems_ibfk_1` FOREIGN KEY (`OrderID`) REFERENCES `orders` (`OrderID`),
  ADD CONSTRAINT `orderitems_ibfk_2` FOREIGN KEY (`RoomID`) REFERENCES `rooms` (`RoomID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
