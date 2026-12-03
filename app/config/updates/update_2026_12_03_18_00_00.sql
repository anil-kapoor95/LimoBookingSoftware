START TRANSACTION;

INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsCardMethod', 'backend', 'Label / Email Settings / Delivery method', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsCardMethod');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsCardMethodDesc', 'backend', 'Label / Email Settings / Delivery method description', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsCardMethodDesc');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsCardSmtp', 'backend', 'Label / Email Settings / SMTP server', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsCardSmtp');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsCardSmtpDesc', 'backend', 'Label / Email Settings / SMTP server description', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsCardSmtpDesc');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsCardSender', 'backend', 'Label / Email Settings / Sender', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsCardSender');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsCardSenderDesc', 'backend', 'Label / Email Settings / Sender description', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsCardSenderDesc');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsCardTest', 'backend', 'Label / Email Settings / Test email section', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsCardTest');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsCardTestDesc', 'backend', 'Label / Email Settings / Test email description', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsCardTestDesc');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsStatusNone', 'backend', 'Label / Email Settings / Status not tested', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsStatusNone');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsStatusOk', 'backend', 'Label / Email Settings / Status connected', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsStatusOk');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsStatusFail', 'backend', 'Label / Email Settings / Status failed', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsStatusFail');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsHintNone', 'backend', 'Label / Email Settings / Port hint none', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsHintNone');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsHintTls', 'backend', 'Label / Email Settings / Port hint TLS', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsHintTls');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsHintSsl', 'backend', 'Label / Email Settings / Port hint SSL', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsHintSsl');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsPassSaved', 'backend', 'Label / Email Settings / Password saved note', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsPassSaved');

INSERT INTO `lbs_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', d.`content`, 'script'
FROM `lbs_fields` f
JOIN (
 SELECT 'lblEsCardMethod' AS `k`, 'Delivery method' AS `content`
 UNION ALL
 SELECT 'lblEsCardMethodDesc' AS `k`, 'Choose how the system sends booking emails.' AS `content`
 UNION ALL
 SELECT 'lblEsCardSmtp' AS `k`, 'SMTP server' AS `content`
 UNION ALL
 SELECT 'lblEsCardSmtpDesc' AS `k`, 'Your mail provider''s server details.' AS `content`
 UNION ALL
 SELECT 'lblEsCardSender' AS `k`, 'Sender' AS `content`
 UNION ALL
 SELECT 'lblEsCardSenderDesc' AS `k`, 'Shown to clients as the "From" of every email.' AS `content`
 UNION ALL
 SELECT 'lblEsCardTest' AS `k`, 'Send a test email' AS `content`
 UNION ALL
 SELECT 'lblEsCardTestDesc' AS `k`, 'Uses the settings above, even before you save them.' AS `content`
 UNION ALL
 SELECT 'lblEsStatusNone' AS `k`, 'Not tested' AS `content`
 UNION ALL
 SELECT 'lblEsStatusOk' AS `k`, 'Connected' AS `content`
 UNION ALL
 SELECT 'lblEsStatusFail' AS `k`, 'Failed' AS `content`
 UNION ALL
 SELECT 'lblEsHintNone' AS `k`, 'No encryption usually uses port 25.' AS `content`
 UNION ALL
 SELECT 'lblEsHintTls' AS `k`, 'TLS usually uses port 587.' AS `content`
 UNION ALL
 SELECT 'lblEsHintSsl' AS `k`, 'SSL usually uses port 465.' AS `content`
 UNION ALL
 SELECT 'lblEsPassSaved' AS `k`, 'A password is saved. It is never shown on this page.' AS `content`
) d ON d.`k`=f.`key`
JOIN `lbs_plugin_locale` l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `lbs_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `lbs_options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
