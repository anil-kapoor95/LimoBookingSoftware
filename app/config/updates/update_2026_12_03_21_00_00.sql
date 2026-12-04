-- Theme 11: image (photo) corner style labels
START TRANSACTION;

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblTheme11Img', 'backend', 'Label / Photo corners', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblTheme11Img');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblTheme11Img_square', 'backend', 'Label / Square', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblTheme11Img_square');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblTheme11Img_rounded', 'backend', 'Label / Rounded', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblTheme11Img_rounded');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblTheme11Img_pill', 'backend', 'Label / Pill', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblTheme11Img_pill');

INSERT INTO `lbs_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', d.`content`, 'script'
FROM `lbs_fields` f
JOIN (
 SELECT 'lblTheme11Img' AS `k`, 'Photo corners' AS `content` UNION ALL
 SELECT 'lblTheme11Img_square' AS `k`, 'Square' AS `content` UNION ALL
 SELECT 'lblTheme11Img_rounded' AS `k`, 'Rounded' AS `content` UNION ALL
 SELECT 'lblTheme11Img_pill' AS `k`, 'Pill' AS `content`
) d ON d.`k` = f.`key`
JOIN `lbs_plugin_locale` l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `lbs_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `lbs_options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
