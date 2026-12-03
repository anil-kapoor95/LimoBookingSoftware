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
						/* no photo uploaded: show a themed car illustration instead of the grey placeholder */
						?>
						<svg class="pjLbs11-car" viewBox="0 0 300 150" aria-hidden="true"><ellipse cx="150" cy="138" rx="125" ry="7" fill="#000" opacity=".15"/><path d="M24 108 L30 84 Q34 74 48 72 L104 64 Q122 42 150 40 L196 40 Q222 44 238 64 L266 70 Q282 74 284 90 L286 108 Q286 118 276 118 L28 118 Q22 118 24 108Z" fill="#fff"/><path d="M114 64 Q128 50 150 48 L172 48 L172 64Z M182 48 L198 48 Q214 52 226 64 L182 64Z" fill="var(--t11-accent-dark)" opacity=".92"/><g fill="var(--t11-heading)"><circle cx="78" cy="118" r="17"/><circle cx="236" cy="118" r="17"/></g><g fill="var(--t11-soft)"><circle cx="78" cy="118" r="8"/><circle cx="236" cy="118" r="8"/></g><rect x="270" y="82" width="12" height="8" rx="3" fill="#ffe9a8"/></svg>
						<?php
					}
					?>
				</div>
				<div class="pjLbs11-body">
					<div class="pjLbs11-panel">
						<h3><?php echo pjSanitize::html($v['fleet']);?></h3>
						<div class="pjLbs11-chips">
							<span class="pjLbs11-chip"><span class="glyphicon glyphicon-user"></span> <?php echo pjSanitize::clean($v['passengers']);?></span>
							<span class="pjLbs11-chip"><span class="glyphicon glyphicon-briefcase"></span> <?php echo pjSanitize::clean($v['luggage']);?></span>
						</div>
						<p class="pjLbs11-desc"><?php echo nl2br(pjSanitize::clean($v['description']));?></p>
						<?php
						if(!empty($service_arr))
						{
							?>
							<form action="#" method="post" class="pjLbs11-form">
								<input type="hidden" name="fleet_id" value="<?php echo $v['id'];?>"/>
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
								<div class="pjLbs11-act">
									<input type="submit" id="pjLbsBtnReserve_<?php echo $v['id'];?>" value="<?php __('front_btn_reserve');?>"<?php echo $is_selected ? '' : ' disabled="disabled"';?> class="btn btn-primary btn-block pjLbsBtnReserve">
								</div>
							</form>
							<?php
						}
						?>
					</div>
				</div>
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
