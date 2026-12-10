-- =============================================================================
-- Update of 2026-12-10: everything since the last deploy in one file.
-- Safe to run more than once (MariaDB 10.3+: IF [NOT] EXISTS everywhere).
--
--   mysql -u USER -p DATABASE < application/sql/2026-12-10_update.sql
--
--  1. SMS token and WhatsApp device per company
--  2. Notifications (recipients, WhatsApp groups, scheduled PDF reports)
--  3. Penalty leave ("Ruhusa ya Faini")
--  4. Customer, guarantor and collateral extra details
--  5. Branch subscriptions and activation codes
--  6. Super admin two-factor login (authenticator app)
--  7. Employees: daily allowance
--  8. System access per action (admin, officers, zone managers)
--  9. Zone manager position and their branches
-- 10. Positions no longer offered
-- =============================================================================


-- 1. SMS token and WhatsApp device per company ---------------------------------
-- sms_token empty = the system default (SMS_DEFAULT_TOKEN in .env).
ALTER TABLE tbl_company
    ADD COLUMN IF NOT EXISTS sms_token TEXT NULL AFTER sms_status,
    ADD COLUMN IF NOT EXISTS wa_device_id VARCHAR(120) NULL AFTER sms_token;


-- 2. Notifications (Admin > Manage Notifications) ------------------------------
CREATE TABLE IF NOT EXISTS `tbl_notify_recipient` (
  `nr_id` int(11) NOT NULL AUTO_INCREMENT,
  `comp_id` int(11) NOT NULL,
  `blanch_id` int(11) DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `events` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`nr_id`),
  KEY `idx_nr_comp` (`comp_id`, `active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- blanch_ids: comma list of branch ids ("12,15"); NULL or '' = all branches.
-- channels: 'sms' and/or 'whatsapp'. kind: phone | group.
ALTER TABLE tbl_notify_recipient
    ADD COLUMN IF NOT EXISTS blanch_ids VARCHAR(500) NULL AFTER blanch_id,
    ADD COLUMN IF NOT EXISTS channels VARCHAR(30) NOT NULL DEFAULT 'sms' AFTER events,
    ADD COLUMN IF NOT EXISTS kind VARCHAR(10) NOT NULL DEFAULT 'phone' AFTER comp_id,
    ADD COLUMN IF NOT EXISTS wa_group VARCHAR(120) NULL AFTER phone,
    ADD COLUMN IF NOT EXISTS position_id INT NULL AFTER wa_group,
    MODIFY phone VARCHAR(20) NOT NULL DEFAULT '',
    MODIFY events VARCHAR(500) NOT NULL DEFAULT '';

UPDATE tbl_notify_recipient SET blanch_ids = blanch_id
WHERE blanch_id IS NOT NULL AND (blanch_ids IS NULL OR blanch_ids = '');

-- One row per notification/report sent (or failed).
CREATE TABLE IF NOT EXISTS tbl_notify_log (
    log_id     INT AUTO_INCREMENT PRIMARY KEY,
    comp_id    INT NOT NULL,
    nr_id      INT NOT NULL,
    report     VARCHAR(40) NOT NULL,
    sent_on    DATE NOT NULL,
    status     VARCHAR(10) NOT NULL,          -- sent | failed | empty
    detail     VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_notify_log_comp (comp_id, sent_on)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE tbl_notify_log
    ADD COLUMN IF NOT EXISTS sub_id INT NULL AFTER nr_id,
    DROP INDEX IF EXISTS uq_notify_log;

-- Each notification a recipient gets: an instant event (send_time NULL) or a
-- daily PDF report sent at send_time.
CREATE TABLE IF NOT EXISTS tbl_notify_sub (
    sub_id       INT AUTO_INCREMENT PRIMARY KEY,
    comp_id      INT NOT NULL,
    nr_id        INT NOT NULL,
    type         VARCHAR(40) NOT NULL,        -- event key or report key (rp_...)
    blanch_ids   VARCHAR(500) NULL,           -- NULL = all branches
    send_time    TIME NULL,                   -- reports only
    active       TINYINT(1) NOT NULL DEFAULT 1,
    last_sent_on DATE NULL,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_notify_sub (nr_id, type),
    KEY idx_notify_sub_comp (comp_id, active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Events of older recipients become subscriptions (skips ones already there).
INSERT IGNORE INTO tbl_notify_sub (comp_id, nr_id, type, blanch_ids, active)
SELECT r.comp_id, r.nr_id, j.type, NULLIF(r.blanch_ids, ''), 1
FROM tbl_notify_recipient r
JOIN (SELECT 'loan_application' AS type UNION SELECT 'loan_disbursed' UNION SELECT 'penalty_paid' UNION SELECT 'penalty_leave') j
  ON FIND_IN_SET(j.type, r.events);


-- 3. Penalty leave: an officer asks that a customer is not penalised on given
--    day(s); an admin approves or rejects. -------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_penalty_leave` (
  `pl_id` int(11) NOT NULL AUTO_INCREMENT,
  `comp_id` int(11) NOT NULL,
  `blanch_id` int(11) DEFAULT NULL,
  `loan_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `empl_id` int(11) DEFAULT NULL,
  `date_from` date NOT NULL,
  `date_to` date NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `decided_by` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `decided_note` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `decided_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`pl_id`),
  KEY `idx_pl_loan_dates` (`loan_id`, `status`, `date_from`, `date_to`),
  KEY `idx_pl_comp_status` (`comp_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 4. Customer, guarantor and collateral extra details --------------------------
ALTER TABLE tbl_sub_customer
    ADD COLUMN IF NOT EXISTS nick_name VARCHAR(150) NULL AFTER famous_area,
    ADD COLUMN IF NOT EXISTS business_place VARCHAR(255) NULL AFTER nick_name,
    ADD COLUMN IF NOT EXISTS id_letter_file VARCHAR(255) NULL AFTER business_place,
    ADD COLUMN IF NOT EXISTS id_card_file VARCHAR(255) NULL AFTER id_letter_file;

ALTER TABLE tbl_sponser
    ADD COLUMN IF NOT EXISTS sp_passport VARCHAR(255) NULL AFTER sp_relation;

ALTER TABLE tbl_sponser
    ADD COLUMN IF NOT EXISTS sp_nickname VARCHAR(150) NULL AFTER sp_lname,
    ADD COLUMN IF NOT EXISTS sp_id_letter VARCHAR(255) NULL AFTER sp_passport,
    ADD COLUMN IF NOT EXISTS sp_id_card VARCHAR(255) NULL AFTER sp_id_letter;

ALTER TABLE tbl_collelateral
    ADD COLUMN IF NOT EXISTS co_type VARCHAR(50) NULL AFTER co_condition,
    ADD COLUMN IF NOT EXISTS co_submitted VARCHAR(10) NULL AFTER co_type;


-- 5. Branch subscriptions (monthly fee + due date) and activation codes.
--    A branch without a row, or with enforce = 0 / due_date NULL, never locks. -
CREATE TABLE IF NOT EXISTS tbl_branch_subscription (
    blanch_id   INT NOT NULL PRIMARY KEY,
    comp_id     INT NOT NULL,
    monthly_fee DECIMAL(14,2) NOT NULL DEFAULT 0,
    due_date    DATE NULL COMMENT 'System locks the branch from this date until paid',
    enforce     TINYINT(1) NOT NULL DEFAULT 1,
    note        VARCHAR(255) NULL,
    updated_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_bs_comp (comp_id),
    KEY idx_bs_due (due_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tbl_subscription_code (
    code_id     INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    comp_id     INT NOT NULL,
    code        VARCHAR(20) NOT NULL,
    blanch_ids  VARCHAR(1000) NOT NULL COMMENT 'Comma separated branch ids',
    months      INT NOT NULL DEFAULT 1,
    amount      DECIMAL(14,2) NOT NULL DEFAULT 0,
    status      VARCHAR(12) NOT NULL DEFAULT 'pending' COMMENT 'pending | used | cancelled',
    note        VARCHAR(255) NULL,
    created_by  INT NULL,
    created_at  DATETIME NOT NULL,
    expires_at  DATETIME NULL,
    used_at     DATETIME NULL,
    used_by     VARCHAR(120) NULL,
    applied     TEXT NULL COMMENT 'JSON: branch id => [old due, new due]',
    UNIQUE KEY uq_sub_code (code),
    KEY idx_sc_comp (comp_id, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- 6. Super admin two-factor login (authenticator app / TOTP) -------------------
ALTER TABLE tbl_super_admin
    ADD COLUMN IF NOT EXISTS totp_secret VARCHAR(64) NULL,
    ADD COLUMN IF NOT EXISTS totp_enabled TINYINT(1) NOT NULL DEFAULT 0,
    ADD COLUMN IF NOT EXISTS totp_last_step BIGINT NULL COMMENT 'Last accepted 30s step, blocks code reuse',
    ADD COLUMN IF NOT EXISTS recovery_codes TEXT NULL COMMENT 'JSON list of password_hash() of unused recovery codes',
    ADD COLUMN IF NOT EXISTS last_login DATETIME NULL;


-- 7. Employees: daily allowance (Register Staff form) --------------------------
ALTER TABLE tbl_employee
    ADD COLUMN IF NOT EXISTS daily_allowance DECIMAL(14,2) NULL DEFAULT NULL AFTER salary;


-- 8. System access per action ---------------------------------------------------
-- access_limited = 1: the user may only do what tbl_admin_privillage allows.
-- Existing users keep 0 (admins: full access; officers: old privileges).
ALTER TABLE tbl_employee
    ADD COLUMN IF NOT EXISTS access_limited TINYINT(1) NOT NULL DEFAULT 0;

-- level: list of actions such as 'view,add'; 'full' = every action.
ALTER TABLE tbl_admin_privillage
    ADD COLUMN IF NOT EXISTS level VARCHAR(60) NOT NULL DEFAULT 'full';
ALTER TABLE tbl_admin_privillage
    MODIFY COLUMN level VARCHAR(60) NOT NULL DEFAULT 'full',
    ADD INDEX IF NOT EXISTS idx_admin_priv_empl (empl_id);


-- 9. Zone manager: an officer who supervises more than one branch --------------
INSERT INTO tbl_position (position, position_status)
SELECT 'ZONE MANAGER', 'open' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM tbl_position WHERE UPPER(TRIM(position)) = 'ZONE MANAGER');

CREATE TABLE IF NOT EXISTS tbl_employee_zone (
  empl_id    INT NOT NULL,
  blanch_id  INT NOT NULL,
  comp_id    INT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (empl_id, blanch_id),
  KEY idx_zone_comp (comp_id),
  KEY idx_zone_blanch (blanch_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


-- 10. Positions no longer offered. Closed, not deleted, so employees who still
--     have one keep showing in lists. -------------------------------------------
UPDATE tbl_position SET position_status = 'close'
WHERE UPPER(TRIM(position)) IN ('GENERAL MANAGER', 'HUMAN RESOURCE', 'ACCOUNTANT', 'TELLER');


-- 11. Old "Management privillage" (system_links / employee_permissions) -------
--     Admins (position 22) who were limited by the old menu links get the same
--     limits in System Access, now also enforced on the server. Pages the old
--     menu never hid (reports, expenses) stay open. Runs once per admin: after
--     it the admin has access_limited = 1 and is skipped. Does nothing when the
--     old tables do not exist.
DROP PROCEDURE IF EXISTS mig_old_link_perms;
DELIMITER $$
CREATE PROCEDURE mig_old_link_perms()
BEGIN
  IF (SELECT COUNT(*) FROM information_schema.tables
      WHERE table_schema = DATABASE()
        AND table_name IN ('system_links', 'employee_permissions')) = 2 THEN

    DROP TEMPORARY TABLE IF EXISTS tmp_link_map;
    CREATE TEMPORARY TABLE tmp_link_map (
      link_name VARCHAR(100) NOT NULL,
      pkey      VARCHAR(30)  NOT NULL,
      lvl       VARCHAR(30)  NOT NULL
    ) DEFAULT CHARSET=utf8;
    INSERT INTO tmp_link_map VALUES
      ('Register Customer',         'customer',    'add'),
      ('All customer',              'customer',    'full'),
      ('Loan Application Form',     'loan',        'view,add'),
      ('Loan Pending Approve',      'loan',        'full'),
      ('Approved Loans',            'loan',        'full'),
      ('Loan Rejected List',        'loan',        'full'),
      ('Teller Dashboard',          'teller',      'full'),
      ('Loan withdrawal List',      'teller',      'full'),
      ('Register Income',           'income',      'full'),
      ('Penalt Dashboard',          'income',      'full'),
      ('Processing Fee',            'income',      'full'),
      ('Share Holders',             'capital',     'full'),
      ('Add Capitals',              'capital',     'full'),
      ('Float',                     'capital',     'full'),
      ('Register Branch',           'branch',      'full'),
      ('Register Employee',         'employee',    'add'),
      ('All Employees',             'employee',    'full'),
      ('Via Sms',                   'comnication', 'full'),
      ('Loan Category',             'setting',     'full'),
      ('Loan Fee',                  'setting',     'full'),
      ('Penart Setting',            'setting',     'full'),
      ('Interest Formular Setting', 'setting',     'full'),
      ('Transaction Accounts',      'setting',     'full');

    DROP TEMPORARY TABLE IF EXISTS tmp_link_empl;
    CREATE TEMPORARY TABLE tmp_link_empl AS
      SELECT DISTINCT e.empl_id, e.comp_id
      FROM tbl_employee e
      JOIN employee_permissions ep ON ep.empl_id = e.empl_id
      WHERE e.position_id = 22 AND e.access_limited = 0;

    DELETE p FROM tbl_admin_privillage p
      JOIN tmp_link_empl t ON t.empl_id = p.empl_id;

    INSERT INTO tbl_admin_privillage (comp_id, empl_id, privillage, level)
      SELECT t.comp_id, t.empl_id, m.pkey,
             IF(SUM(m.lvl = 'full') > 0, 'full', GROUP_CONCAT(DISTINCT m.lvl))
      FROM tmp_link_empl t
      JOIN employee_permissions ep ON ep.empl_id = t.empl_id
      JOIN system_links l ON l.link_id = ep.link_id AND l.active = 1
      JOIN tmp_link_map m
        ON CONVERT(TRIM(l.link_name) USING utf8) = CONVERT(m.link_name USING utf8)
      GROUP BY t.empl_id, t.comp_id, m.pkey;

    INSERT INTO tbl_admin_privillage (comp_id, empl_id, privillage, level)
      SELECT t.comp_id, t.empl_id, k.pkey, 'full'
      FROM tmp_link_empl t
      JOIN (SELECT 'report' AS pkey UNION ALL SELECT 'expenses') k;

    UPDATE tbl_employee e
      JOIN tmp_link_empl t ON t.empl_id = e.empl_id
      SET e.access_limited = 1;

    DROP TEMPORARY TABLE IF EXISTS tmp_link_map;
    DROP TEMPORARY TABLE IF EXISTS tmp_link_empl;
  END IF;
END$$
DELIMITER ;
CALL mig_old_link_perms();
DROP PROCEDURE IF EXISTS mig_old_link_perms;


-- 12. Penalty settings (admin/penart_setting). Defaults = how the system already
--     worked: one penalty for the whole company, charged even when the customer
--     paid part of the instalment, payments not forced to clear penalties first,
--     payment SMS without the penalty line. ----------------------------------------
ALTER TABLE tbl_penat
    ADD COLUMN IF NOT EXISTS penalty_mode   VARCHAR(10) NOT NULL DEFAULT 'general' COMMENT 'general | product',
    ADD COLUMN IF NOT EXISTS charge_partial TINYINT(1)  NOT NULL DEFAULT 1 COMMENT 'charge when less than the instalment was paid',
    ADD COLUMN IF NOT EXISTS penalty_first  TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'owed penalty must be paid before a repayment',
    ADD COLUMN IF NOT EXISTS sms_penalty    TINYINT(1)  NOT NULL DEFAULT 0 COMMENT 'payment SMS mentions the penalty owed';

-- Penalty of each loan product (used when penalty_mode = 'product'; NULL = the
-- company's general penalty).
ALTER TABLE tbl_loan_category
    ADD COLUMN IF NOT EXISTS penalty_type  VARCHAR(20)   NULL COMMENT 'PERCENTAGE VALUE | MONEY VALUE',
    ADD COLUMN IF NOT EXISTS penalty_value DECIMAL(14,2) NULL;
