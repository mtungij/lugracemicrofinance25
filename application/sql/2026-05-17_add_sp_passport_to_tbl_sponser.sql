-- Add passport photo path column for sponsor/guarantor records.
-- Safe to run multiple times.

SET @column_exists := (
  SELECT COUNT(1)
  FROM information_schema.columns
  WHERE table_schema = DATABASE()
    AND table_name = 'tbl_sponser'
    AND column_name = 'sp_passport'
);

SET @sql := IF(
  @column_exists = 0,
  'ALTER TABLE tbl_sponser ADD COLUMN sp_passport VARCHAR(255) NULL AFTER sp_relation',
  'SELECT "sp_passport already exists"'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
