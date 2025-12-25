CREATE DATABASE dreamweavers;
USE dreamweavers;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Wedding Packages Table
CREATE TABLE packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    services TEXT NOT NULL,
    capacity INT NOT NULL CHECK (capacity >= 1),
    accommodation TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings Table (Simplified)
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    package_id INT NOT NULL,
    groom_name VARCHAR(100) NOT NULL,
    bride_name VARCHAR(100) NOT NULL,
    event_date DATE NOT NULL,
    guest_count INT NOT NULL CHECK (guest_count >= 0),
    location VARCHAR(255) NOT NULL,
    food_preference ENUM('Veg', 'NonVeg', 'Both') NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
);

-- Payments Table
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('credit_card', 'paypal', 'bank_transfer') NOT NULL,
    billing_info TEXT,
    payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Reviews Table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Projects Table
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    venue VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    image_url VARCHAR(255),
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Messages Table
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- packages
INSERT INTO packages (name, description, price, capacity, image_url, services, accommodation) VALUES
('Silver Wedding Package', 'A beautifully simple wedding setup with elegant floral arrangements and classic buffet catering.', 2500.00, 100, 'images\silver.jpeg', 'Standard floral decor, buffet catering, basic sound system', 'Basic hotel accommodation for newlyweds'),
('Gold Wedding Package', 'A luxurious wedding experience with high-end decorations, customized menu, and live entertainment.', 5000.00, 200, 'images\gold.jpeg', 'Premium floral decor, plated dinner service, live DJ', 'Luxury suite for newlyweds with extra amenities'),
('Platinum Wedding Package', 'A grand wedding setup featuring fine-dining catering, live band, and lavish decorations.', 10000.00, 300, 'images\platinum.jpg', 'Luxury floral decor, gourmet menu, live band performance', 'VIP hotel suite & honeymoon package included');

-- Sample Users
INSERT INTO users (name, email, phone, password, role) VALUES
('Admin', 'admin@gmail.com', '1234567890', SHA1('admin'), 'admin'),
('John Doe', 'john@gmail.com', '9876543210', SHA1('john'), 'customer'),
('Dipesh Kumar', 'dipesh@gmail.com', '9876114210', SHA1('dipesh'), 'customer'),
('Jane Smith', 'jane@gmail.com', '8765432109', SHA1('jane'), 'customer');

-- sample bookings
INSERT INTO bookings (user_id, package_id, groom_name, bride_name, event_date, guest_count, location, food_preference) VALUES
(2, 1, 'John Doe', 'Jane Smith', '2024-06-15', 100, 'City Hall', 'Both'),
(3, 2, 'Dipesh Kumar', 'Anita Kumar', '2024-07-20', 150, 'Beach Resort', 'Veg'),
(4, 3, 'Alex Johnson', 'Emily Johnson', '2024-08-10', 200, 'Grand Hotel', 'NonVeg');

-- sample messages
INSERT INTO messages (name, email, message) VALUES
('Alice Johnson', 'alice@example.com', 'I would like to know more about the Platinum Wedding Package.'),
('Mark Lee', 'mark.lee@example.com', 'Can I reschedule my booking to next weekend?'),
('Sarah Thomas', 'sarah.t@example.com', 'What are the available decoration themes?'),
('David Smith', 'david.smith@gmail.com', 'Is there a discount for early bookings?'),
('Priya Kaur', 'priya.kaur@example.com', 'I tried to make a payment but it failed. Please assist.'),
('John Doe', 'john.doe@example.com', 'Can I bring an outside photographer for the wedding?'),
('Rina Patel', 'rina.patel@domain.com', 'Please call me back regarding my recent inquiry.');

