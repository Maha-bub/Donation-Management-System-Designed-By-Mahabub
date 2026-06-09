-- ============================================================
-- db-patch.sql — Run this in phpMyAdmin if DB already exists
-- ============================================================
USE esho_desh_gori;

ALTER TABLE campaigns
  ADD COLUMN IF NOT EXISTS sort_order  INT DEFAULT 0,
  ADD COLUMN IF NOT EXISTS image       VARCHAR(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS donor_count INT UNSIGNED DEFAULT 0,
  ADD COLUMN IF NOT EXISTS description TEXT NULL,
  ADD COLUMN IF NOT EXISTS updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

ALTER TABLE users
  ADD COLUMN IF NOT EXISTS status      ENUM('active','inactive','banned') DEFAULT 'active',
  ADD COLUMN IF NOT EXISTS last_login  TIMESTAMP NULL DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS login_count INT UNSIGNED DEFAULT 0,
  ADD COLUMN IF NOT EXISTS updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

ALTER TABLE admins
  ADD COLUMN IF NOT EXISTS last_login  TIMESTAMP NULL DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS login_count INT UNSIGNED DEFAULT 0,
  ADD COLUMN IF NOT EXISTS is_active   TINYINT(1) DEFAULT 1,
  ADD COLUMN IF NOT EXISTS updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

ALTER TABLE donations
  ADD COLUMN IF NOT EXISTS payment_method VARCHAR(50)  DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS transaction_id VARCHAR(120) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS notes          TEXT         DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS updated_at     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

ALTER TABLE contact_messages
  ADD COLUMN IF NOT EXISTS replied_at TIMESTAMP NULL DEFAULT NULL;

-- Reset admin password to: Admin@1234
DELETE FROM admins WHERE email='mdmahabubulalam0511@gmail.com';
INSERT INTO admins (name, email, password, role) VALUES (
  'Mahabubul Alam',
  'mdmahabubulalam0511@gmail.com',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'super_admin'
);

SELECT 'Patch applied! Admin password is: Admin@1234' AS result;
