<div style="margin: 0 auto; width: 100%; text-align: center;">
	<?php
	$state = isset($tpl['stripe_state']) ? $tpl['stripe_state'] : 'invalid';
	$map = array(
		'cancelled' => 'front_stripe_cancelled',
		'failed' => 'front_stripe_failed',
		'pending' => 'front_stripe_pending',
		'paid' => 'front_stripe_paid',
		'invalid' => 'front_stripe_invalid'
	);
	$key = isset($map[$state]) ? $map[$state] : $map['invalid'];
	?>
	<p><?php __($key); ?></p>
	<?php
	if (in_array($state, array('cancelled', 'failed')) && !empty($tpl['retry_url']))
	{
		?><p><a href="<?php echo pjSanitize::html($tpl['retry_url']); ?>"><?php __('front_stripe_retry'); ?></a></p><?php
	}
	?>
</div>
