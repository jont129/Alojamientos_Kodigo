-- Create database
CREATE DATABASE IF NOT EXISTS alojamientos_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE alojamientos_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Accommodations table
CREATE TABLE IF NOT EXISTS accommodations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    location VARCHAR(150) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User accommodations junction table
CREATE TABLE IF NOT EXISTS user_accommodations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    accommodation_id INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (accommodation_id) REFERENCES accommodations(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_accommodation (user_id, accommodation_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert admin user (password: admin123)
INSERT INTO users (name, email, password_hash, role) VALUES 
('Administrator', 'admin@admin.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample accommodations
INSERT INTO accommodations (title, description, location, price, image_url) VALUES
('Luxury Beach Villa', 'Stunning beachfront villa with private pool and ocean views. Perfect for families and groups seeking a luxurious coastal retreat.', 'Cancún, México', 2500.00, 'https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?w=800'),
('Mountain Cabin Retreat', 'Cozy cabin nestled in the mountains with fireplace and hiking trails. Ideal for nature lovers and peaceful getaways.', 'Aspen, Colorado', 1800.00, 'https://images.unsplash.com/photo-1542718610-a1d656d1884c?w=800'),
('Downtown Loft Apartment', 'Modern loft in the heart of the city with skyline views. Walking distance to restaurants, shops, and entertainment.', 'Ciudad de México', 1200.00, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800'),
('Tropical Bungalow', 'Charming bungalow surrounded by palm trees and tropical gardens. Features outdoor shower and hammock area.', 'Tulum, México', 950.00, 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800'),
('Lakeside Cottage', 'Peaceful cottage on the lake with private dock and kayaks. Perfect for fishing and water activities.', 'Lake Tahoe, California', 1500.00, 'https://images.unsplash.com/photo-1499696010180-025ef6e1a8f9?w=800'),
('Urban Studio', 'Compact and stylish studio apartment perfect for solo travelers or couples. Fully equipped kitchen and workspace.', 'Guadalajara, México', 650.00, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800'),
('Countryside Villa', 'Spacious villa in wine country with vineyard views. Includes outdoor kitchen and entertainment area.', 'Valle de Guadalupe, México', 2200.00, 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=800'),
('Beachfront Condo', 'Contemporary condo with direct beach access and panoramic ocean views. Resort amenities included.', 'Playa del Carmen, México', 1600.00, 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=800');
