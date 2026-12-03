START TRANSACTION;

-- list the voucher tokens in the e-mail notification help texts (adds to the text, nothing else is changed)
UPDATE `lbs_multi_lang`
SET `content` = REPLACE(`content`, '{Deposit}', '{Deposit}<br/>{VoucherCode}<br/>{Discount}')
WHERE `model`='pjField' AND `field`='title' AND `content` LIKE '%{Deposit}%' AND `content` LIKE '%{CancelURL}%' AND `content` NOT LIKE '%{VoucherCode}%';

UPDATE `lbs_multi_lang`
SET `content` = REPLACE(`content`, '{Deposit}', '{Deposit}<br/>{VoucherCode}<br/>{Discount}')
WHERE `model`='pjField' AND `field`='title' AND `content` LIKE '%Available Tokens%' AND `content` LIKE '%{Deposit}%' AND `content` NOT LIKE '%{VoucherCode}%';

UPDATE `lbs_options` SET `value`=MD5(CONCAT(NOW(), RAND())) WHERE `key`='o_fields_index';
COMMIT;
