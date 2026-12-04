<?php
$state = isset($tpl['stripe_state']) ? $tpl['stripe_state'] : 'invalid';
$map = array(
	'cancelled' => 'front_stripe_cancelled',
	'failed' => 'front_stripe_failed',
	'pending' => 'front_stripe_pending',
	'paid' => 'front_stripe_paid',
	'invalid' => 'front_stripe_invalid',
	'changed' => 'front_stripe_method_changed',
	'redirect' => 'front_stripe_method_redirect'
);
$key = isset($map[$state]) ? $map[$state] : $map['invalid'];
$themes = array('theme1', 'theme2', 'theme3', 'theme4', 'theme5', 'theme6', 'theme7', 'theme8', 'theme9', 'theme10', 'theme11');
$theme = isset($_GET['theme']) && in_array($_GET['theme'], $themes) ? $_GET['theme'] : (isset($tpl['option_arr']['o_theme']) && in_array($tpl['option_arr']['o_theme'], $themes) ? $tpl['option_arr']['o_theme'] : 'theme11');
$css_url = PJ_INSTALL_URL . 'index.php?controller=pjFrontEnd&action=pjActionLoadCss&theme=' . $theme . '&v=' . pjAppController::assetVersion();
$ok = in_array($state, array('paid', 'changed', 'redirect'));
$warn = $state == 'pending';
$icon_style = $ok ? '' : ($warn ? 'background:#fff4e0;color:#a15c00;' : 'background:#fdecea;color:#b3261e;');
$retry = (in_array($state, array('cancelled', 'failed')) && !empty($tpl['retry_url'])) ? $tpl['retry_url'] . '&theme=' . $theme : '';
?>
<link href="<?php echo PJ_INSTALL_URL; ?>core/framework/libs/pj/css/pj.bootstrap.min.css" type="text/css" rel="stylesheet" />
<link href="<?php echo pjSanitize::html($css_url); ?>" type="text/css" rel="stylesheet" />
<div id="pjWrapperLimoBooking_<?php echo $theme; ?>" style="max-width: 560px; margin: 40px auto; padding: 0 15px;">
	<div class="pjLbs-body pjLbs11-doneWrap">
		<div class="pjLbs-box pjLbs11-done">
			<div class="pjLbs11-tick" style="<?php echo $icon_style; ?>">
				<?php if ($ok) { ?>
				<svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
				<?php } else if ($warn) { ?>
				<svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
				<?php } else { ?>
				<svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
				<?php } ?>
			</div>
			<?php if ($state == 'changed') { ?>
			<p class="text-success text-center"><?php echo pjSanitize::html(str_replace('%s', isset($tpl['method_label']) ? $tpl['method_label'] : '', __($key, true))); ?></p>
			<?php } else { ?>
			<p class="text-success text-center"><?php __($key); ?></p>
			<?php } ?>
			<?php if ($retry != '') { ?>
			<a class="btn btn-primary" href="<?php echo pjSanitize::html($retry); ?>"><?php __('front_stripe_retry'); ?></a>
			<?php } ?>
			<?php
			if (!empty($tpl['alt_methods']) && !empty($tpl['method_url']))
			{
				?>
				<div class="pjLbsAltMethods" style="margin-top: 24px; padding-top: 20px; border-top: 1px solid rgba(128, 128, 128, .25);">
					<p style="font-weight: 600; margin-bottom: 12px;"><?php __('front_stripe_other_method'); ?></p>
					<?php
					foreach ($tpl['alt_methods'] as $mk => $mlabel)
					{
						?>
						<form method="post" action="<?php echo pjSanitize::html($tpl['method_url'] . '&theme=' . $theme); ?>" style="display: inline-block; margin: 4px;" onsubmit="var b=this.getElementsByTagName('button')[0]; if (b.disabled) { return false; } b.disabled = true; return true;">
							<input type="hidden" name="method" value="<?php echo pjSanitize::html($mk); ?>" />
							<button type="submit" class="btn btn-default"><?php echo pjSanitize::html($mlabel); ?></button>
						</form>
						<?php
					}
					?>
				</div>
				<?php
			}
			if ($state == 'redirect' && !empty($tpl['params']) && pjObject::getPlugin('pjPaypal') !== NULL)
			{
				$controller->requestAction(array('controller' => 'pjPaypal', 'action' => 'pjActionForm', 'params' => $tpl['params']));
				?>
				<script type="text/javascript">
				setTimeout(function () { var f = document.forms['lbsPaypal']; if (f) { f.submit(); } }, 300);
				</script>
				<?php
			}
			?>
		</div>
	</div>
</div>
