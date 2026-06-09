-- Run this once if upgrading from an older version (before campaign image upload feature)
ALTER TABLE campaigns
  ADD COLUMN IF NOT EXISTS image VARCHAR(255) DEFAULT NULL AFTER intro;
