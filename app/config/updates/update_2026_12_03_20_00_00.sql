START TRANSACTION;

-- Stripe payment method
ALTER TABLE `lbs_bookings` MODIFY `payment_method` enum('paypal','authorize','creditcard','cash','bank','stripe') DEFAULT NULL;
ALTER TABLE `lbs_bookings_payments` MODIFY `payment_method` enum('paypal','authorize','creditcard','bank','cash','stripe') DEFAULT NULL;

INSERT INTO `lbs_options` (`foreign_id`, `key`, `tab_id`, `value`, `label`, `type`, `order`, `is_visible`, `style`)
SELECT 1, 'o_allow_stripe', 2, 'Yes|No::No', 'Yes|No', 'enum', 22, 1, NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_options` WHERE `foreign_id`=1 AND `key`='o_allow_stripe');

INSERT INTO `lbs_options` (`foreign_id`, `key`, `tab_id`, `value`, `label`, `type`, `order`, `is_visible`, `style`)
SELECT 1, 'o_stripe_public_key', 2, NULL, NULL, 'string', 23, 1, NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_options` WHERE `foreign_id`=1 AND `key`='o_stripe_public_key');

INSERT INTO `lbs_options` (`foreign_id`, `key`, `tab_id`, `value`, `label`, `type`, `order`, `is_visible`, `style`)
SELECT 1, 'o_stripe_secret_key', 2, NULL, NULL, 'string', 24, 1, NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_options` WHERE `foreign_id`=1 AND `key`='o_stripe_secret_key');

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'payment_methods_ARRAY_stripe', 'arrays', 'payment_methods_ARRAY_stripe', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='payment_methods_ARRAY_stripe');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'opt_o_allow_stripe', 'backend', 'opt_o_allow_stripe', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='opt_o_allow_stripe');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'opt_o_stripe_public_key', 'backend', 'opt_o_stripe_public_key', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='opt_o_stripe_public_key');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'opt_o_stripe_secret_key', 'backend', 'opt_o_stripe_secret_key', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='opt_o_stripe_secret_key');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblStripeSecretSaved', 'backend', 'Label / Stripe secret key saved', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblStripeSecretSaved');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_stripe_redirect', 'frontend', 'Label / Stripe redirecting', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_stripe_redirect');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_stripe_continue', 'frontend', 'Label / Stripe continue', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_stripe_continue');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_stripe_error', 'frontend', 'Label / Stripe unavailable', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_stripe_error');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_stripe_cancelled', 'frontend', 'Label / Stripe payment cancelled', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_stripe_cancelled');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_stripe_failed', 'frontend', 'Label / Stripe payment failed', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_stripe_failed');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_stripe_pending', 'frontend', 'Label / Stripe payment pending', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_stripe_pending');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_stripe_paid', 'frontend', 'Label / Stripe already paid', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_stripe_paid');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_stripe_invalid', 'frontend', 'Label / Stripe invalid link', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_stripe_invalid');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_stripe_retry', 'frontend', 'Label / Stripe retry', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='front_stripe_retry');

INSERT INTO `lbs_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', d.`content`, 'script'
FROM `lbs_fields` f
JOIN (
 SELECT 'payment_methods_ARRAY_stripe' AS `k`, 'Stripe' AS `content`
 UNION ALL
 SELECT 'opt_o_allow_stripe' AS `k`, 'Allow payment with Stripe' AS `content`
 UNION ALL
 SELECT 'opt_o_stripe_public_key' AS `k`, 'Stripe Public Key' AS `content`
 UNION ALL
 SELECT 'opt_o_stripe_secret_key' AS `k`, 'Stripe Secret Key' AS `content`
 UNION ALL
 SELECT 'lblStripeSecretSaved' AS `k`, 'A secret key is saved. Leave blank to keep it.' AS `content`
 UNION ALL
 SELECT 'front_stripe_redirect' AS `k`, 'Redirecting you to the secure Stripe payment page...' AS `content`
 UNION ALL
 SELECT 'front_stripe_continue' AS `k`, 'Click here if you are not redirected automatically.' AS `content`
 UNION ALL
 SELECT 'front_stripe_error' AS `k`, 'Sorry, the online payment could not be started. Please try again later or contact us.' AS `content`
 UNION ALL
 SELECT 'front_stripe_cancelled' AS `k`, 'The payment was cancelled and your booking has not been paid yet.' AS `content`
 UNION ALL
 SELECT 'front_stripe_failed' AS `k`, 'The payment was not completed. Your booking has not been paid yet.' AS `content`
 UNION ALL
 SELECT 'front_stripe_pending' AS `k`, 'Your payment is still being processed. Your booking will be updated once the payment is confirmed.' AS `content`
 UNION ALL
 SELECT 'front_stripe_paid' AS `k`, 'This booking has already been paid. Thank you!' AS `content`
 UNION ALL
 SELECT 'front_stripe_invalid' AS `k`, 'This payment link is not valid.' AS `content`
 UNION ALL
 SELECT 'front_stripe_retry' AS `k`, 'Try the payment again' AS `content`
) d ON d.`k` = f.`key`
JOIN `lbs_plugin_locale` l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `lbs_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `lbs_options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
