-- Vouchers (promo codes): tables, enquiry columns and labels. Label texts can be changed in the admin under Options > Labels (every language).
START TRANSACTION;
CREATE TABLE IF NOT EXISTS `lbs_vouchers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `type` enum('percent','amount') NOT NULL DEFAULT 'percent',
  `discount` decimal(9,2) unsigned NOT NULL DEFAULT '0.00',
  `valid` enum('fixed','period','recurring') NOT NULL DEFAULT 'period',
  `date_from` date DEFAULT NULL,
  `date_to` date DEFAULT NULL,
  `time_from` time DEFAULT NULL,
  `time_to` time DEFAULT NULL,
  `every` enum('sunday','monday','tuesday','wednesday','thursday','friday','saturday') DEFAULT NULL,
  `status` enum('T','F') NOT NULL DEFAULT 'T',
  `created` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `lbs_vouchers_fleets` (
  `voucher_id` int(10) unsigned NOT NULL,
  `fleet_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`voucher_id`,`fleet_id`),
  KEY `fleet_id` (`fleet_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `lbs_voucher_usage` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `voucher_id` int(10) unsigned DEFAULT NULL,
  `booking_id` int(10) unsigned DEFAULT NULL,
  `voucher_code` varchar(50) DEFAULT NULL,
  `discount_type` varchar(20) DEFAULT NULL,
  `discount_value` decimal(9,2) DEFAULT NULL,
  `discount_amount` decimal(9,2) DEFAULT NULL,
  `subtotal_before` decimal(9,2) DEFAULT NULL,
  `currency` varchar(10) DEFAULT NULL,
  `client_email` varchar(255) DEFAULT NULL,
  `ip` varchar(255) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `voucher_id` (`voucher_id`),
  KEY `booking_id` (`booking_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
ALTER TABLE `lbs_bookings` ADD COLUMN `voucher_id` int(10) unsigned DEFAULT NULL, ADD COLUMN `voucher_code` varchar(50) DEFAULT NULL, ADD COLUMN `discount` decimal(9,2) unsigned NOT NULL DEFAULT '0.00', ADD KEY `voucher_id` (`voucher_id`);

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_label', 'frontend', 'Label / Voucher field label', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_label');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_placeholder', 'frontend', 'Label / Voucher field placeholder', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_placeholder');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_title', 'frontend', 'Label / Voucher box title (Theme 11)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_title');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_subtitle', 'frontend', 'Label / Voucher box subtitle (Theme 11)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_subtitle');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_apply', 'frontend', 'Button / Apply voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_apply');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_remove', 'frontend', 'Button / Remove voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_remove');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_discount', 'frontend', 'Label / Discount row', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_discount');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_applied', 'frontend', 'Message / Voucher applied', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_applied');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_saved', 'frontend', 'Message / You save (use %s for the amount)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_saved');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_code', 'frontend', 'Label / Voucher code (enquiry summary)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_code');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_empty', 'frontend', 'Error / Voucher code is empty', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_err_empty');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_invalid', 'frontend', 'Error / Voucher code has invalid characters', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_err_invalid');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_notfound', 'frontend', 'Error / Voucher not found', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_err_notfound');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_expired', 'frontend', 'Error / Voucher expired or not valid at the pick-up date and time', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_err_expired');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_fleet', 'frontend', 'Error / Voucher not valid for the selected limo', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_err_fleet');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_date', 'frontend', 'Error / Pick-up date or time missing', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_err_date');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'front_voucher_err_unapplied', 'frontend', 'Error / Voucher typed but not applied', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_voucher_err_unapplied');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'menuVouchers', 'backend', 'Menu / Vouchers', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='menuVouchers');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'infoVouchersTitle', 'backend', 'Infobox / Vouchers', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='infoVouchersTitle');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'infoVouchersDesc', 'backend', 'Infobox / Vouchers', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='infoVouchersDesc');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'infoAddVoucherTitle', 'backend', 'Infobox / Add voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='infoAddVoucherTitle');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'infoAddVoucherDesc', 'backend', 'Infobox / Add voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='infoAddVoucherDesc');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'infoUpdateVoucherTitle', 'backend', 'Infobox / Update voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='infoUpdateVoucherTitle');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'infoUpdateVoucherDesc', 'backend', 'Infobox / Update voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='infoUpdateVoucherDesc');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'btnAddVoucher', 'backend', 'Button / + Add voucher', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='btnAddVoucher');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherCode', 'backend', 'Label / Voucher code', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherCode');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherGenerate', 'backend', 'Button / Generate code', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherGenerate');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherType', 'backend', 'Label / Discount type', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherType');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherTypePercent', 'backend', 'Label / Percentage', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherTypePercent');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherTypeAmount', 'backend', 'Label / Fixed amount', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherTypeAmount');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherDiscount', 'backend', 'Label / Discount', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherDiscount');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherValid', 'backend', 'Label / Valid', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherValid');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherValidFixed', 'backend', 'Label / Fixed date', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherValidFixed');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherValidPeriod', 'backend', 'Label / Date period', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherValidPeriod');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherValidRecurring', 'backend', 'Label / Recurring (weekly)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherValidRecurring');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherEvery', 'backend', 'Label / Every (weekday)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherEvery');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherDate', 'backend', 'Label / Date', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherDate');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherDateFrom', 'backend', 'Label / Date from', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherDateFrom');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherDateTo', 'backend', 'Label / Date to', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherDateTo');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherTimeFrom', 'backend', 'Label / Time from', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherTimeFrom');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherTimeTo', 'backend', 'Label / Time to', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherTimeTo');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherFleets', 'backend', 'Label / Limos', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherFleets');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherAllFleets', 'backend', 'Label / All limos', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherAllFleets');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherUsed', 'backend', 'Label / Times used', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherUsed');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherCodeExists', 'backend', 'Error / Voucher code exists', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherCodeExists');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherDateRange', 'backend', 'Error / End is not after start', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherDateRange');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblVoucherPercentMax', 'backend', 'Error / Percentage above 100', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherPercentMax');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblBookingVoucher', 'backend', 'Label / Voucher code (enquiry)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblBookingVoucher');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'lblBookingDiscount', 'backend', 'Label / Discount (enquiry)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblBookingDiscount');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'error_titles_ARRAY_AV01', 'arrays', 'error_titles_ARRAY_AV01', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='error_titles_ARRAY_AV01');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'error_bodies_ARRAY_AV01', 'arrays', 'error_bodies_ARRAY_AV01', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='error_bodies_ARRAY_AV01');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'error_titles_ARRAY_AV02', 'arrays', 'error_titles_ARRAY_AV02', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='error_titles_ARRAY_AV02');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'error_bodies_ARRAY_AV02', 'arrays', 'error_bodies_ARRAY_AV02', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='error_bodies_ARRAY_AV02');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'error_titles_ARRAY_AV05', 'arrays', 'error_titles_ARRAY_AV05', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='error_titles_ARRAY_AV05');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'error_bodies_ARRAY_AV05', 'arrays', 'error_bodies_ARRAY_AV05', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='error_bodies_ARRAY_AV05');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'error_titles_ARRAY_AV06', 'arrays', 'error_titles_ARRAY_AV06', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='error_titles_ARRAY_AV06');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'error_bodies_ARRAY_AV06', 'arrays', 'error_bodies_ARRAY_AV06', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='error_bodies_ARRAY_AV06');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'error_titles_ARRAY_AV08', 'arrays', 'error_titles_ARRAY_AV08', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='error_titles_ARRAY_AV08');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`) SELECT 'error_bodies_ARRAY_AV08', 'arrays', 'error_bodies_ARRAY_AV08', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='error_bodies_ARRAY_AV08');

INSERT INTO `lbs_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', x.`content`, 'script' FROM `lbs_fields` f
JOIN (
 SELECT 'front_voucher_label' AS `k`, 'Promo code / Voucher' AS `content`
 UNION ALL
 SELECT 'front_voucher_placeholder' AS `k`, 'Enter your code' AS `content`
 UNION ALL
 SELECT 'front_voucher_title' AS `k`, 'Have a promo code?' AS `content`
 UNION ALL
 SELECT 'front_voucher_subtitle' AS `k`, 'Enter it to get a discount' AS `content`
 UNION ALL
 SELECT 'front_voucher_apply' AS `k`, 'Apply' AS `content`
 UNION ALL
 SELECT 'front_voucher_remove' AS `k`, 'Remove voucher' AS `content`
 UNION ALL
 SELECT 'front_voucher_discount' AS `k`, 'Discount' AS `content`
 UNION ALL
 SELECT 'front_voucher_applied' AS `k`, 'Voucher code has been applied.' AS `content`
 UNION ALL
 SELECT 'front_voucher_saved' AS `k`, 'You save %s' AS `content`
 UNION ALL
 SELECT 'front_voucher_code' AS `k`, 'Voucher code' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_empty' AS `k`, 'Voucher code cannot be empty.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_invalid' AS `k`, 'Voucher code is not valid.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_notfound' AS `k`, 'Voucher not found.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_expired' AS `k`, 'Voucher code is expired/out of date.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_fleet' AS `k`, 'This promo code is not valid for the selected limo.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_date' AS `k`, 'Please select the pick-up date and time first.' AS `content`
 UNION ALL
 SELECT 'front_voucher_err_unapplied' AS `k`, 'Please apply the voucher code or clear the field.' AS `content`
 UNION ALL
 SELECT 'menuVouchers' AS `k`, 'Vouchers' AS `content`
 UNION ALL
 SELECT 'infoVouchersTitle' AS `k`, 'Vouchers' AS `content`
 UNION ALL
 SELECT 'infoVouchersDesc' AS `k`, 'Create promo codes that give customers a discount on their enquiry. A voucher can be limited to certain limos and to a date and time range.' AS `content`
 UNION ALL
 SELECT 'infoAddVoucherTitle' AS `k`, 'Add voucher' AS `content`
 UNION ALL
 SELECT 'infoAddVoucherDesc' AS `k`, 'Fill in the form below to add a new voucher.' AS `content`
 UNION ALL
 SELECT 'infoUpdateVoucherTitle' AS `k`, 'Update voucher' AS `content`
 UNION ALL
 SELECT 'infoUpdateVoucherDesc' AS `k`, 'Make any changes in the form below to update the voucher.' AS `content`
 UNION ALL
 SELECT 'btnAddVoucher' AS `k`, '+ Add voucher' AS `content`
 UNION ALL
 SELECT 'lblVoucherCode' AS `k`, 'Code' AS `content`
 UNION ALL
 SELECT 'lblVoucherGenerate' AS `k`, 'Generate' AS `content`
 UNION ALL
 SELECT 'lblVoucherType' AS `k`, 'Discount type' AS `content`
 UNION ALL
 SELECT 'lblVoucherTypePercent' AS `k`, 'Percentage (%)' AS `content`
 UNION ALL
 SELECT 'lblVoucherTypeAmount' AS `k`, 'Fixed amount' AS `content`
 UNION ALL
 SELECT 'lblVoucherDiscount' AS `k`, 'Discount' AS `content`
 UNION ALL
 SELECT 'lblVoucherValid' AS `k`, 'Valid' AS `content`
 UNION ALL
 SELECT 'lblVoucherValidFixed' AS `k`, 'Fixed date' AS `content`
 UNION ALL
 SELECT 'lblVoucherValidPeriod' AS `k`, 'Date period' AS `content`
 UNION ALL
 SELECT 'lblVoucherValidRecurring' AS `k`, 'Recurring (weekly)' AS `content`
 UNION ALL
 SELECT 'lblVoucherEvery' AS `k`, 'Every' AS `content`
 UNION ALL
 SELECT 'lblVoucherDate' AS `k`, 'Date' AS `content`
 UNION ALL
 SELECT 'lblVoucherDateFrom' AS `k`, 'Date from' AS `content`
 UNION ALL
 SELECT 'lblVoucherDateTo' AS `k`, 'Date to' AS `content`
 UNION ALL
 SELECT 'lblVoucherTimeFrom' AS `k`, 'Time from' AS `content`
 UNION ALL
 SELECT 'lblVoucherTimeTo' AS `k`, 'Time to' AS `content`
 UNION ALL
 SELECT 'lblVoucherFleets' AS `k`, 'Limos' AS `content`
 UNION ALL
 SELECT 'lblVoucherAllFleets' AS `k`, 'All limos' AS `content`
 UNION ALL
 SELECT 'lblVoucherUsed' AS `k`, 'Used' AS `content`
 UNION ALL
 SELECT 'lblVoucherCodeExists' AS `k`, 'This code already exists.' AS `content`
 UNION ALL
 SELECT 'lblVoucherDateRange' AS `k`, 'The end must be after the start.' AS `content`
 UNION ALL
 SELECT 'lblVoucherPercentMax' AS `k`, 'A percentage cannot be more than 100.' AS `content`
 UNION ALL
 SELECT 'lblBookingVoucher' AS `k`, 'Voucher code' AS `content`
 UNION ALL
 SELECT 'lblBookingDiscount' AS `k`, 'Discount' AS `content`
 UNION ALL
 SELECT 'error_titles_ARRAY_AV01' AS `k`, 'Voucher added!' AS `content`
 UNION ALL
 SELECT 'error_bodies_ARRAY_AV01' AS `k`, 'The voucher has been added.' AS `content`
 UNION ALL
 SELECT 'error_titles_ARRAY_AV02' AS `k`, 'Voucher failed to add!' AS `content`
 UNION ALL
 SELECT 'error_bodies_ARRAY_AV02' AS `k`, 'The voucher could not be saved. Please check that the code is unique and try again.' AS `content`
 UNION ALL
 SELECT 'error_titles_ARRAY_AV05' AS `k`, 'Voucher updated!' AS `content`
 UNION ALL
 SELECT 'error_bodies_ARRAY_AV05' AS `k`, 'The voucher has been updated.' AS `content`
 UNION ALL
 SELECT 'error_titles_ARRAY_AV06' AS `k`, 'Voucher failed to update!' AS `content`
 UNION ALL
 SELECT 'error_bodies_ARRAY_AV06' AS `k`, 'The voucher could not be updated. Please check that the code is unique and try again.' AS `content`
 UNION ALL
 SELECT 'error_titles_ARRAY_AV08' AS `k`, 'Voucher not found!' AS `content`
 UNION ALL
 SELECT 'error_bodies_ARRAY_AV08' AS `k`, 'The voucher you are trying to edit does not exist.' AS `content`
) x ON x.`k` = f.`key`
JOIN `lbs_plugin_locale` l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `lbs_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

-- make the admin/front label cache reload so the new labels show immediately
UPDATE `lbs_options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
