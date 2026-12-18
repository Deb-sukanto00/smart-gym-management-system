-- ============================================================
--  GYM MANAGEMENT SYSTEM  |  MySQL / MariaDB  |  3NF normalized
-- ============================================================
DROP DATABASE IF EXISTS gym_db;
CREATE DATABASE gym_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gym_db;

-- ---------- AUTH ----------
CREATE TABLE roles (
  role_id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role_name VARCHAR(20) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE users (
  user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role_id TINYINT UNSIGNED NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(20),
  password_hash VARCHAR(255) NOT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  last_login DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(role_id)
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
  log_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  action VARCHAR(255) NOT NULL,
  ip_address VARCHAR(45),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- PEOPLE ----------
CREATE TABLE specializations (
  specialization_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE trainers (
  trainer_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  specialization_id INT UNSIGNED NULL,
  hire_date DATE NOT NULL,
  salary DECIMAL(10,2) NOT NULL DEFAULT 0,
  bio TEXT,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (specialization_id) REFERENCES specializations(specialization_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE members (
  member_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  trainer_id INT UNSIGNED NULL,
  gender ENUM('male','female','other') NOT NULL DEFAULT 'male',
  date_of_birth DATE NULL,
  address VARCHAR(255),
  emergency_contact VARCHAR(20),
  join_date DATE NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (trainer_id) REFERENCES trainers(trainer_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE body_measurements (
  measurement_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  member_id INT UNSIGNED NOT NULL,
  weight_kg DECIMAL(5,2) NOT NULL,
  height_cm DECIMAL(5,2) NOT NULL,
  recorded_on DATE NOT NULL,
  FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- MEMBERSHIP & BILLING ----------
CREATE TABLE membership_plans (
  plan_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  plan_name VARCHAR(80) NOT NULL UNIQUE,
  duration_days INT UNSIGNED NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  description VARCHAR(255),
  is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE subscriptions (
  subscription_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  member_id INT UNSIGNED NOT NULL,
  plan_id INT UNSIGNED NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  status ENUM('active','expired','cancelled') NOT NULL DEFAULT 'active',
  FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
  FOREIGN KEY (plan_id) REFERENCES membership_plans(plan_id),
  INDEX idx_sub_member (member_id, status)
) ENGINE=InnoDB;

CREATE TABLE payment_methods (
  method_id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  method_name VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE payments (
  payment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  subscription_id INT UNSIGNED NOT NULL,
  method_id TINYINT UNSIGNED NOT NULL,
  received_by INT UNSIGNED NULL,
  amount DECIMAL(10,2) NOT NULL,
  transaction_ref VARCHAR(60),
  paid_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (subscription_id) REFERENCES subscriptions(subscription_id) ON DELETE CASCADE,
  FOREIGN KEY (method_id) REFERENCES payment_methods(method_id),
  FOREIGN KEY (received_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- ATTENDANCE ----------
CREATE TABLE attendance (
  attendance_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  member_id INT UNSIGNED NOT NULL,
  check_in DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  check_out DATETIME NULL,
  FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
  INDEX idx_att_date (check_in)
) ENGINE=InnoDB;

-- ---------- CLASSES ----------
CREATE TABLE rooms (
  room_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  room_name VARCHAR(60) NOT NULL UNIQUE,
  capacity INT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE classes (
  class_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  class_name VARCHAR(80) NOT NULL,
  trainer_id INT UNSIGNED NULL,
  room_id INT UNSIGNED NULL,
  day_of_week ENUM('Sat','Sun','Mon','Tue','Wed','Thu','Fri') NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  capacity INT UNSIGNED NOT NULL DEFAULT 20,
  FOREIGN KEY (trainer_id) REFERENCES trainers(trainer_id) ON DELETE SET NULL,
  FOREIGN KEY (room_id) REFERENCES rooms(room_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE class_bookings (
  booking_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  class_id INT UNSIGNED NOT NULL,
  member_id INT UNSIGNED NOT NULL,
  class_date DATE NOT NULL,
  status ENUM('booked','cancelled','attended') NOT NULL DEFAULT 'booked',
  booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_booking (class_id, member_id, class_date),
  FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE,
  FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- EQUIPMENT ----------
CREATE TABLE equipment_categories (
  category_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE equipment (
  equipment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  quantity INT UNSIGNED NOT NULL DEFAULT 1,
  purchase_date DATE NULL,
  purchase_cost DECIMAL(10,2) DEFAULT 0,
  status ENUM('working','maintenance','broken') NOT NULL DEFAULT 'working',
  FOREIGN KEY (category_id) REFERENCES equipment_categories(category_id)
) ENGINE=InnoDB;

CREATE TABLE maintenance_logs (
  maintenance_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  equipment_id INT UNSIGNED NOT NULL,
  maintenance_date DATE NOT NULL,
  cost DECIMAL(10,2) DEFAULT 0,
  notes VARCHAR(255),
  FOREIGN KEY (equipment_id) REFERENCES equipment(equipment_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- ANNOUNCEMENTS ----------
CREATE TABLE announcements (
  announcement_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
--  VIEWS / TRIGGERS / PROCEDURE (advanced)
-- ============================================================
CREATE VIEW v_member_overview AS
SELECT m.member_id, u.full_name, u.email, u.phone, u.status, m.join_date,
       (SELECT s.end_date FROM subscriptions s WHERE s.member_id=m.member_id AND s.status='active'
        ORDER BY s.end_date DESC LIMIT 1) AS active_until
FROM members m JOIN users u ON u.user_id=m.user_id;

CREATE VIEW v_monthly_revenue AS
SELECT DATE_FORMAT(paid_at,'%Y-%m') AS month, SUM(amount) AS revenue, COUNT(*) AS payments
FROM payments GROUP BY DATE_FORMAT(paid_at,'%Y-%m');

DELIMITER $$
-- Prevent over-booking of a class on a given date
CREATE TRIGGER trg_booking_capacity BEFORE INSERT ON class_bookings
FOR EACH ROW
BEGIN
  DECLARE cap INT; DECLARE taken INT;
  SELECT capacity INTO cap FROM classes WHERE class_id = NEW.class_id;
  SELECT COUNT(*) INTO taken FROM class_bookings
   WHERE class_id = NEW.class_id AND class_date = NEW.class_date AND status='booked';
  IF taken >= cap THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Class is full';
  END IF;
END$$

-- Mark overdue subscriptions as expired
CREATE PROCEDURE sp_expire_subscriptions()
BEGIN
  UPDATE subscriptions SET status='expired' WHERE status='active' AND end_date < CURDATE();
END$$
DELIMITER ;

-- ---------- SEED (lookup data) ----------
INSERT INTO roles (role_name) VALUES ('admin'),('member');
INSERT INTO payment_methods (method_name) VALUES ('Cash'),('bKash'),('Nagad'),('Card');
INSERT INTO specializations (name) VALUES ('Bodybuilding'),('Cardio'),('Yoga'),('CrossFit'),('Zumba');
INSERT INTO membership_plans (plan_name,duration_days,price,description) VALUES
 ('Monthly',30,1500,'Full gym access for 1 month'),
 ('Quarterly',90,4000,'3 months, save 11%'),
 ('Half-Yearly',180,7500,'6 months, save 17%'),
 ('Yearly',365,13000,'12 months, best value');
INSERT INTO rooms (room_name,capacity) VALUES ('Main Hall',40),('Yoga Studio',20),('Cardio Zone',30);
INSERT INTO equipment_categories (category_name) VALUES ('Cardio'),('Strength'),('Free Weights'),('Accessories');
-- Default admin/member accounts: open http://localhost/gym_management/setup.php once.
