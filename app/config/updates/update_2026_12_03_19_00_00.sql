START TRANSACTION;

INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsErrSenderRequired', 'backend', 'Error / Email Settings / Sender email required', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='lblEsErrSenderRequired');
INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsSendOkMail', 'backend', 'Label / Email Settings / Test email handed to PHP mail', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='lblEsSendOkMail');

INSERT INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', d.`content`, 'script'
FROM `fields` f
JOIN (
 SELECT 'lblEsErrSenderRequired' AS `k`, 'Enter a sender email first.' AS `content`
 UNION ALL
 SELECT 'lblEsSendOkMail' AS `k`, 'PHP mail() accepted the test email for delivery to' AS `content`
) d ON d.`k`=f.`key`
JOIN (SELECT * FROM `plugin_locale`) l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
