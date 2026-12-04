-- Admin menu: "Request customization" button label
START TRANSACTION;

INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'menuRequestCustomization', 'backend', 'Menu / Request customization', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='menuRequestCustomization');

INSERT INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', 'Request customization', 'script'
FROM `fields` f
JOIN (SELECT * FROM `plugin_locale`) l ON 1=1
WHERE f.`key`='menuRequestCustomization'
AND NOT EXISTS (SELECT 1 FROM `multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
