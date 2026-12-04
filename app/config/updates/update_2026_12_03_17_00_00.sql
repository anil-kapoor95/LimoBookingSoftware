START TRANSACTION;

INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsShowPass', 'backend', 'Label / Email Settings / Show password', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='lblEsShowPass');
INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsHidePass', 'backend', 'Label / Email Settings / Hide password', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='lblEsHidePass');

INSERT INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', d.`content`, 'script'
FROM `fields` f
JOIN (
 SELECT 'lblEsShowPass' AS `k`, 'Show' AS `content`
 UNION ALL
 SELECT 'lblEsHidePass' AS `k`, 'Hide' AS `content`
) d ON d.`k`=f.`key`
JOIN (SELECT * FROM `plugin_locale`) l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
