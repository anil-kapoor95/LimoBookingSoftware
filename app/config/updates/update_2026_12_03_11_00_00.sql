START TRANSACTION;

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherApply', 'backend', 'Button / Apply voucher (admin enquiry)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblAdmVoucherApply');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherRemove', 'backend', 'Button / Remove voucher (admin enquiry)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblAdmVoucherRemove');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherSaved', 'backend', 'Info / Voucher applied in admin enquiry (use %s for the amount)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblAdmVoucherSaved');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherHint', 'backend', 'Info / Voucher hint in admin enquiry', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblAdmVoucherHint');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherErrEmpty', 'backend', 'Error / Voucher code empty (admin enquiry)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblAdmVoucherErrEmpty');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherErrInvalid', 'backend', 'Error / Voucher code invalid (admin enquiry)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblAdmVoucherErrInvalid');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherErrNotFound', 'backend', 'Error / Voucher not found (admin enquiry)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblAdmVoucherErrNotFound');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherErrExpired', 'backend', 'Error / Voucher expired (admin enquiry)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblAdmVoucherErrExpired');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherErrFleet', 'backend', 'Error / Voucher not valid for limo (admin enquiry)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblAdmVoucherErrFleet');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherErrDate', 'backend', 'Error / Voucher needs pick-up date and time (admin enquiry)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblAdmVoucherErrDate');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherErrUnapplied', 'backend', 'Error / Voucher typed but not applied (admin enquiry)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblAdmVoucherErrUnapplied');

INSERT INTO `lbs_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', x.`content`, 'script'
FROM `lbs_fields` f
JOIN (
 SELECT 'lblAdmVoucherApply' AS `k`, 'Apply' AS `content`
 UNION ALL
 SELECT 'lblAdmVoucherRemove' AS `k`, 'Remove' AS `content`
 UNION ALL
 SELECT 'lblAdmVoucherSaved' AS `k`, 'Voucher applied. Discount: %s' AS `content`
 UNION ALL
 SELECT 'lblAdmVoucherHint' AS `k`, 'Choose the limo, service and pick-up date and time first, then enter the code and click Apply.' AS `content`
 UNION ALL
 SELECT 'lblAdmVoucherErrEmpty' AS `k`, 'Voucher code cannot be empty.' AS `content`
 UNION ALL
 SELECT 'lblAdmVoucherErrInvalid' AS `k`, 'Voucher code is not valid.' AS `content`
 UNION ALL
 SELECT 'lblAdmVoucherErrNotFound' AS `k`, 'Voucher not found.' AS `content`
 UNION ALL
 SELECT 'lblAdmVoucherErrExpired' AS `k`, 'Voucher code is expired or not valid at the selected pick-up date and time.' AS `content`
 UNION ALL
 SELECT 'lblAdmVoucherErrFleet' AS `k`, 'This voucher is not valid for the selected limo.' AS `content`
 UNION ALL
 SELECT 'lblAdmVoucherErrDate' AS `k`, 'Please select the pick-up date and time first.' AS `content`
 UNION ALL
 SELECT 'lblAdmVoucherErrUnapplied' AS `k`, 'Please apply the voucher code or clear the field.' AS `content`
) x ON x.`k` = f.`key`
JOIN `lbs_plugin_locale` l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `lbs_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

-- make the admin label cache reload so the new labels show immediately
UPDATE `lbs_options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
