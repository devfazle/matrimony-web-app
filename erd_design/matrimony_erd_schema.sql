-- ============================================
-- MATRIMONY WEBSITE - ERD SCHEMA (3NF)
-- ============================================

CREATE TABLE USER (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20),
    registration_date DATE NOT NULL,
    account_status VARCHAR(20) DEFAULT 'active'
);

CREATE TABLE PROFILE (
    profile_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    height DECIMAL(4,1),
    marital_status VARCHAR(20),
    religion VARCHAR(50),
    caste VARCHAR(50),
    mother_tongue VARCHAR(50),
    about_me TEXT,
    profile_photo_url VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES USER(user_id) ON DELETE CASCADE
);

CREATE TABLE FAMILY_DETAILS (
    family_id INT PRIMARY KEY AUTO_INCREMENT,
    profile_id INT NOT NULL,
    father_name VARCHAR(100),
    father_occupation VARCHAR(100),
    mother_name VARCHAR(100),
    mother_occupation VARCHAR(100),
    siblings_count INT DEFAULT 0,
    family_type VARCHAR(20),
    family_values VARCHAR(50),
    FOREIGN KEY (profile_id) REFERENCES PROFILE(profile_id) ON DELETE CASCADE
);

CREATE TABLE EDUCATION_CAREER (
    edu_id INT PRIMARY KEY AUTO_INCREMENT,
    profile_id INT NOT NULL,
    highest_education VARCHAR(100),
    college_university VARCHAR(150),
    occupation VARCHAR(100),
    company_name VARCHAR(150),
    annual_income DECIMAL(12,2),
    FOREIGN KEY (profile_id) REFERENCES PROFILE(profile_id) ON DELETE CASCADE
);

CREATE TABLE LOCATION (
    location_id INT PRIMARY KEY AUTO_INCREMENT,
    profile_id INT NOT NULL,
    country VARCHAR(50),
    state VARCHAR(50),
    city VARCHAR(50),
    residency_status VARCHAR(50),
    FOREIGN KEY (profile_id) REFERENCES PROFILE(profile_id) ON DELETE CASCADE
);

CREATE TABLE PARTNER_PREFERENCES (
    pref_id INT PRIMARY KEY AUTO_INCREMENT,
    profile_id INT NOT NULL,
    age_min INT,
    age_max INT,
    height_min DECIMAL(4,1),
    height_max DECIMAL(4,1),
    religion_preference VARCHAR(50),
    caste_preference VARCHAR(50),
    education_preference VARCHAR(100),
    location_preference VARCHAR(100),
    FOREIGN KEY (profile_id) REFERENCES PROFILE(profile_id) ON DELETE CASCADE
);

CREATE TABLE PHOTOS (
    photo_id INT PRIMARY KEY AUTO_INCREMENT,
    profile_id INT NOT NULL,
    photo_url VARCHAR(255) NOT NULL,
    upload_date DATE NOT NULL,
    is_verified BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (profile_id) REFERENCES PROFILE(profile_id) ON DELETE CASCADE
);

CREATE TABLE INTEREST (
    interest_id INT PRIMARY KEY AUTO_INCREMENT,
    sender_profile_id INT NOT NULL,
    receiver_profile_id INT NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    sent_date DATE NOT NULL,
    FOREIGN KEY (sender_profile_id) REFERENCES PROFILE(profile_id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_profile_id) REFERENCES PROFILE(profile_id) ON DELETE CASCADE
);

CREATE TABLE MESSAGE (
    message_id INT PRIMARY KEY AUTO_INCREMENT,
    sender_profile_id INT NOT NULL,
    receiver_profile_id INT NOT NULL,
    message_text TEXT NOT NULL,
    timestamp DATETIME NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (sender_profile_id) REFERENCES PROFILE(profile_id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_profile_id) REFERENCES PROFILE(profile_id) ON DELETE CASCADE
);

CREATE TABLE SUBSCRIPTION_PLAN (
    plan_id INT PRIMARY KEY AUTO_INCREMENT,
    plan_name VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    connect INT NOT NULL,
    duration_days INT NOT NULL,
    features TEXT
);

CREATE TABLE USER_SUBSCRIPTION (
    subscription_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    plan_id INT NOT NULL,
    connect_balance INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    payment_status VARCHAR(20) DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES USER(user_id) ON DELETE CASCADE,
    FOREIGN KEY (plan_id) REFERENCES SUBSCRIPTION_PLAN(plan_id)
);

CREATE TABLE SUCCESS_STORY (
    story_id INT PRIMARY KEY AUTO_INCREMENT,
    profile_id_1 INT NOT NULL,
    profile_id_2 INT NOT NULL,
    marriage_date DATE,
    testimonial TEXT,
    FOREIGN KEY (profile_id_1) REFERENCES PROFILE(profile_id),
    FOREIGN KEY (profile_id_2) REFERENCES PROFILE(profile_id)
);

CREATE TABLE ADMIN (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    role VARCHAR(50),
    permissions TEXT
);
