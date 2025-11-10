-- Create database
CREATE DATABASE IF NOT EXISTS apad_db;
USE apad_db;

-- Admin users table
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('super_admin', 'sub_admin', 'blogger') DEFAULT 'sub_admin',
    permissions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Volunteers table
CREATE TABLE volunteers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL,
    skills TEXT NOT NULL,
    motivation TEXT NOT NULL,
    status ENUM('Pending', 'Approved', 'In Training', 'Active', 'Inactive') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Blogs table
CREATE TABLE blogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    author_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES admin_users(id)
);

-- Events table
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Trainings table
CREATE TABLE trainings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,
    location VARCHAR(255) NOT NULL,
    capacity INT,
    status ENUM('Upcoming', 'Ongoing', 'Completed', 'Cancelled') DEFAULT 'Upcoming',
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Partnership requests table
CREATE TABLE partnership_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    organization_name VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    contact_person VARCHAR(100) NOT NULL,
    partnership_type ENUM('strategic', 'implementation', 'funding', 'other') NOT NULL,
    message TEXT NOT NULL,
    status ENUM('pending', 'reviewed', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Testimonials table
CREATE TABLE testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    image VARCHAR(255),
    rating INT DEFAULT 5,
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO admin_users (username, password, email, role) VALUES
('admin', '$2y$10$XK7mGtn9VSF.qFk.YU6qUemFGlp/TL1RL6gJ3r2XQvs6pVDsz0qii', 'admin@apadinafrica.org', 'super_admin');

-- Insert sample testimonials
INSERT INTO testimonials (name, role, location, message, rating, is_featured) VALUES
('Sarah Kimani', 'Student', 'Kenya', 'APAD\'s education program completely changed my life. Thanks to their support, I can now pursue my dreams of becoming a teacher and giving back to my community.', 5, TRUE),
('Michael Oduya', 'Community Leader', 'Tanzania', 'The healthcare services brought by APAD to our remote village saved my family\'s life. We now have access to medical care that was previously hours away.', 5, TRUE),
('Grace Uwimana', 'Peace Ambassador', 'Rwanda', 'Through APAD\'s peace building program, our community has learned to resolve conflicts peacefully. The youth ambassadors are making a real difference.', 5, TRUE),
('David Kiprop', 'Entrepreneur', 'Uganda', 'The vocational training I received from APAD opened up new opportunities. I now have a sustainable income and can support my family.', 5, TRUE),
('Amina Hassan', 'Environmental Activist', 'Somalia', 'APAD\'s environmental conservation efforts have helped restore our local ecosystem. Our children now learn about protecting our planet.', 5, TRUE);

-- Insert sample trainings
INSERT INTO trainings (title, description, start_date, end_date, location, capacity, status, image) VALUES
('Youth Leadership Training', 'A comprehensive training program for young leaders in community development, focusing on skills in project management, communication, and leadership.', '2024-11-01', '2024-11-05', 'Kigali, Rwanda', 50, 'Upcoming', ''),
('Peace Building Workshop', 'Training on conflict resolution and peace building in communities, equipping participants with tools for mediation and reconciliation.', '2024-12-01', '2024-12-03', 'Nairobi, Kenya', 30, 'Upcoming', ''),
('Entrepreneurship Skills Training', 'Empowering youth with business skills and entrepreneurship knowledge to create sustainable livelihoods.', '2025-01-15', '2025-01-20', 'Dar es Salaam, Tanzania', 40, 'Upcoming', ''),
('Environmental Conservation Program', 'Hands-on training in environmental protection, sustainable farming, and community conservation efforts.', '2025-02-10', '2025-02-15', 'Kampala, Uganda', 35, 'Upcoming', '');