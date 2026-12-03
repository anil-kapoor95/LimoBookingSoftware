START TRANSACTION;

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherErrSelect', 'backend', 'Error / Choose limo and service first (admin enquiry voucher)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblAdmVoucherErrSelect');

INSERT INTO `lbs_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', 'Select limo and service first.', 'script'
FROM `lbs_fields` f
JOIN `lbs_plugin_locale` l ON 1=1
WHERE f.`key`='lblAdmVoucherErrSelect'
AND NOT EXISTS (SELECT 1 FROM `lbs_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `lbs_options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
