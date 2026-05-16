-- Pendaki Gunung Nusantara Database Schema

CREATE TABLE users (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    identity_card_url VARCHAR(255),
    role ENUM('user', 'admin') DEFAULT 'user',
    avatar_url VARCHAR(255),
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE mountains (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255),
    height_mdpl INT,
    difficulty_level ENUM('easy', 'medium', 'hard', 'extreme'),
    description TEXT,
    cover_image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE trips (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    mountain_id BIGINT,
    title VARCHAR(255) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    price DECIMAL(15,2) NOT NULL,
    quota INT NOT NULL,
    remaining_quota INT NOT NULL,
    status ENUM('open', 'closed', 'cancelled') DEFAULT 'open',
    FOREIGN KEY (mountain_id) REFERENCES mountains(id) ON DELETE CASCADE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT,
    trip_id BIGINT,
    booking_code VARCHAR(20) UNIQUE NOT NULL,
    total_participants INT DEFAULT 1,
    total_amount DECIMAL(15,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (trip_id) REFERENCES trips(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE payments (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    booking_id BIGINT,
    payment_method VARCHAR(50),
    amount DECIMAL(15,2),
    proof_url VARCHAR(255),
    status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    transaction_id VARCHAR(255),
    FOREIGN KEY (booking_id) REFERENCES bookings(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE equipment_checklists (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT,
    trip_id BIGINT,
    item_name VARCHAR(255),
    is_packed BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (trip_id) REFERENCES trips(id)
);

CREATE TABLE reviews (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT,
    mountain_id BIGINT,
    rating TINYINT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (mountain_id) REFERENCES mountains(id)
);

CREATE TABLE articles (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    admin_id BIGINT,
    title VARCHAR(255),
    slug VARCHAR(255) UNIQUE,
    content TEXT,
    thumbnail_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Data

INSERT INTO users (name, email, password, role) VALUES
('Admin PGN', 'admin@pgn.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Aditya Pratama', 'aditya@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

INSERT INTO mountains (name, location, height_mdpl, difficulty_level, description, image_url) VALUES
('Gunung Rinjani', 'Lombok, NTB', 3726, 'hard', 'Gunung berapi kedua tertinggi di Indonesia dengan pemandangan Danau Segara Anak yang memukau.', NULL),
('Gunung Semeru', 'Lumajang, Jawa Timur', 3676, 'extreme', 'Puncak tertinggi di Pulau Jawa, dikenal dengan kawah Jonggring Saloko.', NULL),
('Gunung Merbabu', 'Magelang, Jawa Tengah', 3145, 'medium', 'Gunung dengan sabana terluas dan pemandangan Gunung Merapi yang ikonik.', NULL);

INSERT INTO trips (mountain_id, title, start_date, end_date, price, quota, remaining_quota) VALUES
(1, 'Ekspedisi Rinjani Summit', '2026-06-15', '2026-06-18', 1250000, 20, 15),
(2, 'Mahameru Adventure', '2026-07-10', '2026-07-14', 1500000, 15, 10),
(3, 'Merbabu Via Selo Relax', '2026-05-25', '2026-05-27', 450000, 30, 25);