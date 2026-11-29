-- Jalankan sekali pada database Co-Labora yang sudah memiliki skema dasar.
-- Backup database terlebih dahulu; jangan jalankan pada database kosong.

CREATE TABLE `company_logos` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `image_blob` MEDIUMBLOB NOT NULL,
    `mime_type` VARCHAR(20) NOT NULL,
    `created_by` INT UNSIGNED NOT NULL,
    `created_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
