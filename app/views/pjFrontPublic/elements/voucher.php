<?php
/**
 * Voucher / promo code box for the price summary (Themes 1-10).
 * Included by pjActionGetPrices.php, between the Subtotal and the Tax rows. The hidden field
 * voucher_code (only present while a voucher is applied) travels with the checkout form.
 */
$pjLbsVmode = isset($pjLbsVmode) ? $pjLbsVmode : 'box';
$pjLbsVp = $tpl['price_arr'];
$pjLbsVst = isset($pjLbsVp['voucher_status']) ? $pjLbsVp['voucher_status'] : NULL;
if ($pjLbsVst == 'OK' && $pjLbsVmode == 'rows')
{
	?>
	<p class="pjLbs-discount">
		<span><?php __('front_voucher_discount'); ?> (<?php echo pjSanitize::html($pjLbsVp['voucher_applied']); ?>) <a href="#" class="pjLbsBtnRemoveVoucher" title="<?php echo pjSanitize::html(__('front_voucher_remove', true)); ?>" aria-label="<?php echo pjSanitize::html(__('front_voucher_remove', true)); ?>">&times;</a></span>
		<span>- <?php echo pjUtil::formatCurrencySign(number_format($pjLbsVp['discount'], 2), $tpl['option_arr']['o_currency']); ?></span>
	</p>
	<p class="pjLbs-after-discount">
		<span><?php __('front_subtotal_after_discount'); ?>:</span>
		<span><?php echo pjUtil::formatCurrencySign(number_format($pjLbsVp['subtotal_after'], 2), $tpl['option_arr']['o_currency']); ?></span>
	</p>
	<?php
} elseif ($pjLbsVst == 'OK')
{
	?>
	<div class="pjLbs-voucher pjLbs-voucher-applied" data-msg-removed="<?php echo pjSanitize::html(__('front_voucher_removed', true)); ?>">
		<input type="hidden" name="voucher_code" value="<?php echo pjSanitize::html($pjLbsVp['voucher_applied']); ?>" />
		<span class="pjLbs-voucher-notice pjLbsOk" role="status"><?php __('front_voucher_applied'); ?></span>
	</div>
	<?php
} elseif (!empty($tpl['voucher_active']) && $pjLbsVmode == 'box')
{
	$pjLbsVmsg = !empty($pjLbsVst) ? pjVoucherModel::message($pjLbsVst) : NULL;
	?>
	<div class="pjLbs-voucher" data-msg-unapplied="<?php echo pjSanitize::html(__('front_voucher_err_unapplied', true)); ?>">
		<label class="pjLbs-voucher-label"><?php __('front_voucher_label'); ?></label>
		<div class="input-group">
			<input type="text" class="form-control pjLbsVoucherCode<?php echo $pjLbsVmsg ? ' pjLbsErr' : NULL; ?>" maxlength="50" autocomplete="off" placeholder="<?php echo pjSanitize::html(__('front_voucher_placeholder', true)); ?>" aria-label="<?php echo pjSanitize::html(__('front_voucher_label', true)); ?>" value="<?php echo pjSanitize::html(isset($tpl['voucher_typed']) ? $tpl['voucher_typed'] : ''); ?>" />
			<span class="input-group-btn"><button type="button" class="btn btn-primary pjLbsBtnApplyVoucher"><?php __('front_voucher_apply'); ?></button></span>
		</div>
		<span class="pjLbs-voucher-notice pjLbsErr" role="alert"<?php echo $pjLbsVmsg ? NULL : ' style="display:none"'; ?>><?php echo $pjLbsVmsg; ?></span>
	</div>
	<?php
}
?>
