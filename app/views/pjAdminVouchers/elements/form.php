<?php
/**
 * Voucher form fields, shared by Add and Edit. $tpl['arr'] is set when editing.
 * The real form controls (type, valid, every, status, fleet_id[]) stay in the form but are hidden:
 * the visible toggles, chips and switch drive them, so saving and validation are unchanged.
 * Dates / times use the browser's native pickers; they are saved as Y-m-d and HH:MM.
 */
$vr = isset($tpl['arr']) ? $tpl['arr'] : array();
$v = function ($key, $default = '') use ($vr) { return isset($vr[$key]) && $vr[$key] !== NULL ? $vr[$key] : $default; };
$valid = $v('valid', 'period');
$type = $v('type', 'percent');
$every = $v('every', 'monday');
$status = $v('status', 'T');
$days = __('days', true);
$vf = isset($tpl['vf_arr']) ? $tpl['vf_arr'] : array();
$u_statarr = __('u_statarr', true);
$noFleets = empty($vf);
?>
<div class="vch-wrap">
	<div class="vch-main">
		<div class="vch-card">
			<p class="vch-h"><span class="vch-ico vch-ico-tag"></span><?php __('lblVoucherSecDetails'); ?></p>
			<div class="vch-grid">
				<div class="vch-full">
					<label class="vch-l" for="code"><?php __('lblVoucherCode'); ?></label>
					<div class="vch-field vch-code-row">
						<input type="text" id="code" name="code" class="pj-form-field required" maxlength="50" value="<?php echo pjSanitize::html($v('code')); ?>" autocomplete="off" data-msg-required="<?php __('tr_field_required'); ?>" data-msg-remote="<?php __('lblVoucherCodeExists'); ?>"/>
						<input type="button" id="btnGenerateCode" class="pj-button" value="<?php __('lblVoucherGenerate'); ?>" />
					</div>
				</div>
				<div>
					<label class="vch-l"><?php __('lblVoucherType'); ?></label>
					<div class="vch-seg" data-target="type">
						<button type="button" data-v="percent" class="<?php echo $type == 'percent' ? 'on' : ''; ?>"><?php __('lblVoucherTypePercent'); ?></button>
						<button type="button" data-v="amount" class="<?php echo $type == 'amount' ? 'on' : ''; ?>"><?php __('lblVoucherTypeAmount'); ?></button>
					</div>
					<select id="type" name="type" class="vch-hidden">
						<option value="percent"<?php echo $type == 'percent' ? ' selected="selected"' : NULL; ?>></option>
						<option value="amount"<?php echo $type == 'amount' ? ' selected="selected"' : NULL; ?>></option>
					</select>
				</div>
				<div>
					<label class="vch-l" for="discount"><?php __('lblVoucherDiscount'); ?></label>
					<div class="vch-field vch-sfx">
						<input type="text" id="discount" name="discount" class="pj-form-field number required" value="<?php echo pjSanitize::html($v('discount')); ?>" data-msg-required="<?php __('tr_field_required'); ?>" data-msg-max="<?php __('lblVoucherPercentMax'); ?>"/>
						<span id="vchSuffix">%</span>
					</div>
				</div>
			</div>
		</div>
		
		<div class="vch-card">
			<p class="vch-h"><span class="vch-ico vch-ico-car"></span><?php __('lblVoucherFleets'); ?></p>
			<div class="vch-chips" id="vchFleets">
				<button type="button" class="vch-chip vch-chip-all<?php echo $noFleets ? ' on' : ''; ?>"><?php __('lblVoucherAllFleets'); ?></button>
				<?php foreach ($tpl['fleet_arr'] as $f) { ?>
					<button type="button" class="vch-chip<?php echo isset($vf[$f['id']]) ? ' on' : ''; ?>" data-id="<?php echo $f['id']; ?>"><?php echo pjSanitize::html($f['name']); ?></button>
				<?php } ?>
			</div>
			<select name="fleet_id[]" id="fleet_id" multiple="multiple" class="vch-hidden">
				<?php foreach ($tpl['fleet_arr'] as $f) { ?>
					<option value="<?php echo $f['id']; ?>"<?php echo isset($vf[$f['id']]) ? ' selected="selected"' : NULL; ?>><?php echo pjSanitize::html($f['name']); ?></option>
				<?php } ?>
			</select>
			<p class="vch-hint"><?php __('lblVoucherFleetsHint'); ?></p>
		</div>
		
		<div class="vch-card">
			<p class="vch-h"><span class="vch-ico vch-ico-cal"></span><?php __('lblVoucherSecValidity'); ?></p>
			<div class="vch-seg vch-seg-3" data-target="valid">
				<button type="button" data-v="fixed" class="<?php echo $valid == 'fixed' ? 'on' : ''; ?>"><?php __('lblVoucherValidFixed'); ?></button>
				<button type="button" data-v="period" class="<?php echo $valid == 'period' ? 'on' : ''; ?>"><?php __('lblVoucherValidPeriod'); ?></button>
				<button type="button" data-v="recurring" class="<?php echo $valid == 'recurring' ? 'on' : ''; ?>"><?php __('lblVoucherValidRecurring'); ?></button>
			</div>
			<select id="valid" name="valid" class="vch-hidden">
				<option value="fixed"<?php echo $valid == 'fixed' ? ' selected="selected"' : NULL; ?>></option>
				<option value="period"<?php echo $valid == 'period' ? ' selected="selected"' : NULL; ?>></option>
				<option value="recurring"<?php echo $valid == 'recurring' ? ' selected="selected"' : NULL; ?>></option>
			</select>
			<div class="vch-grid vch-mt">
				<div class="vch-row vch-fixed vch-period">
					<label class="vch-l" for="date_from"><?php __('lblVoucherDateFrom'); ?></label>
					<div class="vch-field"><input type="date" id="date_from" name="date_from" class="pj-form-field" value="<?php echo pjSanitize::html($v('date_from')); ?>" data-msg-required="<?php __('tr_field_required'); ?>"/></div>
				</div>
				<div class="vch-row vch-period">
					<label class="vch-l" for="date_to"><?php __('lblVoucherDateTo'); ?></label>
					<div class="vch-field"><input type="date" id="date_to" name="date_to" class="pj-form-field" value="<?php echo pjSanitize::html($v('date_to')); ?>" data-msg-required="<?php __('tr_field_required'); ?>" data-msg-range="<?php __('lblVoucherDateRange'); ?>"/></div>
				</div>
				<div class="vch-row vch-recurring vch-full">
					<label class="vch-l"><?php __('lblVoucherEvery'); ?></label>
					<div class="vch-chips" id="vchDays">
						<?php foreach (pjVoucherModel::$weekdays as $i => $d) { ?>
							<button type="button" class="vch-chip<?php echo $every == $d ? ' on' : ''; ?>" data-v="<?php echo $d; ?>"><?php echo isset($days[$i]) ? pjSanitize::html($days[$i]) : $d; ?></button>
						<?php } ?>
					</div>
					<select id="every" name="every" class="vch-hidden">
						<?php foreach (pjVoucherModel::$weekdays as $i => $d) { ?>
							<option value="<?php echo $d; ?>"<?php echo $every == $d ? ' selected="selected"' : NULL; ?>><?php echo isset($days[$i]) ? pjSanitize::html($days[$i]) : $d; ?></option>
						<?php } ?>
					</select>
				</div>
				<div>
					<label class="vch-l" for="time_from"><?php __('lblVoucherTimeFrom'); ?></label>
					<div class="vch-field"><input type="time" id="time_from" name="time_from" class="pj-form-field required" value="<?php echo pjSanitize::html(substr($v('time_from', '00:00:00'), 0, 5)); ?>" data-msg-required="<?php __('tr_field_required'); ?>"/></div>
				</div>
				<div>
					<label class="vch-l" for="time_to"><?php __('lblVoucherTimeTo'); ?></label>
					<div class="vch-field"><input type="time" id="time_to" name="time_to" class="pj-form-field required" value="<?php echo pjSanitize::html(substr($v('time_to', '23:59:00'), 0, 5)); ?>" data-msg-required="<?php __('tr_field_required'); ?>" data-msg-range="<?php __('lblVoucherDateRange'); ?>"/></div>
				</div>
			</div>
		</div>
		
		<div class="vch-foot">
			<div class="vch-status">
				<button type="button" id="vchSwitch" class="vch-sw<?php echo $status == 'T' ? '' : ' off'; ?>" aria-label="<?php __('lblStatus'); ?>"></button>
				<span id="vchStatusText"><?php echo $status == 'T' ? $u_statarr['T'] : $u_statarr['F']; ?></span>
				<select id="status" name="status" class="vch-hidden">
					<option value="T"<?php echo $status == 'T' ? ' selected="selected"' : NULL; ?>><?php echo $u_statarr['T']; ?></option>
					<option value="F"<?php echo $status == 'F' ? ' selected="selected"' : NULL; ?>><?php echo $u_statarr['F']; ?></option>
				</select>
			</div>
			<div>
				<input type="button" value="<?php __('btnCancel'); ?>" class="pj-button" onclick="window.location.href='<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminVouchers&action=pjActionIndex';" />
				<input type="submit" value="<?php __('btnSave'); ?>" class="pj-button vch-save" />
			</div>
		</div>
	</div>
	
	<div class="vch-side">
		<p class="vch-s"><?php __('lblVoucherPreview'); ?></p>
		<div class="vch-ticket">
			<div class="vch-th"><div class="vch-big" id="tkBig">&nbsp;</div><div class="vch-sub"><?php __('lblVoucherTicketTitle'); ?></div></div>
			<div class="vch-cut"></div>
			<div class="vch-tb">
				<div class="vch-code" id="tkCode">&nbsp;</div>
				<p class="vch-m"><span class="vch-ico vch-ico-car"></span><span id="tkFleet"></span></p>
				<p class="vch-m"><span class="vch-ico vch-ico-cal"></span><span id="tkDate"></span></p>
				<p class="vch-m"><span class="vch-ico vch-ico-clock"></span><span id="tkTime"></span></p>
				<span class="vch-badge" id="tkStatus"></span>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
var myLabel = myLabel || {};
myLabel.allFleets = "<?php __('lblVoucherAllFleets', false, true); ?>";
myLabel.off = "<?php __('lblVoucherOff', false, true); ?>";
myLabel.rangeTo = "<?php __('lblVoucherRangeTo', false, true); ?>";
myLabel.every = "<?php __('lblVoucherEvery', false, true); ?>";
myLabel.statusT = "<?php echo pjSanitize::html($u_statarr['T']); ?>";
myLabel.statusF = "<?php echo pjSanitize::html($u_statarr['F']); ?>";
myLabel.moneyTpl = "<?php echo addslashes(pjUtil::formatCurrencySign('__N__', $tpl['option_arr']['o_currency'])); ?>";
</script>
