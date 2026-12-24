-- =====================================================
-- HABIT TRACKER DATABASE

-- PHP + HTML + CSS + MYSQL
-- =====================================================

CREATE DATABASE IF NOT EXISTS habit_tracker;

USE habit_tracker;


-- =====================================================
-- 1. USERS TABLE
-- =====================================================

CREATE TABLE users (

    user_id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    profile_image VARCHAR(255) DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);


-- =====================================================
-- 2. HABIT CATEGORIES TABLE
-- =====================================================

CREATE TABLE habit_categories (

    category_id INT AUTO_INCREMENT PRIMARY KEY,

    category_name VARCHAR(100) NOT NULL UNIQUE,

    description VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);


-- =====================================================
-- 3. HABITS TABLE
-- =====================================================

CREATE TABLE habits (

    habit_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    category_id INT DEFAULT NULL,

    name VARCHAR(100) NOT NULL,

    description VARCHAR(500),

    frequency ENUM(
        'Daily',
        'Weekly',
        'Monthly'
    ) DEFAULT 'Daily',

    target_days INT DEFAULT 7,

    start_date DATE DEFAULT (CURRENT_DATE),

    end_date DATE DEFAULT NULL,

    status ENUM(
        'Active',
        'Completed',
        'Paused'
    ) DEFAULT 'Active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE,

    FOREIGN KEY (category_id)
        REFERENCES habit_categories(category_id)
        ON DELETE SET NULL

);


-- =====================================================
-- 4. HABIT LOGS TABLE
-- =====================================================

CREATE TABLE habit_logs (

    log_id INT AUTO_INCREMENT PRIMARY KEY,

    habit_id INT NOT NULL,

    log_date DATE NOT NULL,

    completed BOOLEAN DEFAULT FALSE,

    note VARCHAR(500) DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (habit_id)
        REFERENCES habits(habit_id)
        ON DELETE CASCADE,

    UNIQUE (
        habit_id,
        log_date
    )

);


-- =====================================================
-- 5. STREAKS TABLE
-- =====================================================

CREATE TABLE streaks (

    streak_id INT AUTO_INCREMENT PRIMARY KEY,

    habit_id INT NOT NULL,

    current_streak INT DEFAULT 0,

    longest_streak INT DEFAULT 0,

    last_completed_date DATE DEFAULT NULL,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (habit_id)
        REFERENCES habits(habit_id)
        ON DELETE CASCADE

);


-- =====================================================
-- 6. GOALS TABLE
-- =====================================================

CREATE TABLE goals (

    goal_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    goal_title VARCHAR(150) NOT NULL,

    description VARCHAR(500),

    target_value INT DEFAULT 1,

    current_value INT DEFAULT 0,

    start_date DATE DEFAULT (CURRENT_DATE),

    target_date DATE DEFAULT NULL,

    status ENUM(
        'Active',
        'Completed',
        'Cancelled'
    ) DEFAULT 'Active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE

);


-- =====================================================
-- 7. REMINDERS TABLE
-- =====================================================

CREATE TABLE reminders (

    reminder_id INT AUTO_INCREMENT PRIMARY KEY,

    habit_id INT NOT NULL,

    reminder_time TIME NOT NULL,

    reminder_message VARCHAR(255),

    is_active BOOLEAN DEFAULT TRUE,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (habit_id)
        REFERENCES habits(habit_id)
        ON DELETE CASCADE

);


-- =====================================================
-- 8. USER SETTINGS TABLE
-- =====================================================

CREATE TABLE user_settings (

    setting_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL UNIQUE,

    dark_mode BOOLEAN DEFAULT FALSE,

    email_notification BOOLEAN DEFAULT TRUE,

    reminder_notification BOOLEAN DEFAULT TRUE,

    reminder_time TIME DEFAULT '20:00:00',

    language VARCHAR(20) DEFAULT 'English',

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE

);


-- =====================================================
-- 9. ACHIEVEMENTS TABLE
-- =====================================================

CREATE TABLE achievements (

    achievement_id INT AUTO_INCREMENT PRIMARY KEY,

    achievement_name VARCHAR(100) NOT NULL UNIQUE,

    description VARCHAR(255),

    required_days INT DEFAULT 0,

    icon VARCHAR(50) DEFAULT '🏆',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);


-- =====================================================
-- 10. USER ACHIEVEMENTS TABLE
-- =====================================================

CREATE TABLE user_achievements (

    user_achievement_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    achievement_id INT NOT NULL,

    achieved_date DATE DEFAULT (CURRENT_DATE),

    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE,

    FOREIGN KEY (achievement_id)
        REFERENCES achievements(achievement_id)
        ON DELETE CASCADE,

    UNIQUE (
        user_id,
        achievement_id
    )

);


-- =====================================================
-- DEFAULT HABIT CATEGORIES
-- =====================================================

INSERT INTO habit_categories
(category_name, description)
VALUES

('Health',
 'Healthy lifestyle habits'),

('Fitness',
 'Exercise and physical activities'),

('Study',
 'Study and learning habits'),

('Reading',
 'Reading related habits'),

('Productivity',
 'Productivity and work habits'),

('Sleep',
 'Sleep and rest habits'),

('Personal',
 'Personal development habits');


-- =====================================================
-- DEFAULT ACHIEVEMENTS
-- =====================================================

INSERT INTO achievements
(
    achievement_name,
    description,
    required_days,
    icon
)
VALUES

(
    'First Step',
    'Complete your first habit',
    1,
    '🌱'
),

(
    '3 Day Streak',
    'Complete a habit for 3 days',
    3,
    '🔥'
),

(
    '7 Day Streak',
    'Complete a habit for 7 days',
    7,
    '⭐'
),

(
    '14 Day Streak',
    'Complete a habit for 14 days',
    14,
    '🏆'
),

(
    '30 Day Streak',
    'Complete a habit for 30 days',
    30,
    '🥇'
),

(
    'Habit Master',
    'Complete a habit for 100 days',
    100,
    '👑'
);