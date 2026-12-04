<?php
/**
 * Theme 11 – Step 1 (Select Limo): showcase cards.
 * Included from pjActionFleets.php. Keeps every hook the booking script relies on:
 * select.pjLbsServiceSelector[data-fleet_id], #pjLbsPriceLabel_<id>, #pjLbsBtnReserve_<fleet>, .pjLbsBtnReserve.
 */
?>
<div class="pjLbs-body">
	<?php
	if(!empty($tpl['fleet_arr']))
	{
		$STORE = @$_SESSION[$controller->defaultStore];
		?>
		<div class="pjLbs11-grid">
		<?php
		foreach($tpl['fleet_arr'] as $k => $v)
		{
			$image = NULL;
			if(isset($v['thumb_path']) && !empty($v['thumb_path']) && file_exists(PJ_INSTALL_PATH . $v['thumb_path']))
			{
				$image = PJ_INSTALL_URL . $v['thumb_path'];
			}
			$service_arr = isset($tpl['service_arr'][$v['id']]) ? $tpl['service_arr'][$v['id']] : array();
			$min_price = NULL;
			$selected_price = NULL;
			foreach($service_arr as $service)
			{
				if($min_price === NULL || (float) $service['price'] < $min_price)
				{
					$min_price = (float) $service['price'];
				}
				if(isset($STORE['fleet_id']) && isset($STORE['service_id']) && $STORE['fleet_id'] == $v['id'] && $STORE['service_id'] == $service['id'])
				{
					$selected_price = $service['price'];
				}
			}
			$is_selected = $selected_price !== NULL;
			?>
			<div class="pjLbs11-card pjLbs11Car">
				<div class="pjLbs11-img">
					<?php
					if($min_price !== NULL)
					{
						?>
						<div class="pjLbs11-price">
							<small class="pjLbs11PriceLabel" data-from="<?php echo pjSanitize::html(__('front_price_from', true));?>" data-price="<?php echo pjSanitize::html(__('front_price', true));?>"><?php echo $is_selected ? __('front_price', true) : __('front_price_from', true);?></small>
							<strong class="pjLbs11PriceValue" data-min="<?php echo pjSanitize::html(pjUtil::formatCurrencySign($min_price, $tpl['option_arr']['o_currency']));?>"><?php echo pjUtil::formatCurrencySign($is_selected ? $selected_price : $min_price, $tpl['option_arr']['o_currency']);?></strong>
						</div>
						<?php
					}
					?>
					<?php
					if($image !== NULL)
					{
						?>
						<img src="<?php echo $image;?>" alt="<?php echo pjSanitize::html($v['fleet']);?>">
						<?php
					}else{
						/* no photo uploaded: show the default vehicle image */
						?>
						<?php include dirname(__FILE__) . '/elements/car.php'; ?>
						<?php
					}
					?>
				</div>
				<?php
				$has_services = !empty($service_arr);
				$selected_name = NULL;
				if($has_services)
				{
					foreach($service_arr as $service)
					{
						if(isset($STORE['fleet_id']) && isset($STORE['service_id']) && $STORE['fleet_id'] == $v['id'] && $STORE['service_id'] == $service['id'])
						{
							$selected_name = $service['name'];
						}
					}
				}
				echo $has_services ? '<form action="#" method="post" class="pjLbs11-form">' : '<div class="pjLbs11-form">';
				?>
					<div class="pjLbs11-body">
						<h3><?php echo pjSanitize::html($v['fleet']);?></h3>
						<div class="pjLbs11-chips">
							<span class="pjLbs11-chip"><span class="glyphicon glyphicon-user"></span> <?php echo pjSanitize::clean($v['passengers']);?></span>
							<span class="pjLbs11-chip"><span class="glyphicon glyphicon-briefcase"></span> <?php echo pjSanitize::clean($v['luggage']);?></span>
						</div>
						<p class="pjLbs11-desc"><?php echo nl2br(pjSanitize::clean($v['description']));?></p>
					</div>
					<?php
					if($has_services)
					{
						?>
						<input type="hidden" name="fleet_id" value="<?php echo $v['id'];?>"/>
						<div class="pjLbs11-foot">
							<button type="button" class="pjLbs11-trig pjLbs11Trig" aria-haspopup="true">
								<span class="pjLbs11-trig-txt pjLbs11TrigTxt" data-default="<?php echo pjSanitize::html(__('front_choose_service', true));?>"><?php echo $selected_name !== NULL ? pjSanitize::html($selected_name) : pjSanitize::html(__('front_choose_service', true));?></span>
								<span class="pjLbs11-trig-n"><?php echo pjSanitize::html(__('front_services_available', true));?> <b><?php echo count($service_arr);?></b> <span class="glyphicon glyphicon-chevron-up"></span></span>
							</button>
							<div class="pjLbs11-act">
								<input type="submit" id="pjLbsBtnReserve_<?php echo $v['id'];?>" value="<?php __('front_btn_reserve');?>"<?php echo $is_selected ? '' : ' disabled="disabled"';?> class="btn btn-primary btn-block pjLbsBtnReserve">
							</div>
						</div>
						<div class="pjLbs11-ov">
							<div class="pjLbs11-ovh">
								<span><?php __('front_choose_service');?></span>
								<button type="button" class="pjLbs11-close pjLbs11Close" aria-label="<?php echo pjSanitize::html(__('front_close_services', true));?>"><span class="glyphicon glyphicon-remove"></span></button>
							</div>
							<div class="pjLbs11-pills">
								<?php
								foreach($service_arr as $service)
								{
									$on = isset($STORE['fleet_id']) && isset($STORE['service_id']) && $STORE['fleet_id'] == $v['id'] && $STORE['service_id'] == $service['id'];
									?>
									<button type="button" class="pjLbs11-pill pjLbs11Pill<?php echo $on ? ' on' : NULL;?>" data-service="<?php echo $service['id'];?>" data-price="<?php echo pjSanitize::html(pjUtil::formatCurrencySign($service['price'], $tpl['option_arr']['o_currency']));?>" title="<?php echo pjSanitize::html($service['name']);?>"><span class="pjLbs11-pn"><?php echo pjSanitize::html($service['name']);?></span><span class="pjLbs11-pp"><?php echo pjUtil::formatCurrencySign($service['price'], $tpl['option_arr']['o_currency']);?></span></button>
									<?php
								}
								?>
							</div>
							<select name="service_id" class="pjLbs11-sr pjLbsServiceSelector" data-fleet_id="<?php echo $v['id'];?>" tabindex="-1" aria-hidden="true">
								<option value="">--- <?php __('front_choose');?> ---</option>
								<?php
								foreach($service_arr as $service)
								{
									?>
									<option value="<?php echo $service['id'];?>"<?php echo isset($STORE['fleet_id']) && isset($STORE['service_id']) ? ( $STORE['fleet_id'] == $v['id'] && $STORE['service_id'] == $service['id'] ? ' selected="selected"' : NULL) : NULL;?>><?php echo pjSanitize::html($service['name']);?></option>
									<?php
								}
								?>
							</select>
							<?php
							foreach($service_arr as $service)
							{
								?>
								<div id="pjLbsPriceLabel_<?php echo $service['id'];?>" class="pjLbs-price pjLbs-price-<?php echo $v['id'];?>" style="display:none;"><?php __('front_price');?>: <strong><?php echo pjUtil::formatCurrencySign($service['price'], $tpl['option_arr']['o_currency']);?></strong></div>
								<?php
							}
							?>
						</div>
						<?php
					}
				echo $has_services ? '</form>' : '</div>';
				?>
			</div>
			<?php
		}
		?>
		</div>
		<?php
	}else{
		?>
		<div class="pjLbs-box"><?php __('front_no_fleet_found');?></div>
		<?php
	}
	?>
</div><!-- /.pjLbs-body -->
