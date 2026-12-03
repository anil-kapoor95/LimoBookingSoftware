START TRANSACTION;

-- email settings options (hidden from the General tab, tab_id 6)
INSERT INTO `lbs_options` (`foreign_id`, `key`, `tab_id`, `value`, `label`, `type`, `order`, `is_visible`, `style`)
SELECT 1, 'o_smtp_secure', 6, 'none|ssl|tls::none', 'None|SSL|TLS', 'enum', 13, 0, NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_options` WHERE `foreign_id`=1 AND `key`='o_smtp_secure');

INSERT INTO `lbs_options` (`foreign_id`, `key`, `tab_id`, `value`, `label`, `type`, `order`, `is_visible`, `style`)
SELECT 1, 'o_sender_email', 6, NULL, NULL, 'string', 14, 0, NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_options` WHERE `foreign_id`=1 AND `key`='o_sender_email');

INSERT INTO `lbs_options` (`foreign_id`, `key`, `tab_id`, `value`, `label`, `type`, `order`, `is_visible`, `style`)
SELECT 1, 'o_sender_name', 6, NULL, NULL, 'string', 15, 0, NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_options` WHERE `foreign_id`=1 AND `key`='o_sender_name');

-- labels (editable in Labels, available for every language)
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'menuEmailSettings', 'backend', 'Menu / Email Settings', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='menuEmailSettings');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'infoEmailSettingsTitle', 'backend', 'Infobox / Email Settings title', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='infoEmailSettingsTitle');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'infoEmailSettingsDesc', 'backend', 'Infobox / Email Settings description', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='infoEmailSettingsDesc');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'opt_o_smtp_secure', 'backend', 'opt_o_smtp_secure', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='opt_o_smtp_secure');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'opt_o_sender_email', 'backend', 'opt_o_sender_email', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='opt_o_sender_email');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'opt_o_sender_name', 'backend', 'opt_o_sender_name', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='opt_o_sender_name');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsSecNone', 'backend', 'Label / Email Settings / None', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsSecNone');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsPassKeep', 'backend', 'Label / Email Settings / Keep password', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsPassKeep');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsBtnTestConn', 'backend', 'Button / Email Settings / Test connection', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsBtnTestConn');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsBtnTestEmail', 'backend', 'Button / Email Settings / Send test email', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsBtnTestEmail');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsBtnSend', 'backend', 'Button / Email Settings / Send', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsBtnSend');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsRecipient', 'backend', 'Label / Email Settings / Recipient email', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsRecipient');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsTesting', 'backend', 'Label / Email Settings / Testing', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsTesting');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsSending', 'backend', 'Label / Email Settings / Sending', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsSending');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsSavedTitle', 'backend', 'Label / Email Settings / Saved title', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsSavedTitle');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsSavedBody', 'backend', 'Label / Email Settings / Saved body', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsSavedBody');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsErrTitle', 'backend', 'Label / Email Settings / Error title', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsErrTitle');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsErrHost', 'backend', 'Error / Email Settings / Host', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsErrHost');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsErrPort', 'backend', 'Error / Email Settings / Port', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsErrPort');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsErrUser', 'backend', 'Error / Email Settings / Username', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsErrUser');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsErrSender', 'backend', 'Error / Email Settings / Sender email', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsErrSender');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsErrMissing', 'backend', 'Error / Email Settings / Missing fields', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsErrMissing');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsErrRequest', 'backend', 'Error / Email Settings / Request failed', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsErrRequest');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsErrRecipientEmpty', 'backend', 'Error / Email Settings / Recipient empty', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsErrRecipientEmpty');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsErrRecipientInvalid', 'backend', 'Error / Email Settings / Recipient invalid', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsErrRecipientInvalid');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsConnOk', 'backend', 'Label / Email Settings / Connection OK', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsConnOk');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsConnFail', 'backend', 'Label / Email Settings / Connection failed', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsConnFail');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsSendOk', 'backend', 'Label / Email Settings / Test email sent', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsSendOk');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsSendFail', 'backend', 'Label / Email Settings / Test email failed', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsSendFail');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsTestSubject', 'backend', 'Label / Email Settings / Test email subject', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsTestSubject');
INSERT INTO `lbs_fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblEsTestBody', 'backend', 'Label / Email Settings / Test email body', 'script', NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `lbs_fields` WHERE `key`='lblEsTestBody');

