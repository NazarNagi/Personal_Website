-- -----------------------------------------------------
-- Schema pw_db_sys
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `pw_db_sys` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ;
USE `pw_db_sys` ;

-- -----------------------------------------------------
-- Table `pw_db_sys`.`User`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db_sys`.`User` (
  `user_id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(45) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `user_role` ENUM('user', 'admin') NOT NULL DEFAULT 'user',
  `user_status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP(),
  `deleted_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE INDEX `username_UNIQUE` (`username` ASC) VISIBLE,
  UNIQUE INDEX `email_UNIQUE` (`email` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table `pw_db_sys`.`SiteSettings`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db_sys`.`SiteSettings` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(50) NOT NULL,
  `setting_value` TEXT NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `setting_key_UNIQUE` (`setting_key` ASC) VISIBLE)
ENGINE = InnoDB;

-- -----------------------------------------------------
-- Table `pw_db_sys`.`HomePage`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db_sys`.`HomePage` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_HomePage_user1_idx` (`user_id` ASC) VISIBLE,
  CONSTRAINT `fk_HomePage_user1`
    FOREIGN KEY (`user_id`)
    REFERENCES `pw_db_sys`.`User` (`user_id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB;

-- -----------------------------------------------------
-- Table `pw_db_sys`.`PageSection`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db_sys`.`PageSection` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `HomePage_Id` INT(11) NOT NULL,
  `link` VARCHAR(100) NULL,
  `name` VARCHAR(100) NULL,
  `content` LONGTEXT NULL,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  `display_order` INT(11) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP(),
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP() ON UPDATE CURRENT_TIMESTAMP(),
  PRIMARY KEY (`id`),
  INDEX `fk_PageSection_HomePage1_idx` (`HomePage_Id` ASC) VISIBLE,
  CONSTRAINT `fk_PageSection_HomePage1`
    FOREIGN KEY (`HomePage_Id`)
    REFERENCES `pw_db_sys`.`HomePage` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB;

-- -----------------------------------------------------
-- Table `pw_db_sys`.`Navbar`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db_sys`.`Navbar` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `HomePage_Id` INT(11) NOT NULL,
  `PageSection_id` INT(11) NOT NULL,
  `display_order` INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  INDEX `fk_Navbar_HomePage1_idx` (`HomePage_Id` ASC) VISIBLE,
  INDEX `fk_Navbar_PageSection1_idx` (`PageSection_id` ASC) VISIBLE,
  CONSTRAINT `fk_Navbar_HomePage1`
    FOREIGN KEY (`HomePage_Id`)
    REFERENCES `pw_db_sys`.`HomePage` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_Navbar_PageSection1`
    FOREIGN KEY (`PageSection_id`)
    REFERENCES `pw_db_sys`.`PageSection` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB;

-- -----------------------------------------------------
-- Table `pw_db_sys`.`ContactMessages`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `pw_db_sys`.`ContactMessages` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `HomePage_Id` INT(11) NOT NULL,
  `sender_name` VARCHAR(100) NOT NULL,
  `sender_email` VARCHAR(255) NOT NULL,
  `subject` VARCHAR(255) NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP(),
  PRIMARY KEY (`id`),
  INDEX `fk_ContactMessages_HomePage1_idx` (`HomePage_Id` ASC) VISIBLE,
  CONSTRAINT `fk_ContactMessages_HomePage1`
    FOREIGN KEY (`HomePage_Id`)
    REFERENCES `pw_db_sys`.`HomePage` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE)
ENGINE = InnoDB;
