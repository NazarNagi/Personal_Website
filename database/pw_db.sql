-- Personal_Website Hardened Schema

CREATE SCHEMA IF NOT EXISTS `pw_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pw_db`;

-- -----------------------------------------------------
-- Migration Safety For Existing Databases
-- -----------------------------------------------------
ALTER TABLE `pw_db`.`user`
  ADD COLUMN IF NOT EXISTS `user_status` TINYINT(1) NOT NULL DEFAULT 0;

ALTER TABLE `pw_db`.`media`
  ADD COLUMN IF NOT EXISTS `media_status` TINYINT(1) NOT NULL DEFAULT 0;

ALTER TABLE `pw_db`.`blog`
  ADD COLUMN IF NOT EXISTS `blog_status` TINYINT(1) NOT NULL DEFAULT 0;

ALTER TABLE `pw_db`.`certification`
  ADD COLUMN IF NOT EXISTS `certification_status` TINYINT(1) NOT NULL DEFAULT 0;

ALTER TABLE `pw_db`.`lecture`
  ADD COLUMN IF NOT EXISTS `lecture_status` TINYINT(1) NOT NULL DEFAULT 0;

ALTER TABLE `pw_db`.`post`
  ADD COLUMN IF NOT EXISTS `post_status` TINYINT(1) NOT NULL DEFAULT 0;

ALTER TABLE `pw_db`.`project`
  ADD COLUMN IF NOT EXISTS `project_status` TINYINT(1) NOT NULL DEFAULT 0;

