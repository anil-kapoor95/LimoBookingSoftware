<?php
$pjLbsIs11 = (isset($_GET['theme']) ? $_GET['theme'] : (isset($tpl['option_arr']['o_theme']) ? $tpl['option_arr']['o_theme'] : '')) === 'theme11';
?>
<div class="pjLbs-head">
	<div class="row">
		<div class="col-sm-4 col-xs-8">
			<select class="form-control pjLbsMenu">
				<?php
				switch ($_GET['action']) {
					case 'pjActionFleets':
						?>
						<option value="loadFleets" selected="selected"><?php __('front_select_vehicle_type');?></option>
						<option value="loadCheckout" disabled="disabled"><?php __('front_checkout');?></option>
						<option value="loadPreview" disabled="disabled"><?php __('front_preview');?></option>
						<?php
					break;
					
					case 'pjActionCheckout':
						?>
						<option value="loadFleets"><?php __('front_select_vehicle_type');?></option>
						<option value="loadCheckout" selected="selected"><?php __('front_checkout');?></option>
						<option value="loadPreview" disabled="disabled"><?php __('front_preview');?></option>
						<?php
					break;
					case 'pjActionPreview':
					case 'pjActionGetPaymentForm':
						?>
						<option value="loadFleets"><?php __('front_select_vehicle_type');?></option>
						<option value="loadCheckout"><?php __('front_checkout');?></option>
						<option value="loadPreview" selected="selected"><?php __('front_preview');?></option>
						<?php
					break;
				} 
				?>
			</select>
			<?php
			if($pjLbsIs11)
			{
				$pjLbsSteps = array('loadFleets' => 'front_select_vehicle_type', 'loadCheckout' => 'front_checkout', 'loadPreview' => 'front_preview');
				$pjLbsCurrent = 0;
				if($_GET['action'] == 'pjActionCheckout') { $pjLbsCurrent = 1; }
				if($_GET['action'] == 'pjActionPreview' || $_GET['action'] == 'pjActionGetPaymentForm') { $pjLbsCurrent = 2; }
				?>
				<ol class="pjLbs-steps">
					<?php
					$pjLbsN = 0;
					foreach($pjLbsSteps as $pjLbsLoad => $pjLbsKey)
					{
						$pjLbsCls = $pjLbsN == $pjLbsCurrent ? ' on' : ($pjLbsN < $pjLbsCurrent ? ' done' : ' disabled');
						?>
						<li class="pjLbs-step pjLbsStep<?php echo $pjLbsCls;?>" data-load="<?php echo $pjLbsLoad;?>"><i><?php echo $pjLbsN < $pjLbsCurrent ? '&#10003;' : ($pjLbsN + 1);?></i><span><?php __($pjLbsKey);?></span></li>
						<?php
						$pjLbsN++;
					}
					?>
				</ol>
				<?php
			}
			?>
		</div>
		<?php if ((!isset($_GET['hide']) || (int) $_GET['hide'] === 0) && isset($tpl['locale_arr']) && is_array($tpl['locale_arr']) && count($tpl['locale_arr']) > 1) : ?>
		<?php
		$selected_title = null;
		$selected_src = NULL;
		// shown when a language has no flag image
		$default_flag = 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#6b5fb5" stroke-width="1.6" stroke-linecap="round"><circle cx="12" cy="12" r="9.5"/><path d="M2.5 12h19M12 2.5c2.8 2.6 4.2 5.8 4.2 9.5s-1.4 6.9-4.2 9.5c-2.8-2.6-4.2-5.8-4.2-9.5S9.2 5.1 12 2.5z"/></svg>');
		foreach ($tpl['locale_arr'] as $locale)
		{
			if ($controller->getLocaleId() == $locale['id'])
			{
				$selected_title = $locale['language_iso'];
				$lang_iso = explode("-", $selected_title);
				if(isset($lang_iso[1]))
				{
					$selected_title = $lang_iso[1];
				}
				if (!empty($locale['flag']) && is_file(PJ_INSTALL_PATH . $locale['flag']))
				{
					$selected_src = PJ_INSTALL_FOLDER . $locale['flag'];
				} elseif (!empty($locale['file']) && is_file(PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $locale['file'])) {
					$selected_src = PJ_INSTALL_FOLDER . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $locale['file'];
				}
				break;
			}
		}
		?>
		<div class="col-sm-4 col-xs-4 pull-right">
			<div class="btn-group pull-right">
				<button type="button" class="btn btn-default dropdown-toggle" data-pj-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<img src="<?php echo !empty($selected_src) ? $selected_src : $default_flag; ?>" alt="">
					<?php echo $selected_title; ?>
					<span class="caret"></span>
				</button>

				<ul class="dropdown-menu">
					<?php
					foreach ($tpl['locale_arr'] as $locale)
					{
						$selected_src = NULL;
						if (!empty($locale['flag']) && is_file(PJ_INSTALL_PATH . $locale['flag']))
						{
							$selected_src = PJ_INSTALL_FOLDER . $locale['flag'];
						} elseif (!empty($locale['file']) && is_file(PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $locale['file'])) {
							$selected_src = PJ_INSTALL_FOLDER . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $locale['file'];
						}
						?>
						<li<?php echo $controller->getLocaleId() == $locale['id'] ? ' active' : NULL; ?>>
							<a href="#" class="pjLbsLocale" data-id="<?php echo $locale['id']; ?>">
								<img src="<?php echo !empty($selected_src) ? $selected_src : $default_flag; ?>" alt="">
								<?php echo pjSanitize::html($locale['name']); ?>
							</a>
						</li>
						<?php
					}
					?>
				</ul>
			</div>
		</div><!-- /.col-sm-4 -->
		<?php endif;?>
	</div><!-- /.row -->
</div><!-- /.pjLbs-head -->