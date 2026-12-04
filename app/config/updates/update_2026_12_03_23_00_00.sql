-- Theme 11: Step 1 card overlay labels
START TRANSACTION;

INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_choose_service', 'frontend', 'Label / Choose a service', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='front_choose_service');
INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_services_available', 'frontend', 'Label / Services', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='front_services_available');
INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_close_services', 'frontend', 'Label / Close', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='front_close_services');

INSERT INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', d.`content`, 'script'
FROM `fields` f
JOIN (
 SELECT 'front_choose_service' AS `k`, 'Choose a service' AS `content` UNION ALL
 SELECT 'front_services_available' AS `k`, 'Services' AS `content` UNION ALL
 SELECT 'front_close_services' AS `k`, 'Close' AS `content`
) d ON d.`k` = f.`key`
JOIN (SELECT * FROM `plugin_locale`) l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