-- -----------------------------------------------------
-- Table `pw_db`.`user`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`user` (
  `user_id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(45) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `user_role` ENUM('user','admin') NOT NULL DEFAULT 'user',
  `user_status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE INDEX `username_UNIQUE` (`username` ASC),
  UNIQUE INDEX `email_UNIQUE` (`email` ASC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`media`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`media` (
  `media_id` INT NOT NULL AUTO_INCREMENT,
  `file_url` VARCHAR(512) NOT NULL,
  `file_name` VARCHAR(150) NOT NULL,
  `media_type` VARCHAR(45) NOT NULL,
  `file_size_bytes` INT UNSIGNED NOT NULL,
  `media_status` TINYINT(1) NOT NULL DEFAULT 1,
  `uploaded_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`media_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`blog`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`blog` (
  `blog_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NULL,
  `blog_status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`blog_id`),
  INDEX `fk_Blog_User_idx` (`user_id` ASC),
  CONSTRAINT `fk_Blog_User`
    FOREIGN KEY (`user_id`)
    REFERENCES `pw_db`.`user` (`user_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`certification`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`certification` (
  `cert_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `issuing_organization` VARCHAR(150) NOT NULL,
  `issue_date` DATE NOT NULL,
  `expiration_date` DATE NULL,
  `cert_url` VARCHAR(512) NULL,
  `certification_status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`cert_id`),
  INDEX `fk_Certification_User_idx` (`user_id` ASC),
  CONSTRAINT `fk_Certification_User`
    FOREIGN KEY (`user_id`)
    REFERENCES `pw_db`.`user` (`user_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`course`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`course` (
  `course_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT NULL,
  `status` ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`course_id`),
  INDEX `fk_Course_User_idx` (`user_id` ASC),
  CONSTRAINT `fk_Course_User`
    FOREIGN KEY (`user_id`)
    REFERENCES `pw_db`.`user` (`user_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`lecture`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`lecture` (
  `lecture_id` INT NOT NULL AUTO_INCREMENT,
  `course_id` INT NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `content` TEXT NULL,
  `order_index` INT NOT NULL DEFAULT 0,
  `lecture_status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`lecture_id`),
  INDEX `fk_Lecture_Course_idx` (`course_id` ASC),
  UNIQUE INDEX `uq_lecture_course_order` (`course_id` ASC, `order_index` ASC),
  CONSTRAINT `fk_Lecture_Course`
    FOREIGN KEY (`course_id`)
    REFERENCES `pw_db`.`course` (`course_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`post`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`post` (
  `post_id` INT NOT NULL AUTO_INCREMENT,
  `blog_id` INT NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `publish_state` ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
  `post_status` TINYINT(1) NOT NULL DEFAULT 1,
  `published_at` DATETIME NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`post_id`),
  UNIQUE INDEX `slug_UNIQUE` (`slug` ASC),
  INDEX `fk_Post_Blog_idx` (`blog_id` ASC),
  CONSTRAINT `fk_Post_Blog`
    FOREIGN KEY (`blog_id`)
    REFERENCES `pw_db`.`blog` (`blog_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`project`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`project` (
  `project_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT NULL,
  `repository_url` VARCHAR(512) NULL,
  `live_url` VARCHAR(512) NULL,
  `start_date` DATE NULL,
  `end_date` DATE NULL,
  `project_status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` DATETIME NULL,
  PRIMARY KEY (`project_id`),
  INDEX `fk_Project_User_idx` (`user_id` ASC),
  CONSTRAINT `fk_Project_User`
    FOREIGN KEY (`user_id`)
    REFERENCES `pw_db`.`user` (`user_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`entity_media`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`entity_media` (
  `media_id` INT NOT NULL,
  `entity_id` INT NOT NULL,
  `entity_type` VARCHAR(45) NOT NULL,
  `role` VARCHAR(45) NULL,
  `attached_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`media_id`, `entity_id`, `entity_type`),
  INDEX `fk_EntityMedia_Media_idx` (`media_id` ASC),
  CONSTRAINT `fk_EntityMedia_Media`
    FOREIGN KEY (`media_id`)
    REFERENCES `pw_db`.`media` (`media_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`post_project_mention`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`post_project_mention` (
  `post_id` INT NOT NULL,
  `project_id` INT NOT NULL,
  `mention_context` VARCHAR(45) NULL,
  `mentioned_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`post_id`, `project_id`),
  INDEX `fk_PostProjectMention_Post_idx` (`post_id` ASC),
  INDEX `fk_PostProjectMention_Project_idx` (`project_id` ASC),
  CONSTRAINT `fk_PostProjectMention_Post`
    FOREIGN KEY (`post_id`)
    REFERENCES `pw_db`.`post` (`post_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_PostProjectMention_Project`
    FOREIGN KEY (`project_id`)
    REFERENCES `pw_db`.`project` (`project_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`Profile`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`Profile` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `title` VARCHAR(150) NULL,
  `about_info` TEXT NULL,
  `contact_email` VARCHAR(255) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `user_id_UNIQUE` (`user_id` ASC),
  CONSTRAINT `fk_Profile_User`
    FOREIGN KEY (`user_id`)
    REFERENCES `pw_db`.`user` (`user_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`ContactMessage`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`ContactMessage` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `sender_name` VARCHAR(100) NOT NULL,
  `sender_email` VARCHAR(255) NOT NULL,
  `subject` VARCHAR(255) NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `fk_ContactMessage_User_idx` (`user_id` ASC),
  CONSTRAINT `fk_ContactMessage_User`
    FOREIGN KEY (`user_id`)
    REFERENCES `pw_db`.`user` (`user_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`certification_media`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`certification_media` (
  `cert_id` INT NOT NULL,
  `media_id` INT NOT NULL,
  `attached_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`cert_id`, `media_id`),
  CONSTRAINT `fk_CertMedia_Cert` FOREIGN KEY (`cert_id`) REFERENCES `pw_db`.`certification` (`cert_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_CertMedia_Media` FOREIGN KEY (`media_id`) REFERENCES `pw_db`.`media` (`media_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`course_media`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`course_media` (
  `course_id` INT NOT NULL,
  `media_id` INT NOT NULL,
  `is_thumbnail` TINYINT(1) NOT NULL DEFAULT 0,
  `attached_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`course_id`, `media_id`),
  CONSTRAINT `fk_CourseMedia_Course` FOREIGN KEY (`course_id`) REFERENCES `pw_db`.`course` (`course_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_CourseMedia_Media` FOREIGN KEY (`media_id`) REFERENCES `pw_db`.`media` (`media_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`lecture_media`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`lecture_media` (
  `lecture_id` INT NOT NULL,
  `media_id` INT NOT NULL,
  `media_role` VARCHAR(45) NULL,
  `attached_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`lecture_id`, `media_id`),
  CONSTRAINT `fk_LectureMedia_Lecture` FOREIGN KEY (`lecture_id`) REFERENCES `pw_db`.`lecture` (`lecture_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_LectureMedia_Media` FOREIGN KEY (`media_id`) REFERENCES `pw_db`.`media` (`media_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db`.`post_media`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db`.`post_media` (
  `post_id` INT NOT NULL,
  `media_id` INT NOT NULL,
  `is_featured_image` TINYINT(1) NOT NULL DEFAULT 0,
  `attached_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`post_id`, `media_id`),
  CONSTRAINT `fk_PostMedia_Post` FOREIGN KEY (`post_id`) REFERENCES `pw_db`.`post` (`post_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_PostMedia_Media` FOREIGN KEY (`media_id`) REFERENCES `pw_db`.`media` (`media_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
