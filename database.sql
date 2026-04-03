-- --------------------------------------------------------
-- Lab 9/10 Database Export
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS lab9_10_db
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE lab9_10_db;

-- --------------------------------------------------------
-- Table structure for `users`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `users` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `first_name`  VARCHAR(50)  NOT NULL,
  `last_name`   VARCHAR(50)  NOT NULL,
  `username`    VARCHAR(50)  NOT NULL UNIQUE,
  `email`       VARCHAR(100) NOT NULL UNIQUE,
  `password`    VARCHAR(255) NOT NULL,
  `address`     VARCHAR(150) DEFAULT NULL,
  `city`        VARCHAR(50)  DEFAULT NULL,
  `province`    VARCHAR(50)  DEFAULT NULL,
  `postal_code` VARCHAR(10)  DEFAULT NULL,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Sample data (optional — password is: Test1234)
-- Generated with: password_hash('Test1234', PASSWORD_DEFAULT, ['cost' => 12])
-- --------------------------------------------------------

-- INSERT INTO `users`
--   (first_name, last_name, username, email, password, address, city, province, postal_code)
-- VALUES
--   ('John', 'Doe', 'johndoe', 'john@example.com',
--    '$2y$12$exampleHashHere...', '123 Main St', 'Sault Ste. Marie', 'ON', 'P6A 1A1');
