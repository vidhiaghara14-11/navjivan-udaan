-- Navjivan Udaan: safe Volunteer table patch
-- Select the correct database: navjivan_udaan (NO SPACE) before running this file.
-- This script adds the message column only if the volunteers table exists and the column is missing.

SET @volunteers_table_exists = (
  SELECT COUNT(*) FROM information_schema.TABLES
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'volunteers'
);
SET @message_column_exists = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'volunteers' AND COLUMN_NAME = 'message'
);
SET @volunteer_sql = IF(
  @volunteers_table_exists = 0,
  'SELECT 'volunteers table not found; import the main navjivan_udaan.sql file into the correct database first' AS result',
  IF(
    @message_column_exists = 0,
    'ALTER TABLE volunteers ADD COLUMN message TEXT AFTER address',
    'SELECT 'message column already exists; no change needed' AS result'
  )
);
PREPARE volunteer_stmt FROM @volunteer_sql;
EXECUTE volunteer_stmt;
DEALLOCATE PREPARE volunteer_stmt;
