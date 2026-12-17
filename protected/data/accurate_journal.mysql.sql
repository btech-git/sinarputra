-- ---------------------------------------------------------------------------
-- Accurate Online journal import tables for the "sinarputra" MySQL database.
--
-- Run once against the database, e.g.
--     mysql -u root -p sinarputra < protected/data/accurate_journal.mysql.sql
-- or with Yii:  protected/yiic migrate
--
-- Safe to run again: every table uses CREATE TABLE IF NOT EXISTS.
-- ---------------------------------------------------------------------------

-- OAuth tokens / API session for Accurate (one row per configured connection).
CREATE TABLE IF NOT EXISTS `tblsp_accurate_token` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `access_token` TEXT NULL,
  `refresh_token` TEXT NULL,
  `expires_at` DATETIME NULL,
  `scope` VARCHAR(500) NULL,
  `database_id` VARCHAR(30) NULL,
  `database_alias` VARCHAR(200) NULL,
  `session_id` VARCHAR(200) NULL,
  `host` VARCHAR(200) NULL,
  `updated_datetime` DATETIME NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- One row per Accurate journal voucher ("Jurnal Umum").
CREATE TABLE IF NOT EXISTS `tblsp_accurate_journal_header` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `accurate_database_id` VARCHAR(30) NOT NULL,
  `accurate_id` BIGINT NOT NULL,
  `transaction_number` VARCHAR(60) NOT NULL,
  `transaction_date` DATE NULL,
  `description` TEXT NULL,
  `branch_name` VARCHAR(100) NULL,
  `total_debit` DECIMAL(20,2) NOT NULL DEFAULT 0,
  `total_credit` DECIMAL(20,2) NOT NULL DEFAULT 0,
  `accurate_last_update` VARCHAR(30) NULL,
  `content_hash` CHAR(32) NULL,
  `raw_json` LONGTEXT NULL,
  `imported_datetime` DATETIME NOT NULL,
  `updated_datetime` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_accurate_journal` (`accurate_database_id`, `accurate_id`),
  KEY `idx_accurate_journal_number` (`transaction_number`),
  KEY `idx_accurate_journal_date` (`transaction_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Debit / credit lines of each journal voucher.
CREATE TABLE IF NOT EXISTS `tblsp_accurate_journal_detail` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `accurate_journal_header_id` INT(11) NOT NULL,
  `line_number` INT(11) NOT NULL,
  `accurate_detail_id` BIGINT NULL,
  `account_number` VARCHAR(60) NULL,
  `account_name` VARCHAR(200) NULL,
  `amount_type` VARCHAR(10) NULL,
  `debit` DECIMAL(20,2) NOT NULL DEFAULT 0,
  `credit` DECIMAL(20,2) NOT NULL DEFAULT 0,
  `memo` TEXT NULL,
  `department_name` VARCHAR(200) NULL,
  `project_name` VARCHAR(200) NULL,
  `raw_json` TEXT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_accurate_detail_header` (`accurate_journal_header_id`),
  KEY `idx_accurate_detail_account` (`account_number`),
  CONSTRAINT `fk_accurate_detail_header` FOREIGN KEY (`accurate_journal_header_id`)
    REFERENCES `tblsp_accurate_journal_header` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- History of import runs.
CREATE TABLE IF NOT EXISTS `tblsp_accurate_import_log` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `started_datetime` DATETIME NOT NULL,
  `finished_datetime` DATETIME NULL,
  `status` VARCHAR(20) NOT NULL,
  `date_from` DATE NULL,
  `date_to` DATE NULL,
  `pages` INT(11) NOT NULL DEFAULT 0,
  `fetched` INT(11) NOT NULL DEFAULT 0,
  `inserted` INT(11) NOT NULL DEFAULT 0,
  `updated` INT(11) NOT NULL DEFAULT 0,
  `unchanged` INT(11) NOT NULL DEFAULT 0,
  `failed` INT(11) NOT NULL DEFAULT 0,
  `message` TEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
