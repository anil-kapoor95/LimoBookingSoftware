START TRANSACTION;

INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'front_voucher_removed', 'frontend', 'Info / Voucher removed', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='front_voucher_removed');

INSERT INTO `fields` (`key`, `type`, `label`, `source`, `modified`)
SELECT 'lblAdmVoucherRemoved', 'backend', 'Info / Voucher removed (admin enquiry)', 'script', NULL FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fields` WHERE `key`='lblAdmVoucherRemoved');

INSERT INTO `multi_lang` (`foreign_id`, `model`, `locale`, `field`, `content`, `source`)
SELECT f.`id`, 'pjField', l.`id`, 'title', 'Voucher removed successfully.', 'script'
FROM `fields` f
JOIN (SELECT * FROM `plugin_locale`) l ON 1=1
WHERE f.`key` IN ('front_voucher_removed','lblAdmVoucherRemoved')
AND NOT EXISTS (SELECT 1 FROM `multi_lang` m WHERE m.`foreign_id`=f.`id` AND m.`model`='pjField' AND m.`locale`=l.`id` AND m.`field`='title');

-- shorter voucher messages; only labels still holding the old default text are changed, so edited labels stay as they are
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Voucher applied successfully.' WHERE f.`key`='front_voucher_applied' AND m.`content`='Voucher code has been applied.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Enter a voucher code.' WHERE f.`key`='front_voucher_err_empty' AND m.`content`='Voucher code cannot be empty.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Invalid voucher code.' WHERE f.`key`='front_voucher_err_invalid' AND m.`content`='Voucher code is not valid.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Invalid voucher code.' WHERE f.`key`='front_voucher_err_notfound' AND m.`content`='Voucher not found.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Voucher has expired.' WHERE f.`key`='front_voucher_err_expired' AND m.`content`='Voucher code is expired/out of date.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Not valid for this limo.' WHERE f.`key`='front_voucher_err_fleet' AND m.`content`='This promo code is not valid for the selected limo.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Select pick-up date and time.' WHERE f.`key`='front_voucher_err_date' AND m.`content`='Please select the pick-up date and time first.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Apply or clear the code.' WHERE f.`key`='front_voucher_err_unapplied' AND m.`content`='Please apply the voucher code or clear the field.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Voucher applied successfully.' WHERE f.`key`='lblAdmVoucherSaved' AND m.`content`='Voucher applied. Discount: %s';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Enter a voucher code.' WHERE f.`key`='lblAdmVoucherErrEmpty' AND m.`content`='Voucher code cannot be empty.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Invalid voucher code.' WHERE f.`key`='lblAdmVoucherErrInvalid' AND m.`content`='Voucher code is not valid.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Invalid voucher code.' WHERE f.`key`='lblAdmVoucherErrNotFound' AND m.`content`='Voucher not found.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Voucher has expired.' WHERE f.`key`='lblAdmVoucherErrExpired' AND m.`content`='Voucher code is expired or not valid at the selected pick-up date and time.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Not valid for this limo.' WHERE f.`key`='lblAdmVoucherErrFleet' AND m.`content`='This voucher is not valid for the selected limo.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Select pick-up date and time.' WHERE f.`key`='lblAdmVoucherErrDate' AND m.`content`='Please select the pick-up date and time first.';
UPDATE `multi_lang` m JOIN (SELECT * FROM `fields`) f ON f.`id`=m.`foreign_id` AND m.`model`='pjField' AND m.`field`='title'
SET m.`content`='Apply or clear the code.' WHERE f.`key`='lblAdmVoucherErrUnapplied' AND m.`content`='Please apply the voucher code or clear the field.';

UPDATE `options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
