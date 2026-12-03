START TRANSACTION;

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblVoucherSecDetails', 'backend', 'Label / Voucher form section', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherSecDetails');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblVoucherFleetsHint', 'backend', 'Label / Voucher limos hint', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherFleetsHint');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblVoucherSecValidity', 'backend', 'Label / Voucher form section', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherSecValidity');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblVoucherPreview', 'backend', 'Label / Voucher live preview', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherPreview');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblVoucherTicketTitle', 'backend', 'Label / Voucher ticket title', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherTicketTitle');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblVoucherOff', 'backend', 'Label / Voucher ticket discount (use %s for the amount)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherOff');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblVoucherRangeTo', 'backend', 'Label / Range, from to (use %s twice)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblVoucherRangeTo');

INSERT INTO `lbs_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', x.`content`, 'script'
FROM `lbs_fields` f
JOIN (
 SELECT 'lblVoucherSecDetails' AS `k`, 'Voucher details' AS `content`
 UNION ALL
 SELECT 'lblVoucherFleetsHint' AS `k`, 'Pick specific limos to restrict the voucher. Leave on All limos to allow every one.' AS `content`
 UNION ALL
 SELECT 'lblVoucherSecValidity' AS `k`, 'Validity' AS `content`
 UNION ALL
 SELECT 'lblVoucherPreview' AS `k`, 'Live preview' AS `content`
 UNION ALL
 SELECT 'lblVoucherTicketTitle' AS `k`, 'Promo code' AS `content`
 UNION ALL
 SELECT 'lblVoucherOff' AS `k`, '%s off' AS `content`
 UNION ALL
 SELECT 'lblVoucherRangeTo' AS `k`, '%s to %s' AS `content`
) x ON x.`k` = f.`key`
JOIN `lbs_plugin_locale` l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `lbs_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

-- make the admin label cache reload so the new labels show immediately
UPDATE `lbs_options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
