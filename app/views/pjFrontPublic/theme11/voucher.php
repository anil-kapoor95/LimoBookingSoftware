<?php
/**
 * Voucher / promo code card for the price summary (Theme 11): collapsed -> open -> applied ticket.
 * Included by theme11/pjActionGetPrices.php between the Subtotal and the Tax rows.
 */
$pjLbsVmode = isset($pjLbsVmode) ? $pjLbsVmode : 'box';
$pjLbsVp = $tpl['price_arr'];
$pjLbsVst = isset($pjLbsVp['voucher_status']) ? $pjLbsVp['voucher_status'] : NULL;
$pjLbsVcur = $tpl['option_arr']['o_currency'];
if ($pjLbsVst == 'OK' && $pjLbsVmode == 'rows')
{
	?>
	<p class="pjLbs11-discount">
		<span><?php __('front_voucher_discount'); ?> <em class="pjLbs11-vcode"><?php echo pjSanitize::html($pjLbsVp['voucher_applied']); ?></em></span>
		<span>- <?php echo pjUtil::formatCurrencySign(number_format($pjLbsVp['discount'], 2), $pjLbsVcur); ?></span>
	</p>
	<p class="pjLbs11-after-discount"><span><?php __('front_subtotal_after_discount'); ?></span><span><?php echo pjUtil::formatCurrencySign(number_format($pjLbsVp['subtotal_after'], 2), $pjLbsVcur); ?></span></p>
	<?php
} elseif ($pjLbsVst == 'OK')
{
	?>
	<div class="pjLbs11-vch pjLbs11-vch-applied" data-msg-removed="<?php echo pjSanitize::html(__('front_voucher_removed', true)); ?>">
		<div class="pjLbs11-vch-ticket">
			<span class="pjLbs11-vch-ico"><span class="glyphicon glyphicon-tag"></span></span>
			<span class="pjLbs11-vch-info">
				<strong><?php echo pjSanitize::html($pjLbsVp['voucher_applied']); ?></strong>
				<small><?php echo str_replace('%s', pjUtil::formatCurrencySign(number_format($pjLbsVp['discount'], 2), $pjLbsVcur), pjSanitize::html(__('front_voucher_saved', true))); ?></small>
			</span>
			<button type="button" class="pjLbsBtnRemoveVoucher pjLbs11-vch-remove"><?php __('front_voucher_remove'); ?></button>
		</div>
		<input type="hidden" name="voucher_code" value="<?php echo pjSanitize::html($pjLbsVp['voucher_applied']); ?>" />
	</div>
	<?php
} elseif (!empty($tpl['voucher_active']) && $pjLbsVmode == 'box')
{
	$pjLbsVmsg = !empty($pjLbsVst) ? pjVoucherModel::message($pjLbsVst) : NULL;
	$pjLbsVopen = $pjLbsVmsg || (isset($tpl['voucher_typed']) && $tpl['voucher_typed'] !== '');
	?>
	<div class="pjLbs11-vch<?php echo $pjLbsVopen ? ' pjLbs11-vch-open' : NULL; ?><?php echo $pjLbsVmsg ? ' has-error' : NULL; ?>" data-msg-unapplied="<?php echo pjSanitize::html(__('front_voucher_err_unapplied', true)); ?>">
		<div class="pjLbs11-vch-head" role="button" tabindex="0" aria-expanded="<?php echo $pjLbsVopen ? 'true' : 'false'; ?>">
			<span class="pjLbs11-vch-ico"><span class="glyphicon glyphicon-tag"></span></span>
			<span class="pjLbs11-vch-info"><strong><?php __('front_voucher_title'); ?></strong><small><?php __('front_voucher_subtitle'); ?></small></span>
			<span class="glyphicon glyphicon-chevron-down pjLbs11-vch-chev"></span>
		</div>
		<div class="pjLbs11-vch-body">
			<div class="pjLbs11-vch-entry">
				<input type="text" class="pjLbsVoucherCode" maxlength="50" autocomplete="off" placeholder="<?php echo pjSanitize::html(__('front_voucher_placeholder', true)); ?>" aria-label="<?php echo pjSanitize::html(__('front_voucher_label', true)); ?>" value="<?php echo pjSanitize::html(isset($tpl['voucher_typed']) ? $tpl['voucher_typed'] : ''); ?>" />
				<button type="button" class="pjLbsBtnApplyVoucher"><?php __('front_voucher_apply'); ?></button>
			</div>
			<div class="pjLbs11-vch-feedback" role="alert"><?php echo $pjLbsVmsg; ?></div>
		</div>
	</div>
	<?php
}
?>
