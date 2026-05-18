-- Ensure one guarantor row per customer in tbl_sponser.
-- 1) Remove existing duplicates, keeping the latest row (highest sp_id).
-- 2) Add a unique index on customer_id if it does not already exist.

DELETE s_old
FROM tbl_sponser s_old
JOIN tbl_sponser s_new
  ON s_old.customer_id = s_new.customer_id
 AND s_old.sp_id < s_new.sp_id;

SET @index_exists := (
  SELECT COUNT(1)
  FROM information_schema.statistics
  WHERE table_schema = DATABASE()
    AND table_name = 'tbl_sponser'
    AND index_name = 'uniq_tbl_sponser_customer_id'
);

SET @sql := IF(
  @index_exists = 0,
  'ALTER TABLE tbl_sponser ADD UNIQUE KEY uniq_tbl_sponser_customer_id (customer_id)',
  'SELECT "uniq_tbl_sponser_customer_id already exists"'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
