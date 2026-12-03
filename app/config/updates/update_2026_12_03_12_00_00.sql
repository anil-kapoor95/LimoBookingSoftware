START TRANSACTION;

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblOriginalAmount', 'backend', 'Label / Original amount (booking breakdown)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblOriginalAmount');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdditionalCharges', 'backend', 'Label / Additional charges (booking breakdown)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblAdditionalCharges');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblSubtotalAfterDiscount', 'backend', 'Label / Subtotal after discount (booking breakdown)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblSubtotalAfterDiscount');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_original_amount', 'frontend', 'Label / Original amount', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_original_amount');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_additional_charges', 'frontend', 'Label / Additional charges', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_additional_charges');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_subtotal_after_discount', 'frontend', 'Label / Subtotal after discount', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_subtotal_after_discount');

INSERT INTO `lbs_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', x.`content`, 'script'
FROM `lbs_fields` f
JOIN (
 SELECT 'lblOriginalAmount' AS `k`, 'Original Amount' AS `content`
 UNION ALL
 SELECT 'lblAdditionalCharges' AS `k`, 'Additional Charges' AS `content`
 UNION ALL
 SELECT 'lblSubtotalAfterDiscount' AS `k`, 'Subtotal After Discount' AS `content`
 UNION ALL
 SELECT 'front_original_amount' AS `k`, 'Original Amount' AS `content`
 UNION ALL
 SELECT 'front_additional_charges' AS `k`, 'Additional Charges' AS `content`
 UNION ALL
 SELECT 'front_subtotal_after_discount' AS `k`, 'Subtotal After Discount' AS `content`
) x ON x.`k` = f.`key`
JOIN `lbs_plugin_locale` l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `lbs_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

-- make the label cache reload so the new labels show immediately
UPDATE `lbs_options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
