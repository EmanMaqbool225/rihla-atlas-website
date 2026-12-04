

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(60) DEFAULT '',
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS hero_slides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_ar VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    subtitle_ar TEXT,
    subtitle_en TEXT,
    landmark_code VARCHAR(30) DEFAULT 'SAU-ULA',
    btn_ar VARCHAR(100) DEFAULT 'احجز جولة الآن',
    btn_en VARCHAR(100) DEFAULT 'Book Guided Tour',
    image_path VARCHAR(500) NOT NULL,
    sort_order INT DEFAULT 1,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS landmarks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    name_ar VARCHAR(200) NOT NULL,
    name_en VARCHAR(200) NOT NULL,
    country_ar VARCHAR(120) NOT NULL,
    country_en VARCHAR(120) NOT NULL,
    region VARCHAR(80) NOT NULL,
    era_ar VARCHAR(120) NOT NULL,
    era_en VARCHAR(120) NOT NULL,
    unesco_year INT DEFAULT 1982,
    image_url VARCHAR(500) NOT NULL,
    summary_ar TEXT,
    summary_en TEXT,
    highlights_ar TEXT,
    highlights_en TEXT,
    best_season_ar VARCHAR(100) DEFAULT 'الربيع والخريف',
    best_season_en VARCHAR(100) DEFAULT 'Spring & Autumn',
    tour_price_usd INT DEFAULT 180,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tour_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_ref VARCHAR(30) NOT NULL UNIQUE,
    user_id INT NULL,
    landmark_code VARCHAR(30) NOT NULL,
    landmark_name VARCHAR(200) NOT NULL,
    visitor_name VARCHAR(150) NOT NULL,
    visitor_phone VARCHAR(60) NOT NULL,
    tour_date DATE NOT NULL,
    tour_time VARCHAR(40) NOT NULL,
    guests_count INT DEFAULT 2,
    guide_language VARCHAR(60) DEFAULT 'العربية / Arabic',
    total_usd INT DEFAULT 0,
    notes TEXT,
    status ENUM('confirmed', 'completed', 'cancelled') DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
