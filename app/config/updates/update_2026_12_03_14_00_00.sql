START TRANSACTION;

INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherErrSelect', 'backend', 'Error / Choose limo and service first (admin enquiry voucher)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='lblAdmVoucherErrSelect');

INSERT INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', 'Select limo and service first.', 'script'
FROM `fields` f
JOIN (SELECT * FROM `plugin_locale`) l ON 1=1
WHERE f.`key`='lblAdmVoucherErrSelect'
AND NOT EXISTS (SELECT 1 FROM `multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
