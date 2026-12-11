-- Allow a customer to have more than one guarantor (tbl_sponser).
-- Drops the unique index on customer_id (if present) and keeps a normal
-- index for lookups. Safe to run more than once.

SET @u := (SELECT COUNT(1) FROM information_schema.statistics
           WHERE table_schema = DATABASE() AND table_name = 'tbl_sponser'
             AND index_name = 'uniq_tbl_sponser_customer_id');
SET @sql := IF(@u > 0, 'ALTER TABLE tbl_sponser DROP INDEX uniq_tbl_sponser_customer_id', 'SELECT "unique index already dropped"');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @i := (SELECT COUNT(1) FROM information_schema.statistics
           WHERE table_schema = DATABASE() AND table_name = 'tbl_sponser'
             AND index_name = 'idx_tbl_sponser_customer_id');
SET @sql := IF(@i = 0, 'ALTER TABLE tbl_sponser ADD INDEX idx_tbl_sponser_customer_id (customer_id)', 'SELECT "idx_tbl_sponser_customer_id already exists"');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
