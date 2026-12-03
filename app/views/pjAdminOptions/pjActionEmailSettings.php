<?php
if (isset($tpl['status']))
{
	$status = __('status', true);
	switch ($tpl['status'])
	{
		case 2:
			pjUtil::printNotice(NULL, $status[2]);
			break;
	}
} else {
	if (!empty($_GET['es_err']) && is_string($_GET['es_err']))
	{
		$es_err_map = array(
			'host' => 'lblEsErrHost',
			'port' => 'lblEsErrPort',
			'user' => 'lblEsErrUser',
			'sender' => 'lblEsErrSender'
		);
		$es_msgs = array();
		foreach (explode(',', $_GET['es_err']) as $es_key)
		{
			if (isset($es_err_map[$es_key]))
			{
				$es_msgs[] = __($es_err_map[$es_key], true);
			}
		}
		if (!empty($es_msgs))
		{
			pjUtil::printNotice(__('lblEsErrTitle', true), join(' ', $es_msgs));
		}
	}
	include_once PJ_VIEWS_PATH . 'pjLayouts/elements/optmenu.php';
	pjUtil::printNotice(__('infoEmailSettingsTitle', true), __('infoEmailSettingsDesc', true));
	
	$o = $tpl['opts'];
	$method = (!isset($o['o_send_email']) || substr($o['o_send_email'], -6) === '::smtp') ? 'smtp' : 'mail';
	$secure = 'none';
	if (isset($o['o_smtp_secure']))
	{
		$parts = explode('::', $o['o_smtp_secure']);
		if (isset($parts[1]) && in_array($parts[1], array('ssl', 'tls'), true))
		{
			$secure = $parts[1];
		}
	}
	$val = function ($key) use ($o) {
		return pjSanitize::html(isset($o[$key]) ? $o[$key] : '');
	};
	$hasPass = !empty($o['o_smtp_pass']);
	$portHints = array(
		'none' => __('lblEsHintNone', true),
		'tls' => __('lblEsHintTls', true),
		'ssl' => __('lblEsHintSsl', true)
	);
	$hide = $method === 'smtp' ? NULL : ' style="display: none"';
	?>
	<style type="text/css">
	.es-card { border: 1px solid #d5dae0; border-radius: 6px; background: #fff; padding: 14px 16px; margin: 0 0 12px; }
	.es-card h3 { margin: 0 0 2px; font-size: 14px; font-weight: bold; color: #222; display: flex; align-items: center; }
	.es-card .es-sub { margin: 0 0 12px; color: #6b7280; font-size: 12px; }
	.es-row { display: flex; flex-wrap: wrap; align-items: center; margin: 0 0 10px; }
	.es-row > label.es-l { width: 150px; color: #555; font-size: 12px; }
	.es-row .es-f { flex: 1; min-width: 240px; }
	.es-hint { margin: -4px 0 10px 150px; color: #8a9099; font-size: 11px; }
	.es-seg { display: inline-flex; border: 1px solid #b9c0c8; border-radius: 4px; overflow: hidden; }
	.es-seg button { border: 0; border-right: 1px solid #d5dae0; background: #fff; padding: 0 16px; height: 30px; font-size: 12px; cursor: pointer; color: #333; }
	.es-seg button:last-child { border-right: 0; }
	.es-seg button.on { background: #e3f0fb; color: #0c5aa6; font-weight: bold; }
	.es-chip { display: inline-flex; align-items: center; margin-left: auto; font-size: 11px; font-weight: normal; padding: 2px 10px; border-radius: 4px; background: #f1f3f5; color: #555; }
	.es-chip.ok { background: #e8f5e9; color: #2e7d32; }
	.es-chip.err { background: #ffebee; color: #b71c1c; }
	.es-res { display: none; margin-top: 10px; padding: 8px 12px; border-radius: 4px; font-size: 12px; }
	.es-res.es-ok { display: block; background: #e8f5e9; color: #2e7d32; }
	.es-res.es-err { display: block; background: #ffebee; color: #b71c1c; }
	.es-res .es-detail { display: block; margin-top: 3px; font-size: 11px; word-break: break-word; }
	.es-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
	.es-bar { display: flex; align-items: center; justify-content: flex-end; gap: 12px; }
	#es_saved { display: none; }
	#frmEmailSettings label.err { color: #b71c1c; display: block; width: 100%; margin-left: 150px; font-size: 11px; }
	</style>
	<form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminOptions&amp;action=pjActionEmailSettingsUpdate" method="post" id="frmEmailSettings" autocomplete="off" data-saved="<?php echo isset($_GET['es_ok']) ? '1' : '0'; ?>">
		<input type="hidden" name="email_settings_update" value="1" />
		<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
		<input type="hidden" name="o_send_email" id="o_send_email" value="<?php echo $method; ?>" />
		<input type="hidden" name="o_smtp_secure" id="o_smtp_secure" value="<?php echo $secure; ?>" />
		
		<div class="es-card">
			<h3><?php __('lblEsCardMethod'); ?></h3>
			<p class="es-sub"><?php __('lblEsCardMethodDesc'); ?></p>
			<div class="es-seg" data-target="o_send_email" id="esMethod">
				<button type="button" data-v="mail" class="<?php echo $method === 'mail' ? 'on' : NULL; ?>">PHP mail()</button><button type="button" data-v="smtp" class="<?php echo $method === 'smtp' ? 'on' : NULL; ?>">SMTP</button>
			</div>
		</div>
		
		<div class="es-card boxSmtp"<?php echo $hide; ?>>
			<h3><?php __('lblEsCardSmtp'); ?><span class="es-chip" id="esChip" data-none="<?php echo pjSanitize::html(__('lblEsStatusNone', true)); ?>" data-ok="<?php echo pjSanitize::html(__('lblEsStatusOk', true)); ?>" data-err="<?php echo pjSanitize::html(__('lblEsStatusFail', true)); ?>"><?php __('lblEsStatusNone'); ?></span></h3>
			<p class="es-sub"><?php __('lblEsCardSmtpDesc'); ?></p>
			<div class="es-row">
				<label class="es-l" for="o_smtp_host"><?php __('opt_o_smtp_host'); ?></label>
				<input type="text" name="o_smtp_host" id="o_smtp_host" class="pj-form-field w250 smtpRequired" maxlength="255" value="<?php echo $val('o_smtp_host'); ?>" autocomplete="off" data-msg-required="<?php __('tr_field_required'); ?>" />
			</div>
			<div class="es-row">
				<label class="es-l"><?php __('opt_o_smtp_secure'); ?></label>
				<div class="es-seg" data-target="o_smtp_secure" id="esEnc">
					<button type="button" data-v="none" data-p="25" class="<?php echo $secure === 'none' ? 'on' : NULL; ?>"><?php __('lblEsSecNone'); ?></button><button type="button" data-v="tls" data-p="587" class="<?php echo $secure === 'tls' ? 'on' : NULL; ?>">TLS</button><button type="button" data-v="ssl" data-p="465" class="<?php echo $secure === 'ssl' ? 'on' : NULL; ?>">SSL</button>
				</div>
			</div>
			<div class="es-row">
				<label class="es-l" for="o_smtp_port"><?php __('opt_o_smtp_port'); ?></label>
				<input type="text" name="o_smtp_port" id="o_smtp_port" class="pj-form-field w60 smtpRequired digits" maxlength="5" value="<?php echo $val('o_smtp_port'); ?>" autocomplete="off" data-msg-required="<?php __('tr_field_required'); ?>" data-msg-digits="<?php __('lblEsErrPort'); ?>" />
			</div>
			<p class="es-hint" id="esPortHint" data-none="<?php echo pjSanitize::html($portHints['none']); ?>" data-tls="<?php echo pjSanitize::html($portHints['tls']); ?>" data-ssl="<?php echo pjSanitize::html($portHints['ssl']); ?>"><?php echo pjSanitize::html($portHints[$secure]); ?></p>
			<div class="es-row">
				<label class="es-l" for="o_smtp_user"><?php __('opt_o_smtp_user'); ?></label>
				<input type="text" name="o_smtp_user" id="o_smtp_user" class="pj-form-field w250 smtpRequired" maxlength="255" value="<?php echo $val('o_smtp_user'); ?>" autocomplete="off" data-msg-required="<?php __('tr_field_required'); ?>" />
			</div>
			<div class="es-row">
				<label class="es-l" for="o_smtp_pass"><?php __('opt_o_smtp_pass'); ?></label>
				<input type="password" name="o_smtp_pass" id="o_smtp_pass" class="pj-form-field w250" maxlength="255" value="" autocomplete="new-password" placeholder="<?php echo $hasPass ? pjSanitize::html(__('lblEsPassKeep', true)) : NULL; ?>" />&nbsp;<a href="#" class="esTogglePass" data-show="<?php echo pjSanitize::html(__('lblEsShowPass', true)); ?>" data-hide="<?php echo pjSanitize::html(__('lblEsHidePass', true)); ?>"><?php __('lblEsShowPass'); ?></a>
			</div>
			<?php if ($hasPass) { ?><p class="es-hint"><?php __('lblEsPassSaved'); ?></p><?php } ?>
			<div class="es-actions">
				<input type="button" value="<?php __('lblEsBtnTestConn', false, true); ?>" class="pj-button btnEsTestConn" />
			</div>
			<div class="es-res" id="esConnRes" role="status"></div>
		</div>
		
		<div class="es-card">
			<h3><?php __('lblEsCardSender'); ?></h3>
			<p class="es-sub"><?php __('lblEsCardSenderDesc'); ?></p>
			<div class="es-row">
				<label class="es-l" for="o_sender_name"><?php __('opt_o_sender_name'); ?></label>
				<input type="text" name="o_sender_name" id="o_sender_name" class="pj-form-field w250" maxlength="100" value="<?php echo $val('o_sender_name'); ?>" autocomplete="off" />
			</div>
			<div class="es-row">
				<label class="es-l" for="o_sender_email"><?php __('opt_o_sender_email'); ?></label>
				<input type="text" name="o_sender_email" id="o_sender_email" class="pj-form-field w250 email" maxlength="255" value="<?php echo $val('o_sender_email'); ?>" autocomplete="off" data-msg-email="<?php __('lblEsErrSender'); ?>" />
			</div>
		</div>
		
		<div class="es-card" id="esTestBox">
			<h3><?php __('lblEsCardTest'); ?></h3>
			<p class="es-sub"><?php __('lblEsCardTestDesc'); ?></p>
			<div class="es-actions">
				<input type="text" id="es_test_email" name="test_email" class="pj-form-field w250" maxlength="255" value="" autocomplete="off" placeholder="name@company.com" />
				<input type="button" value="<?php __('lblEsBtnTestEmail', false, true); ?>" class="pj-button btnEsSend" />
			</div>
			<div class="es-res" id="esMailRes" role="status"></div>
		</div>
		
		<div class="es-card es-bar">
			<span class="es-chip ok" id="es_saved"><?php __('lblEsSavedTitle'); ?></span>
			<input type="submit" value="<?php __('btnSave', false, true); ?>" class="pj-button" />
		</div>
	</form>
	<script type="text/javascript">
	var myLabel = myLabel || {};
	myLabel.es_testing = <?php echo json_encode(__('lblEsTesting', true)); ?>;
	myLabel.es_sending = <?php echo json_encode(__('lblEsSending', true)); ?>;
	myLabel.es_ajax_error = <?php echo json_encode(__('lblEsErrRequest', true)); ?>;
	myLabel.es_recipient_empty = <?php echo json_encode(__('lblEsErrRecipientEmpty', true)); ?>;
	</script>
	<?php
}
?>
