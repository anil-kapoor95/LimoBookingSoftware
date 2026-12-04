<?php
include_once dirname(__FILE__) . '/elements/header.php'; 
?>
<div class="pjLbs-body<?php echo $pjLbsIs11 ? ' pjLbs11-doneWrap' : NULL;?>">
	<?php if($pjLbsIs11){ ?><div class="pjLbs-box pjLbs11-done"><div class="pjLbs11-tick"><svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div><?php } ?>
	<div class="row">
		<div class="col-sm-12 text-center">
			<?php
			if (isset($tpl['get']['payment_method']))
			{
				$status = __('front_messages', true, false);
				switch ($tpl['get']['payment_method'])
				{
					case 'paypal':
						?><p class="text-success text-center"><?php echo $status[1]; ?></p><?php
						if (pjObject::getPlugin('pjPaypal') !== NULL)
						{
							$controller->requestAction(array('controller' => 'pjPaypal', 'action' => 'pjActionForm', 'params' => $tpl['params']));
						}
						break;
					case 'authorize':
						?><p class="text-success text-center"><?php echo $status[2]; ?></p><?php
						if (pjObject::getPlugin('pjAuthorize') !== NULL)
						{
							$controller->requestAction(array('controller' => 'pjAuthorize', 'action' => 'pjActionForm', 'params' => $tpl['params']));
						}
						break;
					case 'stripe':
						if (!empty($tpl['stripe_url']))
						{
							?><p class="text-success text-center"><?php __('front_stripe_redirect'); ?></p>
							<a class="lbsStripeRedirect" href="<?php echo pjSanitize::html($tpl['stripe_url']); ?>"><?php __('front_stripe_continue'); ?></a><?php
						} else {
							?><p class="text-danger text-center"><?php __('front_stripe_error'); ?></p><?php
						}
						break;
					case 'bank':
						?><p class="text-success text-center"><?php echo $status[4]; ?></p><?php
						break;
					case 'creditcard':
					case 'cash':
					default:
						?><p class="text-success text-center"><?php echo $status[4]; ?></p><?php
				}
			}
			
			if($tpl['get']['payment_method'] == 'bank' || $tpl['get']['payment_method'] == 'creditcard' || $tpl['get']['payment_method'] == 'cash' || ($tpl['get']['payment_method'] == 'stripe' && empty($tpl['stripe_url'])) || $tpl['option_arr']['o_payment_disable'] == 'Yes') 
			{
				?>
				<input type="button" class="btn btn-primary pjLbsBtnStartOver" value="<?php __('front_btn_start_over')?>" />
				<?php
			} 
			?>
		</div>
	</div>
	<?php if($pjLbsIs11){ ?></div><?php } ?>
</div>