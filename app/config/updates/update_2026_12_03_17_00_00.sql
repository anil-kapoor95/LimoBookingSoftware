START TRANSACTION;

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsShowPass', 'backend', 'Label / Email Settings / Show password', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsShowPass');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsHidePass', 'backend', 'Label / Email Settings / Hide password', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsHidePass');

INSERT INTO `lbs_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', d.`content`, 'script'
FROM `lbs_fields` f
JOIN (
 SELECT 'lblEsShowPass' AS `k`, 'Show' AS `content`
 UNION ALL
 SELECT 'lblEsHidePass' AS `k`, 'Hide' AS `content`
) d ON d.`k`=f.`key`
JOIN `lbs_plugin_locale` l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `lbs_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `lbs_options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
