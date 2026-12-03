<?php
/**
 * Theme 11 – Step 3 (Preview): summary cards. Same form id / hidden field / buttons as the original.
 * Included from pjActionPreview.php after the header.
 */
$STORE = @$_SESSION[$controller->defaultStore];
$FORM = @$_SESSION[$controller->defaultForm];
$pjLbsCur = $tpl['option_arr']['o_currency'];
$pjLbsOpt = $tpl['option_arr'];
$pjLbsOn = function($key) use ($pjLbsOpt) { return isset($pjLbsOpt[$key]) && in_array($pjLbsOpt[$key], array(2, 3)); };
$pjLbsDl = function($label, $value, $full = false) {
	return '<div' . ($full ? ' class="full"' : '') . '><dt>' . $label . '</dt><dd>' . $value . '</dd></div>';
};
$pjLbsVal = function($key) use ($FORM) { return isset($FORM[$key]) && $FORM[$key] != '' ? pjSanitize::clean($FORM[$key]) : NULL; };
?>
<div class="pjLbs-body">
	<form id="pjLbsPreviewForm_<?php echo $_GET['index'];?>" action="#" method="post">
		<input type="hidden" name="lbs_preview" value="1" />
		<div class="pjLbs11-cols">
			<div class="pjLbs11-left">
				<div class="pjLbs-box">
					<div class="pjLbs-box-title"><?php __('front_your_enquiry');?></div>
					<ul class="pjLbs11-lines">
						<li>
							<em><?php echo pjSanitize::clean($tpl['fleet_arr']['fleet']);?> (<?php echo pjSanitize::clean($tpl['service_arr']['name']);?>)</em>
							<span><?php echo pjSanitize::html($FORM['booking_date']);?>, <?php echo pjSanitize::html($FORM['booking_time']);?></span>
							<strong><?php echo pjUtil::formatCurrencySign($tpl['service_arr']['price'], $pjLbsCur);?></strong>
						</li>
					</ul>
					<div class="pjLbs-subtotal pjLbs11-totals">
						<p><span><?php __('front_original_amount');?></span><span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['subtotal'] - $tpl['price_arr']['extra'], 2), $pjLbsCur);?></span></p>
						<?php if($tpl['price_arr']['extra'] > 0){ ?>
						<p><span><?php __('front_additional_charges');?></span><span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['extra'], 2), $pjLbsCur);?></span></p>
						<?php } ?>
						<?php if(!empty($tpl['price_arr']['discount']) && $tpl['price_arr']['voucher_status'] == 'OK'){ ?>
						<p class="pjLbs11-discount"><span><?php __('front_voucher_discount');?> <em class="pjLbs11-vcode"><?php echo pjSanitize::html($tpl['price_arr']['voucher_applied']);?></em></span><span>- <?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['discount'], 2), $pjLbsCur);?></span></p>
						<p class="pjLbs11-after-discount"><span><?php __('front_subtotal_after_discount');?></span><span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['subtotal_after'], 2), $pjLbsCur);?></span></p>
						<?php } ?>
						<p><span><?php __('front_tax');?></span><span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['tax'], 2), $pjLbsCur);?></span></p>
						<p class="pjLbs11-total"><span><?php __('front_total');?></span><span class="pjLbs11TotalValue"><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['total'], 2), $pjLbsCur);?></span></p>
						<p class="pjLbs11-dep"><span><?php __('front_deposit_required');?></span><span><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['deposit'], 2), $pjLbsCur);?></span></p>
					</div>
				</div>

				<div class="pjLbs-box">
					<div class="pjLbs-box-title"><?php __('front_booking_details');?></div>
					<dl class="pjLbs11-dl">
						<?php
						echo $pjLbsDl($FORM['is_single'] == 'T' ? __('front_pickup_address', true) : __('front_pickup_dropoff_location', true), pjSanitize::html($FORM['pickup_address']), $FORM['is_single'] != 'T');
						if($FORM['is_single'] == 'T')
						{
							echo $pjLbsDl(__('front_dropoff_location', true), pjSanitize::html($FORM['return_address']));
						}
						if(!empty($tpl['reason_arr']['name']))
						{
							echo $pjLbsDl(__('front_reason_for_hire', true), pjSanitize::html($tpl['reason_arr']['name']));
						}
						echo $pjLbsDl(__('front_passengers', true), $tpl['passengers']);
						if($pjLbsOn('o_bf_include_notes') && ($v = $pjLbsVal('c_notes')) !== NULL)
						{
							echo $pjLbsDl(__('front_notes', true), nl2br($v), true);
						}
						if($tpl['option_arr']['o_payment_disable'] == 'No' && isset($FORM['payment_method']) && $FORM['payment_method'] != '')
						{
							$payment_methods = __('payment_methods', true, false);
							echo $pjLbsDl(__('front_payment_medthod', true), $payment_methods[$FORM['payment_method']]);
							if($FORM['payment_method'] == 'creditcard')
							{
								$cc_types = __('cc_types', true, false);
								$month_arr = __('months', true, false);
								ksort($month_arr);
								echo $pjLbsDl(__('front_cc_type', true), isset($cc_types[$FORM['cc_type']]) ? $cc_types[$FORM['cc_type']] : '');
								echo $pjLbsDl(__('front_cc_num', true), isset($FORM['cc_num']) ? pjSanitize::clean($FORM['cc_num']) : '');
								echo $pjLbsDl(__('front_cc_exp', true), $month_arr[(int) $FORM['cc_exp_month']] . '-' . $FORM['cc_exp_year']);
								echo $pjLbsDl(__('front_cc_code', true), isset($FORM['cc_code']) ? pjSanitize::clean($FORM['cc_code']) : '');
							}
							if($FORM['payment_method'] == 'bank')
							{
								echo $pjLbsDl(__('front_bank_account', true), nl2br(pjSanitize::html($tpl['option_arr']['o_bank_account'])), true);
							}
						}
						?>
					</dl>
				</div>
			</div>

			<div class="pjLbs11-right">
				<div class="pjLbs-box">
					<div class="pjLbs-box-title"><?php __('front_personal_details');?></div>
					<dl class="pjLbs11-dl">
						<?php
						if($pjLbsOn('o_bf_include_title') && ($v = $pjLbsVal('c_title')) !== NULL)
						{
							$name_titles = __('personal_titles', true, false);
							echo $pjLbsDl(__('front_title', true), isset($name_titles[$v]) ? $name_titles[$v] : $v);
						}
						$pjLbsFields = array(
							'fname' => 'front_fname', 'lname' => 'front_lname', 'phone' => 'front_phone', 'email' => 'front_email',
							'company' => 'front_company', 'address' => 'front_address', 'city' => 'front_city', 'state' => 'front_state', 'zip' => 'front_zip'
						);
						foreach($pjLbsFields as $f => $label)
						{
							if($pjLbsOn('o_bf_include_' . $f) && ($v = $pjLbsVal('c_' . $f)) !== NULL)
							{
								echo $pjLbsDl(__($label, true), $v);
							}
						}
						if($pjLbsOn('o_bf_include_country') && isset($FORM['c_country']) && $FORM['c_country'] != '')
						{
							echo $pjLbsDl(__('front_country', true), !empty($tpl['country_arr']) ? $tpl['country_arr']['country_title'] : '');
						}
						?>
					</dl>
				</div>
				<?php
				$pjLbsFlight = array('c_airline_company' => array('o_bf_include_airline_company', 'front_airline_company'), 'c_flight_number' => array('o_bf_include_flight_number', 'front_flight_number'), 'c_flight_time' => array('o_bf_include_flight_time', 'front_flight_time'), 'c_terminal' => array('o_bf_include_terminal', 'front_terminal'));
				$pjLbsFlightRows = '';
				foreach($pjLbsFlight as $f => $def)
				{
					if($pjLbsOn($def[0]) && ($v = $pjLbsVal($f)) !== NULL)
					{
						$pjLbsFlightRows .= $pjLbsDl(__($def[1], true), $v);
					}
				}
				if($pjLbsFlightRows != '')
				{
					?>
					<div class="pjLbs-box">
						<div class="pjLbs-box-title"><?php __('front_flight_details');?></div>
						<dl class="pjLbs11-dl"><?php echo $pjLbsFlightRows;?></dl>
					</div>
					<?php
				}
				?>
			</div>
		</div>

		<div class="pjLbs-body-actions">
			<div class="row">
				<div class="col-sm-3 col-xs-12">
					<a href="#" class="btn btn-secondary btn-block pjLbsBtnBack" data-load="loadCheckout"><?php __('front_btn_back');?></a>
				</div>
				<div class="col-sm-3 col-sm-offset-6 col-xs-12">
					<input type="submit" value="<?php __('front_btn_confirm');?>" class="btn btn-primary btn-block" >
				</div>
			</div>
		</div>
	</form>
</div>
