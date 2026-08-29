-- ==========================================================
-- SkillSwap — Database Schema & Demo Seed Data
-- Compatible with MySQL / MariaDB & phpMyAdmin (XAMPP)
-- ==========================================================

DROP DATABASE IF EXISTS `skillswap`;
CREATE DATABASE `skillswap` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `skillswap`;

SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------
-- 1. Table: users
-- ----------------------------------------------------------
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `university` VARCHAR(150) NOT NULL,
  `major` VARCHAR(100) NOT NULL,
  `bio` TEXT NULL,
  `profile_image` VARCHAR(255) NULL DEFAULT 'default_avatar.svg',
  `role` ENUM('student', 'admin') NOT NULL DEFAULT 'student',
  `status` ENUM('active', 'blocked', 'pending') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_users_role_status` (`role`, `status`),
  INDEX `idx_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 2. Table: skills
-- ----------------------------------------------------------
CREATE TABLE `skills` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `created_by` INT NULL,
  CONSTRAINT `fk_skills_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  INDEX `idx_skills_category` (`category`),
  INDEX `idx_skills_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 3. Table: user_skills_offered (Skills a student can teach)
-- ----------------------------------------------------------
CREATE TABLE `user_skills_offered` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `skill_id` INT NOT NULL,
  `level` ENUM('beginner', 'intermediate', 'advanced') NOT NULL DEFAULT 'intermediate',
  CONSTRAINT `fk_offered_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_offered_skill` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE,
  UNIQUE KEY `uk_user_offered_skill` (`user_id`, `skill_id`),
  INDEX `idx_offered_user` (`user_id`),
  INDEX `idx_offered_skill` (`skill_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 4. Table: user_skills_wanted (Skills a student wants to learn)
-- ----------------------------------------------------------
CREATE TABLE `user_skills_wanted` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `skill_id` INT NOT NULL,
  CONSTRAINT `fk_wanted_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wanted_skill` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE,
  UNIQUE KEY `uk_user_wanted_skill` (`user_id`, `skill_id`),
  INDEX `idx_wanted_user` (`user_id`),
  INDEX `idx_wanted_skill` (`skill_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 5. Table: swap_requests
-- ----------------------------------------------------------
CREATE TABLE `swap_requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `sender_id` INT NOT NULL,
  `receiver_id` INT NOT NULL,
  `offered_skill_id` INT NOT NULL,
  `wanted_skill_id` INT NOT NULL,
  `status` ENUM('pending', 'accepted', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending',
  `message` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_swap_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_swap_receiver` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_swap_offered_skill` FOREIGN KEY (`offered_skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_swap_wanted_skill` FOREIGN KEY (`wanted_skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE,
  INDEX `idx_swap_sender` (`sender_id`),
  INDEX `idx_swap_receiver` (`receiver_id`),
  INDEX `idx_swap_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 6. Table: sessions
-- ----------------------------------------------------------
CREATE TABLE `sessions` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `swap_id` INT NOT NULL,
  `session_date` DATE NOT NULL,
  `session_time` TIME NOT NULL,
  `location_or_link` VARCHAR(255) NOT NULL,
  `status` ENUM('upcoming', 'completed', 'cancelled') NOT NULL DEFAULT 'upcoming',
  `notes` TEXT NULL,
  CONSTRAINT `fk_session_swap` FOREIGN KEY (`swap_id`) REFERENCES `swap_requests` (`id`) ON DELETE CASCADE,
  INDEX `idx_session_swap` (`swap_id`),
  INDEX `idx_session_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 7. Table: ratings
-- ----------------------------------------------------------
CREATE TABLE `ratings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `swap_id` INT NOT NULL,
  `rated_user_id` INT NOT NULL,
  `rated_by_id` INT NOT NULL,
  `rating` TINYINT NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
  `comment` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_rating_swap` FOREIGN KEY (`swap_id`) REFERENCES `swap_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rating_rated_user` FOREIGN KEY (`rated_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rating_rated_by` FOREIGN KEY (`rated_by_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  INDEX `idx_rating_user` (`rated_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 8. Table: admin_logs
-- ----------------------------------------------------------
CREATE TABLE `admin_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `admin_id` INT NOT NULL,
  `action` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_log_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- SEED DATA (Ready for Demo & Presentation)
-- Standard hashed password for demo users: 'password123'
-- Hash: $2y$10$wT0o3q6FvK2O11hQv.c7s.f8QkE5y1WdE8H7Jz4KkH8lW5p9h3lq.
-- ==========================================================

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `university`, `major`, `bio`, `profile_image`, `role`, `status`) VALUES
(1, 'System Administrator', 'admin@skillswap.edu', '$2y$10$wT0o3q6FvK2O11hQv.c7s.f8QkE5y1WdE8H7Jz4KkH8lW5p9h3lq.', 'SkillSwap University Hub', 'System Administration', 'Platform administrator managing skills, users, and safety.', 'admin_avatar.svg', 'admin', 'active'),
(2, 'Alex Rivera', 'alex.rivera@campus.edu', '$2y$10$wT0o3q6FvK2O11hQv.c7s.f8QkE5y1WdE8H7Jz4KkH8lW5p9h3lq.', 'Metro State University', 'Computer Science', 'Passionate full-stack developer and AI enthusiast. Looking to improve UI/UX design and learn spoken German!', 'alex.svg', 'student', 'active'),
(3, 'Elena Rostova', 'elena.r@tech.edu', '$2y$10$wT0o3q6FvK2O11hQv.c7s.f8QkE5y1WdE8H7Jz4KkH8lW5p9h3lq.', 'State Polytechnic', 'Digital Arts & Design', 'Visual designer, Figma pro, and illustrator. Eager to master JavaScript and Python data analysis.', 'elena.svg', 'student', 'active'),
(4, 'Tariq Mansoor', 'tariq.m@univ.edu', '$2y$10$wT0o3q6FvK2O11hQv.c7s.f8QkE5y1WdE8H7Jz4KkH8lW5p9h3lq.', 'National University', 'Business Administration', 'Marketing strategist and presentation coach. Wanting to learn Web Development (HTML/CSS) and Video Editing.', 'tariq.svg', 'student', 'active'),
(5, 'Chloe Dubois', 'chloe.d@arts.edu', '$2y$10$wT0o3q6FvK2O11hQv.c7s.f8QkE5y1WdE8H7Jz4KkH8lW5p9h3lq.', 'Central Arts College', 'Modern Languages & Media', 'Native French speaker & photographer. Interested in Learning Python programming and Public Speaking.', 'chloe.svg', 'student', 'active'),
(6, 'Marcus Chen', 'marcus.c@inst.edu', '$2y$10$wT0o3q6FvK2O11hQv.c7s.f8QkE5y1WdE8H7Jz4KkH8lW5p9h3lq.', 'Institute of Technology', 'Data Science', 'Python developer, Machine Learning tutor, and chess lover. Looking to learn Guitar and Graphic Design.', 'marcus.svg', 'student', 'active'),
(7, 'Sarah Jenkins', 'sarah.j@univ.edu', '$2y$10$wT0o3q6FvK2O11hQv.c7s.f8QkE5y1WdE8H7Jz4KkH8lW5p9h3lq.', 'City University', 'Music & Audio Production', 'Music producer, acoustic guitar player. Want to learn Web Programming and Digital Marketing.', 'sarah.svg', 'student', 'active');

-- ----------------------------------------------------------
-- Skills Catalog
-- ----------------------------------------------------------
INSERT INTO `skills` (`id`, `name`, `category`, `created_by`) VALUES
(1, 'Python Programming', 'Programming', 1),
(2, 'JavaScript & React', 'Programming', 1),
(3, 'PHP & MySQL', 'Programming', 1),
(4, 'HTML & CSS Responsive', 'Programming', 1),
(5, 'Data Science & Pandas', 'Programming', 1),
(6, 'UI/UX Design in Figma', 'Design & Creative', 1),
(7, 'Graphic Design (Photoshop/Illustrator)', 'Design & Creative', 1),
(8, 'Video Editing (Premiere/DaVinci)', 'Design & Creative', 1),
(9, '3D Modeling (Blender)', 'Design & Creative', 1),
(10, 'Conversational French', 'Languages', 1),
(11, 'Conversational German', 'Languages', 1),
(12, 'Conversational Spanish', 'Languages', 1),
(13, 'Academic English Writing', 'Languages', 1),
(14, 'Digital Marketing & SEO', 'Business & Career', 1),
(15, 'Public Speaking & Presentations', 'Business & Career', 1),
(16, 'Financial Modeling in Excel', 'Business & Career', 1),
(17, 'Acoustic Guitar', 'Music & Arts', 1),
(18, 'Music Production (Ableton/FL Studio)', 'Music & Arts', 1),
(19, 'Portrait & Event Photography', 'Photography', 1),
(20, 'Photo Retouching in Lightroom', 'Photography', 1);

-- ----------------------------------------------------------
-- User Skills Offered (Teaching)
-- ----------------------------------------------------------
INSERT INTO `user_skills_offered` (`user_id`, `skill_id`, `level`) VALUES
(2, 1, 'advanced'),
(2, 2, 'advanced'),
(2, 3, 'intermediate'),
(3, 6, 'advanced'),
(3, 7, 'advanced'),
(3, 20, 'intermediate'),
(4, 14, 'advanced'),
(4, 15, 'advanced'),
(4, 16, 'intermediate'),
(5, 10, 'advanced'),
(5, 19, 'advanced'),
(5, 13, 'intermediate'),
(6, 1, 'advanced'),
(6, 5, 'advanced'),
(7, 17, 'advanced'),
(7, 18, 'advanced');

-- ----------------------------------------------------------
-- User Skills Wanted (Learning)
-- ----------------------------------------------------------
INSERT INTO `user_skills_wanted` (`user_id`, `skill_id`) VALUES
(2, 6),
(2, 11),
(2, 19),
(3, 1),
(3, 2),
(4, 4),
(4, 8),
(4, 10),
(5, 1),
(5, 15),
(6, 6),
(6, 17),
(7, 1),
(7, 14);

-- ----------------------------------------------------------
-- Sample Swap Requests
-- ----------------------------------------------------------
INSERT INTO `swap_requests` (`id`, `sender_id`, `receiver_id`, `offered_skill_id`, `wanted_skill_id`, `status`, `message`, `created_at`) VALUES
(1, 2, 3, 2, 6, 'accepted', 'Hi Elena! I would love to learn Figma design systems, and I can teach you modern React hooks and components in return.', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(2, 4, 5, 15, 10, 'accepted', 'Hello Chloe! I am preparing for a business trip to Lyon and would love conversational French practice in exchange for public speaking tips.', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(3, 6, 7, 1, 17, 'pending', 'Hey Sarah! Want to learn Python basics while teaching me chords on acoustic guitar?', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(4, 5, 2, 19, 1, 'pending', 'Hi Alex, saw your profile! I can do a hands-on portrait photography crash course if you help me get started with Python scripts.', DATE_SUB(NOW(), INTERVAL 2 HOUR));

-- ----------------------------------------------------------
-- Sample Sessions
-- ----------------------------------------------------------
INSERT INTO `sessions` (`id`, `swap_id`, `session_date`, `session_time`, `location_or_link`, `status`, `notes`) VALUES
(1, 1, DATE_SUB(CURDATE(), INTERVAL 2 DAY), '14:00:00', 'University Library - Group Study Room 3B', 'completed', 'Great session! Covered Figma component variants and React state basics.'),
(2, 1, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '16:00:00', 'https://meet.google.com/abc-swap-xyz', 'upcoming', 'Part 2: Auto-layout mastery and API integration in React.'),
(3, 2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '18:30:00', 'Campus Cafe Central', 'completed', 'Intro to French phonetics and speech structuring.');

-- ----------------------------------------------------------
-- Sample Ratings
-- ----------------------------------------------------------
INSERT INTO `ratings` (`id`, `swap_id`, `rated_user_id`, `rated_by_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 3, 2, 5, 'Elena is an incredible design mentor! She made Figma auto-layout and design tokens so easy to understand. Highly recommended!', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 1, 2, 3, 5, 'Alex is a fantastic teacher. He demystified React and state management patiently with real code examples!', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(3, 2, 4, 5, 5, 'Tariq gave me actionable tips for my upcoming symposium presentation. Super friendly and punctual.', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(4, 2, 5, 4, 5, 'Chloe is a patient and engaging French teacher. Already feeling more confident speaking!', DATE_SUB(NOW(), INTERVAL 1 DAY));

-- ----------------------------------------------------------
-- Sample Admin Logs
-- ----------------------------------------------------------
INSERT INTO `admin_logs` (`admin_id`, `action`, `created_at`) VALUES
(1, 'System initialized with core university skills catalog.', DATE_SUB(NOW(), INTERVAL 7 DAY)),
(1, 'Approved new skills category: Photography.', DATE_SUB(NOW(), INTERVAL 6 DAY));

SET FOREIGN_KEY_CHECKS = 1;
