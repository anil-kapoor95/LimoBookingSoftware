-- Theme 11: image fit labels
START TRANSACTION;

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblTheme11Fit', 'backend', 'Label / Image fit', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblTheme11Fit');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblTheme11Fit_contain', 'backend', 'Label / Contain (whole photo)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblTheme11Fit_contain');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblTheme11Fit_cover', 'backend', 'Label / Cover (fill and crop)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblTheme11Fit_cover');

INSERT INTO `lbs_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', d.`content`, 'script'
FROM `lbs_fields` f
JOIN (
 SELECT 'lblTheme11Fit' AS `k`, 'Image fit' AS `content` UNION ALL
 SELECT 'lblTheme11Fit_contain' AS `k`, 'Contain (whole photo)' AS `content` UNION ALL
 SELECT 'lblTheme11Fit_cover' AS `k`, 'Cover (fill and crop)' AS `content`
) d ON d.`k` = f.`key`
JOIN `lbs_plugin_locale` l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `lbs_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `lbs_options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
