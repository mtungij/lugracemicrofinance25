-- Duplicate employees: check, then merge one into the other.
--
-- STEP 1 (read-only, changes nothing). Edit the name below, then run:
--   mysql -u USER -p DB < application/sql/tools/merge_employee.sql
-- It shows every employee whose username or name matches, and how many
-- records (customers, loans, deposits, ...) each one owns.
--
-- STEP 2 (changes data). Pick the employee to KEEP and the one to REMOVE,
-- then run, e.g.:
--   mysql -u USER -p DB -e "CALL merge_employee(8, 27)"
-- Every record of 27 moves to 8, 27's permissions/zone rows are removed
-- (8 keeps its own), and employee 27 is deleted. All in one transaction.
-- Both employees must belong to the same company. Take a backup first.

SET @find = 'grolia';

DROP PROCEDURE IF EXISTS check_employee_refs;
DROP PROCEDURE IF EXISTS merge_employee;
DELIMITER $$

CREATE PROCEDURE check_employee_refs(IN p_find VARCHAR(100))
BEGIN
    DECLARE done INT DEFAULT 0;
    DECLARE t VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE cur CURSOR FOR
        SELECT table_name FROM information_schema.columns
        WHERE table_schema = DATABASE() AND column_name = 'empl_id' AND table_name <> 'tbl_employee'
        ORDER BY table_name;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

    DROP TEMPORARY TABLE IF EXISTS tmp_dup;
    CREATE TEMPORARY TABLE tmp_dup AS
        SELECT e.empl_id, e.comp_id, e.empl_name, e.username, e.empl_no, b.blanch_name,
               p.position, e.salary, e.empl_status, e.empl_day
        FROM tbl_employee e
        LEFT JOIN tbl_blanch b ON b.blanch_id = e.blanch_id
        LEFT JOIN tbl_position p ON p.position_id = e.position_id
        -- Compare in one collation: tables and this procedure may use different ones.
        WHERE CONVERT(e.username USING utf8mb4) COLLATE utf8mb4_unicode_ci = CONVERT(p_find USING utf8mb4) COLLATE utf8mb4_unicode_ci
           OR CONVERT(e.empl_name USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE CONCAT('%', CONVERT(p_find USING utf8mb4) COLLATE utf8mb4_unicode_ci, '%');
    SELECT * FROM tmp_dup ORDER BY empl_id;

    DROP TEMPORARY TABLE IF EXISTS tmp_refs;
    CREATE TEMPORARY TABLE tmp_refs (tbl VARCHAR(64), empl_id INT, records INT);
    OPEN cur;
    rd: LOOP
        FETCH cur INTO t;
        IF done THEN LEAVE rd; END IF;
        SET @q = CONCAT('INSERT INTO tmp_refs SELECT ''', t, ''', empl_id, COUNT(*) FROM `', t,
                        '` WHERE empl_id IN (SELECT empl_id FROM tmp_dup) GROUP BY empl_id');
        PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;
    END LOOP;
    CLOSE cur;
    SELECT tbl AS `table`, empl_id, records FROM tmp_refs ORDER BY tbl, empl_id;
END$$

CREATE PROCEDURE merge_employee(IN p_keep INT, IN p_drop INT)
BEGIN
    DECLARE done INT DEFAULT 0;
    DECLARE t VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    DECLARE cur CURSOR FOR
        SELECT table_name FROM information_schema.columns
        WHERE table_schema = DATABASE() AND column_name = 'empl_id' AND table_name <> 'tbl_employee'
        ORDER BY table_name;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;

    IF p_keep = p_drop
       OR (SELECT COUNT(*) FROM tbl_employee WHERE empl_id IN (p_keep, p_drop)) <> 2
       OR (SELECT COUNT(DISTINCT comp_id) FROM tbl_employee WHERE empl_id IN (p_keep, p_drop)) <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Need two different employees of the same company';
    END IF;

    START TRANSACTION;
    OPEN cur;
    rd: LOOP
        FETCH cur INTO t;
        IF done THEN LEAVE rd; END IF;
        IF t IN (_utf8mb4'tbl_admin_privillage' COLLATE utf8mb4_unicode_ci, _utf8mb4'tbl_empl_priv' COLLATE utf8mb4_unicode_ci,
                 _utf8mb4'tbl_privellage' COLLATE utf8mb4_unicode_ci, _utf8mb4'tbl_employee_zone' COLLATE utf8mb4_unicode_ci,
                 _utf8mb4'employee_permissions' COLLATE utf8mb4_unicode_ci) THEN
            -- Access settings: the kept employee keeps its own.
            SET @q = CONCAT('DELETE FROM `', t, '` WHERE empl_id = ', p_drop);
        ELSE
            SET @q = CONCAT('UPDATE `', t, '` SET empl_id = ', p_keep, ' WHERE empl_id = ', p_drop);
        END IF;
        PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;
    END LOOP;
    CLOSE cur;
    DELETE FROM tbl_employee WHERE empl_id = p_drop;
    COMMIT;

    SELECT CONCAT('Employee ', p_drop, ' merged into ', p_keep) AS result;
END$$

DELIMITER ;

CALL check_employee_refs(@find);
