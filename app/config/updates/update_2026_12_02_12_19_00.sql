-- Timezone option: add the half / three-quarter hour zones (e.g. GMT+05:30 India). Safe to run more than once.
UPDATE `lbs_options` SET
  `value` = REPLACE(`value`, '|18000|21600|', '|18000|19800|21600|'),
  `label` = REPLACE(`label`, '|GMT+05:00|GMT+06:00|', '|GMT+05:00|GMT+05:30|GMT+06:00|')
WHERE `key` = 'o_timezone' AND `value` NOT LIKE '%|19800|%';
