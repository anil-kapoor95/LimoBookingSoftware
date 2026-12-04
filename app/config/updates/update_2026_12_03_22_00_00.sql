-- Theme 11: image fit labels
START TRANSACTION;

INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblTheme11Fit', 'backend', 'Label / Image fit', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='lblTheme11Fit');
INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblTheme11Fit_contain', 'backend', 'Label / Contain (whole photo)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='lblTheme11Fit_contain');
INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblTheme11Fit_cover', 'backend', 'Label / Cover (fill and crop)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='lblTheme11Fit_cover');

INSERT INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', d.`content`, 'script'
FROM `fields` f
JOIN (
 SELECT 'lblTheme11Fit' AS `k`, 'Image fit' AS `content` UNION ALL
 SELECT 'lblTheme11Fit_contain' AS `k`, 'Contain (whole photo)' AS `content` UNION ALL
 SELECT 'lblTheme11Fit_cover' AS `k`, 'Cover (fill and crop)' AS `content`
) d ON d.`k` = f.`key`
JOIN (SELECT * FROM `plugin_locale`) l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
