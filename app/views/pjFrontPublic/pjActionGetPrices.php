<?php
$pjLbsIs11 = (isset($_GET['theme']) ? $_GET['theme'] : (isset($tpl['option_arr']['o_theme']) ? $tpl['option_arr']['o_theme'] : '')) === 'theme11';
if($pjLbsIs11)
{
	include dirname(__FILE__) . '/theme11/pjActionGetPrices.php';
	return;
}
?>
<?php
if( (isset($tpl['avail_extra_arr']) && !empty($tpl['avail_extra_arr'])) || (isset($tpl['included_extra_arr']) && !empty($tpl['included_extra_arr'])) )
{ 
	?>
	<div class="pjLbs-box">
		<div class="pjLbs-box-title"><?php __('front_choose_extras');?></div><!-- /.pjLbs-box-title -->
		
		<ul class="pjLbs-extras">
			<?php
			if(isset($tpl['avail_extra_arr']) && !empty($tpl['avail_extra_arr']))
			{ 
				foreach($tpl['avail_extra_arr'] as $k => $v)
				{
					?>
					<li>
						<div class="row">
							<div class="col-sm-6 col-xs-12">
								<div class="checkbox">
									<label><input type="checkbox" name="extra_id[<?php echo $v['extra_id'];?>]" value="<?php echo $v['price'];?>"<?php echo in_array($v['extra_id'], $tpl['extra_id_arr']) ? ' checked="checked"' : NULL;?> class="pjAvailExtra" data-price="<?php echo $v['price'];?>" data-per="<?php echo $v['per']?>"> <?php echo pjSanitize::html($v['name']);?></label>
								</div><!-- /.checkbox -->
							</div><!-- /.col-sm-6 -->
	
							<div class="col-sm-4 col-xs-12">
								<span><?php echo pjUtil::formatCurrencySign($v['price'], $tpl['option_arr']['o_currency']) . ($v['per'] == 'person' ? ' ' . __('front_per_person', true) : '');?></span>
							</div><!-- /.col-sm-6 -->
							<?php
							if($v['per'] == 'person')
							{
								$extra_price = $v['price'] * $tpl['passengers'];
								?>
								<div class="col-sm-2 col-xs-12">
									<strong><?php echo pjUtil::formatCurrencySign(number_format($extra_price, 2), $tpl['option_arr']['o_currency']);?></strong>
								</div><!-- /.col-sm-6 -->
								<?php
							} 
							?>
						</div><!-- /.row -->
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
						<div class="row">
							<div class="col-sm-6 col-xs-12">
								<div class="checkbox">
									<label><input type="checkbox" checked disabled="disabled"> <?php echo pjSanitize::html($v['name']);?></label>
								</div><!-- /.checkbox -->
							</div><!-- /.col-sm-6 -->
	
							<div class="col-sm-4 col-xs-12">
								<span><?php __('front_included');?></span>
							</div><!-- /.col-sm-6 -->
							
						</div><!-- /.row -->
					</li>
					<?php
				}
			} 
			?>
				
		</ul><!-- /.pjLbs-extras -->
	
	</div><!-- /.pjLbs-car -->
	<?php
} 
?>	

<div class="pjLbs-subtotal">
	<p>
		<span><?php __('front_original_amount');?>:</span>

		<span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['subtotal'] - $tpl['price_arr']['extra'], 2), $tpl['option_arr']['o_currency']);?></span>
	</p>
	<?php if ($tpl['price_arr']['extra'] > 0) { ?>
	<p>
		<span><?php __('front_additional_charges');?>:</span>

		<span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['extra'], 2), $tpl['option_arr']['o_currency']);?></span>
	</p>
	<?php } ?>
	<?php $pjLbsVmode = 'box'; include dirname(__FILE__) . '/elements/voucher.php'; ?>
	<?php $pjLbsVmode = 'rows'; include dirname(__FILE__) . '/elements/voucher.php'; ?>

	<p>
		<span><?php __('front_tax');?>:</span>

		<span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['tax'], 2), $tpl['option_arr']['o_currency']);?></span>
	</p>

	<p>
		<span><?php __('front_total');?>:</span>

		<span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['total'], 2), $tpl['option_arr']['o_currency']);?></span>
	</p>

	<p>
		<span><?php __('front_deposit_required');?>:</span>

		<span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['deposit'], 2), $tpl['option_arr']['o_currency']);?></span>
	</p>
</div><!-- /.pjLbs-subtotal -->