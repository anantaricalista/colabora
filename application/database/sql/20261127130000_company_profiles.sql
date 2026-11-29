-- Jalankan sekali pada database Co-Labora yang sudah memiliki skema dasar.
-- Backup database dan hentikan akses aplikasi terlebih dahulu.

CREATE TABLE `media` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `file_blob` LONGBLOB NOT NULL,
    `mime_type` VARCHAR(100) NOT NULL,
    `is_encrypted` TINYINT(1) NOT NULL DEFAULT 0,
    `created_by` INT UNSIGNED NOT NULL,
    `created_at` DATETIME NOT NULL,
    `legacy_attendance_id` BIGINT UNSIGNED NULL,
    `legacy_attendance_action` VARCHAR(16) NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `media_legacy_attendance_unique` (`legacy_attendance_id`, `legacy_attendance_action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `attendance_records`
    ADD COLUMN `check_in_photo_media_id` BIGINT UNSIGNED NULL,
    ADD COLUMN `check_out_photo_media_id` BIGINT UNSIGNED NULL;

INSERT INTO `media` (`file_blob`, `mime_type`, `is_encrypted`, `created_by`, `created_at`, `legacy_attendance_id`, `legacy_attendance_action`)
SELECT `check_in_photo_blob`, 'image/jpeg', 1, `user_id`,
       COALESCE(`check_in_consent_at`, `created_at`), `id`, 'check_in'
FROM `attendance_records`
WHERE `check_in_photo_blob` IS NOT NULL;

INSERT INTO `media` (`file_blob`, `mime_type`, `is_encrypted`, `created_by`, `created_at`, `legacy_attendance_id`, `legacy_attendance_action`)
SELECT `check_out_photo_blob`, 'image/jpeg', 1, `user_id`,
       COALESCE(`check_out_consent_at`, `created_at`), `id`, 'check_out'
FROM `attendance_records`
WHERE `check_out_photo_blob` IS NOT NULL;

UPDATE `attendance_records` AS a
INNER JOIN `media` AS m ON m.`legacy_attendance_id` = a.`id` AND m.`legacy_attendance_action` = 'check_in'
SET a.`check_in_photo_media_id` = m.`id`;

UPDATE `attendance_records` AS a
INNER JOIN `media` AS m ON m.`legacy_attendance_id` = a.`id` AND m.`legacy_attendance_action` = 'check_out'
SET a.`check_out_photo_media_id` = m.`id`;

CREATE TABLE `company_profiles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(150) NOT NULL,
    `address` TEXT NULL,
    `phone` VARCHAR(50) NULL,
    `email` VARCHAR(190) NULL,
    `logo_id` BIGINT UNSIGNED NULL,
    `created_by` INT UNSIGNED NOT NULL,
    `created_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
