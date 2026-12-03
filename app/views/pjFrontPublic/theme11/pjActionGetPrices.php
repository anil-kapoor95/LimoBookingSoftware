<?php
/**
 * Theme 11 – extras + price summary (Step 2). Same field names / classes as the original
 * (input.pjAvailExtra[data-price][data-per], #pjLbsPriceBox is replaced by calcPrices()).
 */
$pjLbsCur = $tpl['option_arr']['o_currency'];
if( (isset($tpl['avail_extra_arr']) && !empty($tpl['avail_extra_arr'])) || (isset($tpl['included_extra_arr']) && !empty($tpl['included_extra_arr'])) )
{
	?>
	<div class="pjLbs-box">
		<div class="pjLbs-box-title"><?php __('front_choose_extras');?></div>
		<ul class="pjLbs-extras pjLbs11-extras">
			<?php
			if(isset($tpl['avail_extra_arr']) && !empty($tpl['avail_extra_arr']))
			{
				foreach($tpl['avail_extra_arr'] as $k => $v)
				{
					$pjLbsChecked = in_array($v['extra_id'], $tpl['extra_id_arr']);
					?>
					<li>
						<div class="checkbox">
							<label><input type="checkbox" name="extra_id[<?php echo $v['extra_id'];?>]" value="<?php echo $v['price'];?>"<?php echo $pjLbsChecked ? ' checked="checked"' : NULL;?> class="pjAvailExtra" data-price="<?php echo $v['price'];?>" data-per="<?php echo $v['per']?>"> <?php echo pjSanitize::html($v['name']);?></label>
						</div>
						<span class="pjLbs11-extra-price">
							<?php
							echo pjUtil::formatCurrencySign($v['price'], $pjLbsCur) . ($v['per'] == 'person' ? ' ' . __('front_per_person', true) : '');
							if($v['per'] == 'person')
							{
								?><strong><?php echo pjUtil::formatCurrencySign(number_format($v['price'] * $tpl['passengers'], 2), $pjLbsCur);?></strong><?php
							}
							?>
						</span>
					</li>
					<?php
				}
			}
			if(isset($tpl['included_extra_arr']) && !empty($tpl['included_extra_arr']))
			{
				foreach($tpl['included_extra_arr'] as $k => $v)
				{
					?>
					<li>
						<div class="checkbox">
							<label><input type="checkbox" checked disabled="disabled"> <?php echo pjSanitize::html($v['name']);?></label>
						</div>
						<span class="pjLbs11-inc"><?php __('front_included');?></span>
					</li>
					<?php
				}
			}
			?>
		</ul>
	</div>
	<?php
}
?>
<div class="pjLbs-subtotal pjLbs11-totals">
	<p><span><?php __('front_original_amount');?></span><span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['subtotal'] - $tpl['price_arr']['extra'], 2), $pjLbsCur);?></span></p>
	<?php if($tpl['price_arr']['extra'] > 0){ ?>
	<p><span><?php __('front_additional_charges');?></span><span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['extra'], 2), $pjLbsCur);?></span></p>
	<?php } ?>
	<?php $pjLbsVmode = 'box'; include dirname(__FILE__) . '/voucher.php'; ?>
	<?php $pjLbsVmode = 'rows'; include dirname(__FILE__) . '/voucher.php'; ?>
	<p><span><?php __('front_tax');?></span><span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['tax'], 2), $pjLbsCur);?></span></p>
	<p class="pjLbs11-total"><span><?php __('front_total');?></span><span class="pjLbs11TotalValue"><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['total'], 2), $pjLbsCur);?></span></p>
	<p class="pjLbs11-dep"><span><?php __('front_deposit_required');?></span><span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['deposit'], 2), $pjLbsCur);?></span></p>
</div>
