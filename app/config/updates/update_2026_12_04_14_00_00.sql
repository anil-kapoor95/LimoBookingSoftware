-- Passenger validation messages and "choose another payment method" labels
START TRANSACTION;

INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_passengers_invalid', 'frontend', 'Label / Passengers invalid', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='front_passengers_invalid');
INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_passengers_max', 'frontend', 'Label / Passengers maximum (%s = vehicle capacity)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='front_passengers_max');
INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_stripe_other_method', 'frontend', 'Label / Choose another payment method', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='front_stripe_other_method');
INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_stripe_method_changed', 'frontend', 'Label / Payment method changed (%s = method)', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='front_stripe_method_changed');
INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_stripe_method_redirect', 'frontend', 'Label / Redirecting to the payment page', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='front_stripe_method_redirect');

INSERT INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', d.`content`, 'script'
FROM `fields` f
JOIN (
 SELECT 'front_passengers_invalid' AS `k`, 'Please enter a valid number of passengers.' AS `content` UNION ALL
 SELECT 'front_passengers_max' AS `k`, 'Maximum passengers for this vehicle is %s.' AS `content` UNION ALL
 SELECT 'front_stripe_other_method' AS `k`, 'Choose another payment method' AS `content` UNION ALL
 SELECT 'front_stripe_method_changed' AS `k`, 'Your payment method has been changed to %s. Your booking is saved.' AS `content` UNION ALL
 SELECT 'front_stripe_method_redirect' AS `k`, 'Redirecting you to the payment page...' AS `content`
) d ON d.`k` = f.`key`
JOIN (SELECT * FROM `plugin_locale`) l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