INSERT INTO `lbs_multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', d.`content`, 'script'
FROM `lbs_fields` f
JOIN (
 SELECT 'menuEmailSettings' AS `k`, 'Email Settings' AS `content`
 UNION ALL
 SELECT 'infoEmailSettingsTitle' AS `k`, 'Email Settings' AS `content`
 UNION ALL
 SELECT 'infoEmailSettingsDesc' AS `k`, 'Choose how the system sends emails. For SMTP, enter your mail server details, then use the buttons below to test the connection and send a test email.' AS `content`
 UNION ALL
 SELECT 'opt_o_smtp_secure' AS `k`, 'Encryption' AS `content`
 UNION ALL
 SELECT 'opt_o_sender_email' AS `k`, 'Sender Email' AS `content`
 UNION ALL
 SELECT 'opt_o_sender_name' AS `k`, 'Sender Name' AS `content`
 UNION ALL
 SELECT 'lblEsSecNone' AS `k`, 'None' AS `content`
 UNION ALL
 SELECT 'lblEsPassKeep' AS `k`, 'Leave blank to keep the current password' AS `content`
 UNION ALL
 SELECT 'lblEsBtnTestConn' AS `k`, 'Test Connection' AS `content`
 UNION ALL
 SELECT 'lblEsBtnTestEmail' AS `k`, 'Send Test Email' AS `content`
 UNION ALL
 SELECT 'lblEsBtnSend' AS `k`, 'Send' AS `content`
 UNION ALL
 SELECT 'lblEsRecipient' AS `k`, 'Recipient email' AS `content`
 UNION ALL
 SELECT 'lblEsTesting' AS `k`, 'Testing connection...' AS `content`
 UNION ALL
 SELECT 'lblEsSending' AS `k`, 'Sending test email...' AS `content`
 UNION ALL
 SELECT 'lblEsSavedTitle' AS `k`, 'Email settings saved!' AS `content`
 UNION ALL
 SELECT 'lblEsSavedBody' AS `k`, 'Your email settings have been updated.' AS `content`
 UNION ALL
 SELECT 'lblEsErrTitle' AS `k`, 'Settings not saved!' AS `content`
 UNION ALL
 SELECT 'lblEsErrHost' AS `k`, 'Enter a valid SMTP host.' AS `content`
 UNION ALL
 SELECT 'lblEsErrPort' AS `k`, 'Enter a valid port (1-65535).' AS `content`
 UNION ALL
 SELECT 'lblEsErrUser' AS `k`, 'Enter the SMTP username.' AS `content`
 UNION ALL
 SELECT 'lblEsErrSender' AS `k`, 'Enter a valid sender email address.' AS `content`
 UNION ALL
 SELECT 'lblEsErrMissing' AS `k`, 'Please enter SMTP host, port and username.' AS `content`
 UNION ALL
 SELECT 'lblEsErrRequest' AS `k`, 'Request failed. Please try again.' AS `content`
 UNION ALL
 SELECT 'lblEsErrRecipientEmpty' AS `k`, 'Enter a recipient email address.' AS `content`
 UNION ALL
 SELECT 'lblEsErrRecipientInvalid' AS `k`, 'Enter a valid recipient email address.' AS `content`
 UNION ALL
 SELECT 'lblEsConnOk' AS `k`, 'SMTP connection successful.' AS `content`
 UNION ALL
 SELECT 'lblEsConnFail' AS `k`, 'SMTP connection failed.' AS `content`
 UNION ALL
 SELECT 'lblEsSendOk' AS `k`, 'Test email sent to' AS `content`
 UNION ALL
 SELECT 'lblEsSendFail' AS `k`, 'Test email could not be sent.' AS `content`
 UNION ALL
 SELECT 'lblEsTestSubject' AS `k`, 'Test email' AS `content`
 UNION ALL
 SELECT 'lblEsTestBody' AS `k`, 'This is a test email. Your email settings are working.' AS `content`
) d ON d.`k`=f.`key`
JOIN `lbs_plugin_locale` l ON 1=1
WHERE NOT EXISTS (SELECT 1 FROM `lbs_multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

UPDATE `lbs_options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
