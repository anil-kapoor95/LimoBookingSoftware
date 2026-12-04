<?php
include_once dirname(__FILE__) . '/elements/header.php';

$STORE = @$_SESSION[$controller->defaultStore];
$FORM = @$_SESSION[$controller->defaultForm];

$months = __('months', true);
$short_days = __('short_days', true);
ksort($months);
ksort($short_days);

$week_start = isset($tpl['option_arr']['o_week_start']) && in_array((int) $tpl['option_arr']['o_week_start'], range(0,6)) ? (int) $tpl['option_arr']['o_week_start'] : 0;
?>
<div class="pjLbs-body">
	<form id="pjLbsCheckoutForm_<?php echo $_GET['index'];?>" action="#" method="post" class="pjLbsCheckoutForm">
		<input type="hidden" name="lbs_checkout" value="1" />
		<div id="pjLbsCalendarLocale" style="display: none;" data-months="<?php echo implode("_", $months);?>" data-days="<?php echo implode("_", $short_days);?>" data-fday="<?php echo $week_start;?>"></div>
		<?php
		if($pjLbsIs11)
		{
			$pjLbsImg = NULL;
			if(isset($tpl['fleet_arr']['thumb_path']) && !empty($tpl['fleet_arr']['thumb_path']) && file_exists(PJ_INSTALL_PATH . $tpl['fleet_arr']['thumb_path']))
			{
				$pjLbsImg = PJ_INSTALL_URL . $tpl['fleet_arr']['thumb_path'];
			}
			?>
			<div class="pjLbs-box pjLbs11-sum">
				<div class="pjLbs11-sum-img">
					<?php
					if($pjLbsImg !== NULL){ ?><img src="<?php echo $pjLbsImg;?>" alt="<?php echo pjSanitize::html($tpl['fleet_arr']['fleet']);?>"><?php }
					else { include dirname(__FILE__) . '/theme11/elements/car.php'; }
					?>
				</div>
				<div class="pjLbs11-sum-main">
					<h3><?php echo pjSanitize::html($tpl['fleet_arr']['fleet']);?></h3>
					<p><?php echo pjSanitize::html($tpl['service_arr']['name']);?> &middot; <a href="#" class="pjLbsBtnBack" data-load="loadFleets"><?php __('front_change');?></a></p>
					<ul class="pjLbs-car-meta">
						<li><span class="glyphicon glyphicon-user"></span> <strong><?php echo pjSanitize::clean($tpl['fleet_arr']['passengers']);?></strong></li>
						<li><span class="glyphicon glyphicon-briefcase"></span> <strong><?php echo pjSanitize::clean($tpl['fleet_arr']['luggage']);?></strong></li>
					</ul>
				</div>
				<div class="pjLbs11-sum-price"><?php echo pjUtil::formatCurrencySign($tpl['service_arr']['price'], $tpl['option_arr']['o_currency']);?></div>
			</div>
			<div class="pjLbs11-cols">
			<div class="pjLbs11-left">
			<?php
		}else{
		?>
		<div class="pjLbs-box">
			<div class="pjLbs-box-title"><?php echo pjSanitize::html($tpl['fleet_arr']['fleet']);?></div><!-- /.pjLbs-box-title -->
			<?php
			$image = PJ_INSTALL_URL . PJ_IMG_PATH . 'backend/default-limo.svg';
			if(isset($tpl['fleet_arr']['thumb_path']) && !empty($tpl['fleet_arr']['thumb_path']) && file_exists(PJ_INSTALL_PATH . $tpl['fleet_arr']['thumb_path']))
			{
				$image = PJ_INSTALL_URL . $tpl['fleet_arr']['thumb_path'];
			} 
			?>
			<div class="row">
				<?php
				if($image != NULL)
				{
					?>
					<div class="col-sm-3 col-xs-12">
						<div class="pjLbs-car-image">
							<img src="<?php echo $image;?>" alt="" class="img-responsive">
						</div><!-- /.pjLbs-car-image -->
		
						<ul class="pjLbs-car-meta">
							<li><span class="glyphicon glyphicon-user"></span> <strong><?php echo pjSanitize::clean($tpl['fleet_arr']['passengers']);?></strong></li>
							<li><span class="glyphicon glyphicon-briefcase"></span> <strong><?php echo pjSanitize::clean($tpl['fleet_arr']['luggage']);?></strong></li>
						</ul><!-- /.pjLbs-car-meta -->		
					</div><!-- /.col-md-3 -->
		
					<div class="col-sm-9 col-xs-12">
						<div class="pjLbs-car-desc">
							<div class="pjLbs-car-title"><?php echo pjSanitize::html($tpl['service_arr']['name']);?> (<?php echo pjUtil::formatCurrencySign($tpl['service_arr']['price'], $tpl['option_arr']['o_currency']);?>)</div><!-- /.pjLbs-car-title -->
		
							<div class="pjLbs-car-info"><?php echo nl2br(pjSanitize::clean($tpl['fleet_arr']['description']));?></div><!-- /.pjLbs-car-info -->
						</div><!-- /.pjLbs-car-desc -->		
					</div><!-- /.col-md-3 -->
					<?php
				} else {
					?>
					<div class="col-sm-12 col-xs-12">
						<div class="pjLbs-car-desc">
							<div class="pjLbs-car-title"><?php echo pjSanitize::html($tpl['service_arr']['name']);?> (<?php echo pjUtil::formatCurrencySign($tpl['service_arr']['price'], $tpl['option_arr']['o_currency']);?>)</div><!-- /.pjLbs-car-title -->
		
							<div class="pjLbs-car-info"><?php echo nl2br(pjSanitize::clean($tpl['fleet_arr']['description']));?></div><!-- /.pjLbs-car-info -->
						</div><!-- /.pjLbs-car-desc -->		
					</div><!-- /.col-md-3 -->
					<?php
				}
				?>
				
			</div>
		</div>
		<?php } ?>
		<?php if($pjLbsIs11){ ?>
		<div class="pjLbs-box pjLbs11-bd">
			<div class="pjLbs-box-title"><?php __('front_booking_details');?></div>
			<div class="pjLbs11-bd-grid">
				<div class="pjLbs11-fld pjLbs11-span2">
					<label class="control-label"><?php __('front_date_time');?><span class="pjLbs11-req" aria-hidden="true">*</span></label>
					<div class="pjLbs11-pair">
						<div class="form-group">
							<div class="input-group date-pick">
								<span class="input-group-addon"><span class="glyphicon glyphicon-calendar" aria-hidden="true"></span></span>
								<input type="text" name="booking_date" value="<?php echo isset($FORM['booking_date']) ? $FORM['booking_date'] : NULL;?>" class="form-control required" readonly="readonly" aria-required="true" data-msg-required="<?php __('front_required_field');?>"/>
							</div>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div>
						<div class="form-group">
							<div class="input-group time-pick">
								<span class="input-group-addon"><span class="glyphicon glyphicon-time" aria-hidden="true"></span></span>
								<input type="text" name="booking_time" value="<?php echo isset($FORM['booking_time']) ? $FORM['booking_time'] : NULL;?>" class="form-control required" readonly aria-required="true" data-msg-required="<?php __('front_required_field');?>"/>
							</div>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div>
					</div>
				</div>

				<div class="pjLbs11-fld pjLbs11-span2 pjLbs11-tp">
				<div class="pjLbs11-fld pjLbs11-trip">
					<div class="pjLbs11-seg" role="radiogroup">
						<label><input name="is_single" type="radio" class="pjLbsRadio" value="F"<?php echo isset($FORM['is_single']) ? ($FORM['is_single'] == 'F' ? ' checked="checked"' : NULL ) : ' checked="checked"';?>><span><?php __('front_round_trip');?></span></label>
						<label><input name="is_single" type="radio" class="pjLbsRadio" value="T"<?php echo isset($FORM['is_single']) ? ($FORM['is_single'] == 'T' ? ' checked="checked"' : NULL ) : NULL;?>><span><?php __('front_one_way');?></span></label>
					</div>
				</div>
				<div class="pjLbs11-fld pjLbs11-pax">
					<label class="control-label"><?php __('front_passengers');?><span class="pjLbs11-req" aria-hidden="true">*</span></label>
					<div class="form-group">
						<div class="btn-group pjLbs-spinner" role="group">
							<button type="button" class="btn pjLbs-spinner pjLbs-spinner-down">-</button>
							<input type="text" name="passengers" class="pjLbs-spinner-result required" maxlength="3" value="<?php echo isset($FORM['passengers']) ? $FORM['passengers'] : 1;?>" data-max="<?php echo (int) $tpl['fleet_arr']['passengers'];?>" inputmode="numeric" pattern="[0-9]*" autocomplete="off" data-msg-pax-invalid="<?php echo pjSanitize::html(__('front_passengers_invalid', true));?>" data-msg-pax-max="<?php echo pjSanitize::html(str_replace('%s', (int) $tpl['fleet_arr']['passengers'], __('front_passengers_max', true)));?>" aria-required="true" data-msg-required="<?php __('front_required_field');?>">
							<button type="button" class="btn pjLbs-spinner pjLbs-spinner-up">+</button>
						</div>
						<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					</div>
				</div>
				</div>

				<div class="pjLbs11-fld pjLbs11-span2 form-group">
					<label id="pjLbsOneWayTitle" class="control-label" style="display:<?php echo isset($FORM['is_single']) ? ($FORM['is_single'] == 'T' ? 'block' : 'none' ) : 'none';?>;"><?php __('front_pickup_address');?><span class="pjLbs11-req" aria-hidden="true">*</span></label>
					<label id="pjLbsRoundTripTitle" class="control-label" style="display:<?php echo isset($FORM['is_single']) ? ($FORM['is_single'] == 'F' ? 'block' : 'none' ) : 'block';?>;"><?php __('front_pickup_dropoff_location');?><span class="pjLbs11-req" aria-hidden="true">*</span></label>
					<div class="pjLbs11-inp pjLbs11-inp-pin">
						<input type="text" id="pickup_address_<?php echo $_GET['index'];?>" name="pickup_address" value="<?php echo isset($FORM['pickup_address']) ? pjSanitize::clean($FORM['pickup_address']) : NULL;?>" class="form-control required" autocomplete="off" aria-required="true" data-msg-required="<?php __('front_required_field');?>">
					</div>
					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
				</div>

				<div class="pjLbs11-fld pjLbs11-span2 form-group pjLbsDestinationBox" style="display: <?php echo isset($FORM['is_single']) ? ($FORM['is_single'] == 'T' ? 'block' : 'none' ) : 'none';?>">
					<label class="control-label"><?php __('front_dropoff_location');?><span class="pjLbs11-req" aria-hidden="true">*</span></label>
					<div class="pjLbs11-inp pjLbs11-inp-pin">
						<input type="text" id="return_address_<?php echo $_GET['index'];?>" name="return_address" value="<?php echo isset($FORM['return_address']) ? pjSanitize::clean($FORM['return_address']) : NULL;?>" class="form-control<?php echo isset($FORM['is_single']) ? ($FORM['is_single'] == 'T' ? ' required' : '' ) : ' required';?>" autocomplete="off" data-msg-required="<?php __('front_required_field');?>">
					</div>
					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
				</div>

				<?php if(isset($tpl['reason_arr']) && !empty($tpl['reason_arr'])){ ?>
				<div class="pjLbs11-fld pjLbs11-span2">
					<label class="control-label"><?php __('front_reason_for_hire');?><span class="pjLbs11-req" aria-hidden="true">*</span></label>
					<div class="form-group">
						<select name="reason_id" class="form-control required" aria-required="true" data-msg-required="<?php __('front_required_field');?>">
							<option value="">-- <?php __('front_choose')?> --</option>
							<?php foreach($tpl['reason_arr'] as $k => $v){ ?><option value="<?php echo $v['id'];?>"<?php echo isset($FORM['reason_id']) ? ($FORM['reason_id'] == $v['id'] ? ' selected="selected"' : NULL) : NULL;?>><?php echo pjSanitize::html($v['name']);?></option><?php } ?>
						</select>
						<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					</div>
				</div>
				<?php } ?>
				<?php if (in_array($tpl['option_arr']['o_bf_include_notes'], array(2, 3))){ ?>
				<div class="pjLbs11-fld pjLbs11-span2 form-group">
					<label class="control-label"><?php __('front_notes');?><?php if($tpl['option_arr']['o_bf_include_notes'] == 3){ ?><span class="pjLbs11-req" aria-hidden="true">*</span><?php } ?></label>
					<textarea name="c_notes" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_notes'] == 3) ? ' required' : NULL; ?>" cols="30" rows="3" data-msg-required="<?php __('front_required_field');?>"><?php echo isset($FORM['c_notes']) ? pjSanitize::clean($FORM['c_notes']) : null;?></textarea>
					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
				</div>
				<?php } ?>
			</div>
		</div>
		<?php } else { ?>
		<div class="pjLbs-box">
			<div class="pjLbs-box-title"><?php __('front_booking_details');?></div><!-- /.pjLbs-box-title -->

			<div class="row">
				<div class="col-sm-6 col-xs-12">
					<label class="control-label"><?php __('front_date_time');?></label>

					<div class="row">
						<div class="col-md-6 col-sm-7 col-xs-12">
							<div class="form-group">
								<div class="input-group date-pick">
									<span class="input-group-addon">
										<span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
									</span>
			
									<input type="text" name="booking_date" value="<?php echo isset($FORM['booking_date']) ? $FORM['booking_date'] : NULL;?>" class="form-control required" readonly="readonly" data-msg-required="<?php __('front_required_field');?>"/>
								</div>
								<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div><!-- /.form-group -->
						</div><!-- /.col-sm-6 -->

						<div class="col-md-6 col-sm-5 col-xs-12">
							<div class="form-group">
								<div class="input-group time-pick">
									<span class="input-group-addon">
										<span class="glyphicon glyphicon-time" aria-hidden="true"></span>
									</span>

									<input type="text" name="booking_time" value="<?php echo isset($FORM['booking_time']) ? $FORM['booking_time'] : NULL;?>" class="form-control required" readonly data-msg-required="<?php __('front_required_field');?>"/>
								</div>
								<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div><!-- /.form-group -->
						</div><!-- /.col-sm-6 -->
					</div><!-- /.row -->

					<div class="row">
						<div class="col-sm-4 col-xs-12">
							<div class="form-group">
								<div class="radio">
									<label><input name="is_single" type="radio" class="pjLbsRadio" value="F"<?php echo isset($FORM['is_single']) ? ($FORM['is_single'] == 'F' ? ' checked="checked"' : NULL ) : ' checked="checked"';?>> <?php __('front_round_trip');?></label>
								</div>
							</div><!-- /.form-group -->
						</div><!-- /.col-sm-3 -->
						<div class="col-sm-4 col-xs-12">
							<div class="form-group">
								<div class="radio">
									<label><input name="is_single" type="radio" class="pjLbsRadio" value="T"<?php echo isset($FORM['is_single']) ? ($FORM['is_single'] == 'T' ? ' checked="checked"' : NULL ) : NULL;?>> <?php __('front_one_way');?></label>
								</div>
							</div><!-- /.form-group -->
						</div><!-- /.col-sm-3 -->
					</div><!-- /.row -->
					
					<div class="form-group">
						<label id="pjLbsOneWayTitle" class="control-label" style="display:<?php echo isset($FORM['is_single']) ? ($FORM['is_single'] == 'T' ? 'block' : 'none' ) : 'none';?>;"><?php __('front_pickup_address');?></label>
						<label id="pjLbsRoundTripTitle" class="control-label" style="display:<?php echo isset($FORM['is_single']) ? ($FORM['is_single'] == 'F' ? 'block' : 'none' ) : 'block';?>;"><?php __('front_pickup_dropoff_location');?></label>
						<input type="text" id="pickup_address_<?php echo $_GET['index'];?>" name="pickup_address" value="<?php echo isset($FORM['pickup_address']) ? pjSanitize::clean($FORM['pickup_address']) : NULL;?>" class="form-control required" data-msg-required="<?php __('front_required_field');?>">
						<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					</div><!-- /.form-group -->

					<div class="form-group pjLbsDestinationBox" style="display: <?php echo isset($FORM['is_single']) ? ($FORM['is_single'] == 'T' ? 'block' : 'none' ) : 'none';?>">
						<label class="control-label"><?php __('front_dropoff_location');?></label>

						<input type="text" id="return_address_<?php echo $_GET['index'];?>" name="return_address" value="<?php echo isset($FORM['return_address']) ? pjSanitize::clean($FORM['return_address']) : NULL;?>" class="form-control<?php echo isset($FORM['is_single']) ? ($FORM['is_single'] == 'T' ? ' required' : '' ) : ' required';?>" data-msg-required="<?php __('front_required_field');?>">
						<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					</div><!-- /.form-group -->
				</div><!-- /.col-sm-6 -->
				
				<div class="col-sm-6 col-xs-12">
					<div class="row">
						<?php
						if(isset($tpl['reason_arr']) && !empty($tpl['reason_arr']))
						{ 
							?>
							<div class="col-md-6 col-sm-8 col-xs-12">
								<label><?php __('front_reason_for_hire');?></label>
	
								<div class="form-group">
									<select name="reason_id" class="form-control required" data-msg-required="<?php __('front_required_field');?>">
										<option value="">-- <?php __('front_choose')?> --</option>
										<?php
										foreach($tpl['reason_arr'] as $k => $v)
										{
											?><option value="<?php echo $v['id'];?>"<?php echo isset($FORM['reason_id']) ? ($FORM['reason_id'] == $v['id'] ? ' selected="selected"' : NULL) : NULL;?>><?php echo pjSanitize::html($v['name']);?></option><?php
										} 
										?>
									</select>
									<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
								</div><!-- /.form-group -->
							</div><!-- /.col-sm-6 -->
							<?php
						} 
						?>

						<div class="col-md-6 col-sm-8 col-xs-12">
							<label><?php __('front_passengers');?></label>

							<div class="form-group">
								<div class="input-group">
									<span class="input-group-addon">
										<span class="glyphicon glyphicon-user" aria-hidden="true"></span>
									</span>

									<div class="btn-group pjLbs-spinner" role="group" aria-label="...">
	            						<button type="button" class="btn pjLbs-spinner pjLbs-spinner-down">-</button>

										<input type="text" name="passengers" class="pjLbs-spinner-result" maxlength="3" value="<?php echo isset($FORM['passengers']) ? $FORM['passengers'] : 1;?>" data-max="<?php echo (int) $tpl['fleet_arr']['passengers'];?>" inputmode="numeric" pattern="[0-9]*" autocomplete="off" data-msg-pax-invalid="<?php echo pjSanitize::html(__('front_passengers_invalid', true));?>" data-msg-pax-max="<?php echo pjSanitize::html(str_replace('%s', (int) $tpl['fleet_arr']['passengers'], __('front_passengers_max', true)));?>">

										<button type="button" class="btn pjLbs-spinner pjLbs-spinner-up">+</button>
									</div>
								</div>
							</div><!-- /.form-group -->
						</div><!-- /.col-sm-6 -->
					</div><!-- /.row -->
					<?php
					if (in_array($tpl['option_arr']['o_bf_include_notes'], array(2, 3)))
					{ 
						?>
						<div class="form-group">
							<label class="control-label"><?php __('front_notes');?></label>
	
							<textarea name="c_notes" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_notes'] == 3) ? ' required' : NULL; ?>" cols="30" rows="10" data-msg-required="<?php __('front_required_field');?>"><?php echo isset($FORM['c_notes']) ? pjSanitize::clean($FORM['c_notes']) : null;?></textarea>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<?php
					} 
					?>
				</div><!-- /.col-sm-6 -->
				
			</div><!-- /.row -->
		</div><!-- /.pjLbs-car -->
		<?php } ?>

		<?php if(!$pjLbsIs11){ ?>
		<div class="row">
			<div class="col-sm-6 col-xs-12">
		<?php } ?>
				<div class="pjLbs-box">
					<div class="pjLbs-box-title"><?php __('front_personal_details');?></div><!-- /.pjLbs-box-title -->
					<?php if($pjLbsIs11){ ?><div class="pjLbs11-pgrid"><?php } ?>
					<?php
					if(!$controller->isFrontLogged())
					{
						$login_message = __('front_login_message', true);
						$login_message = str_replace("{STAG}", '<a href="#" class="pjCssLogin">', $login_message);
						$login_message = str_replace("{ETAG}", '</a>', $login_message);
						?>
						<div class="row">
							<div class="col-sm-12">
								<div class="form-group"><label><?php echo $login_message;?></label></div>
							</div>
						</div>
						<?php
					}else{
						$logout_message = __('front_logout_message', true);
						$logout_message = str_replace("{STAG}", '<a href="#" class="pjCssLogout">', $logout_message);
						$logout_message = str_replace("{ETAG}", '</a>', $logout_message);
						?>
						<div class="row">
							<div class="col-sm-12">
								<div class="form-group"><label><?php echo $logout_message;?></label></div>
							</div>
						</div>
						<?php
					}
					$CLIENT = $controller->isFrontLogged() ? $_SESSION[$controller->defaultFrontClient] : array();
					
					if (in_array($tpl['option_arr']['o_bf_include_title'], array(2, 3)))
					{
						?>
						<div class="form-group">
							<label><?php __('front_title'); ?></label>
	
							<select name="c_title" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_title'] == 3) ? ' required' : NULL; ?>" data-msg-required="<?php __('front_required_field');?>">
								<option value="">----</option>
								<?php
								$title_arr = pjUtil::getTitles();
								$name_titles = __('personal_titles', true, false);
								foreach ($title_arr as $v)
								{
									?><option value="<?php echo $v; ?>"<?php echo isset($FORM['c_title']) && $FORM['c_title'] == $v ? ' selected="selected"' : (isset($CLIENT['title']) ? ($CLIENT['title'] == $v ? ' selected="selected"' : NULL ) : NULL); ?>><?php echo $name_titles[$v]; ?></option><?php
								}
								?>
							</select>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<?php
					} 
					if (in_array($tpl['option_arr']['o_bf_include_fname'], array(2, 3))){
						?>
						<div class="form-group">
							<label><?php __('front_fname'); ?></label>
							
							<input type="text" name="c_fname" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_fname'] == 3) ? ' required' : NULL; ?>" value="<?php echo isset($FORM['c_fname']) ? pjSanitize::clean($FORM['c_fname']) : (isset($CLIENT['fname']) ? pjSanitize::clean($CLIENT['fname']) : NULL);?>" data-msg-required="<?php __('front_required_field');?>"/>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<?php
					}
					if (in_array($tpl['option_arr']['o_bf_include_lname'], array(2, 3))){
						?>
						<div class="form-group">
							<label><?php __('front_lname'); ?></label>
							
							<input type="text" name="c_lname" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_lname'] == 3) ? ' required' : NULL; ?>" value="<?php echo isset($FORM['c_lname']) ? pjSanitize::clean($FORM['c_lname']) : (isset($CLIENT['lname']) ? pjSanitize::clean($CLIENT['lname']) : NULL);?>" data-msg-required="<?php __('front_required_field');?>"/>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<?php
					}
					if (in_array($tpl['option_arr']['o_bf_include_phone'], array(2, 3))){
						?>
						<div class="form-group">
							<label><?php __('front_phone'); ?></label>
							
							<input type="text" name="c_phone" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_phone'] == 3) ? ' required' : NULL; ?>" value="<?php echo isset($FORM['c_phone']) ? pjSanitize::clean($FORM['c_phone']) : (isset($CLIENT['phone']) ? pjSanitize::clean($CLIENT['phone']) : NULL);?>" data-msg-required="<?php __('front_required_field');?>"/>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<?php
					}
					if (in_array($tpl['option_arr']['o_bf_include_email'], array(2, 3))){
						?>
						<div class="form-group">
							<label><?php __('front_email'); ?></label>
							
							<input type="text" name="c_email" class="form-control email<?php echo ($tpl['option_arr']['o_bf_include_email'] == 3) ? ' required' : NULL; ?>" value="<?php echo isset($FORM['c_email']) ? pjSanitize::clean($FORM['c_email']) : (isset($CLIENT['email']) ? pjSanitize::clean($CLIENT['email']) : NULL);?>" data-msg-required="<?php __('front_required_field');?>" data-msg-email="<?php __('front_email_validation');?>"/>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<?php
					}
					if (in_array($tpl['option_arr']['o_bf_include_company'], array(2, 3))){
						?>
						<div class="form-group">
							<label><?php __('front_company'); ?></label>
							
							<input type="text" name="c_company" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_company'] == 3) ? ' required' : NULL; ?>" value="<?php echo isset($FORM['c_company']) ? pjSanitize::clean($FORM['c_company']) : (isset($CLIENT['company']) ? pjSanitize::clean($CLIENT['company']) : NULL);?>" data-msg-required="<?php __('front_required_field');?>"/>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<?php
					}
					if (in_array($tpl['option_arr']['o_bf_include_address'], array(2, 3))){
						?>
						<div class="form-group">
							<label><?php __('front_address'); ?></label>
							
							<input type="text" name="c_address" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_address'] == 3) ? ' required' : NULL; ?>" value="<?php echo isset($FORM['c_address']) ? pjSanitize::clean($FORM['c_address']) : (isset($CLIENT['address']) ? pjSanitize::clean($CLIENT['address']) : NULL);?>" data-msg-required="<?php __('front_required_field');?>"/>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<?php
					}
					if (in_array($tpl['option_arr']['o_bf_include_city'], array(2, 3))){
						?>
						<div class="form-group">
							<label><?php __('front_city'); ?></label>
							
							<input type="text" name="c_city" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_city'] == 3) ? ' required' : NULL; ?>" value="<?php echo isset($FORM['c_city']) ? pjSanitize::clean($FORM['c_city']) : (isset($CLIENT['city']) ? pjSanitize::clean($CLIENT['city']) : NULL);?>" data-msg-required="<?php __('front_required_field');?>"/>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<?php
					}
					if (in_array($tpl['option_arr']['o_bf_include_state'], array(2, 3))){
						?>
						<div class="form-group">
							<label><?php __('front_state'); ?></label>
							
							<input type="text" name="c_state" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_state'] == 3) ? ' required' : NULL; ?>" value="<?php echo isset($FORM['c_state']) ? pjSanitize::clean($FORM['c_state']) : (isset($CLIENT['state']) ? pjSanitize::clean($CLIENT['state']) : NULL);?>" data-msg-required="<?php __('front_required_field');?>"/>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<?php
					}
					if (in_array($tpl['option_arr']['o_bf_include_zip'], array(2, 3))){
						?>
						<div class="form-group">
							<label><?php __('front_zip'); ?></label>
							
							<input type="text" name="c_zip" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_zip'] == 3) ? ' required' : NULL; ?>" value="<?php echo isset($FORM['c_zip']) ? pjSanitize::clean($FORM['c_zip']) : (isset($CLIENT['zip']) ? pjSanitize::clean($CLIENT['zip']) : NULL);?>" data-msg-required="<?php __('front_required_field');?>"/>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<?php
					}
					if (in_array($tpl['option_arr']['o_bf_include_country'], array(2, 3)))
					{
						?>
						<div class="form-group">
							<label><?php __('front_country'); ?></label>
							
							<select name="c_country" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_country'] == 3) ? ' required' : NULL; ?>" data-msg-required="<?php __('front_required_field');?>">
								<option value="">----</option>
								<?php
								foreach ($tpl['country_arr'] as $v)
								{
									?><option value="<?php echo $v['id']; ?>"<?php echo isset($FORM['c_country']) ? ($FORM['c_country'] == $v['id'] ? ' selected="selected"' : NULL) : (isset($CLIENT['country_id']) ? ($CLIENT['country_id'] == $v['id'] ? ' selected="selected"' : NULL) : NULL) ; ?>><?php echo $v['country_title']; ?></option><?php
								}
								?>
							</select>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<?php
					}
					
					if($tpl['option_arr']['o_payment_disable'] == 'No')
					{
						?>
						
						<div class="form-group">
							<label><?php __('front_payment_medthod'); ?></label>
							
							<?php
							if($pjLbsIs11)
							{
								?>
								<div class="pjLbs11-pay">
									<?php
									foreach (__('payment_methods', true, false) as $k => $v)
									{
										if($tpl['option_arr']['o_allow_' . $k] == 'Yes')
										{
											?><button type="button" class="pjLbs11PayTile<?php echo isset($FORM['payment_method']) && $FORM['payment_method'] == $k ? ' on' : NULL;?>" data-value="<?php echo $k;?>"><i></i><?php echo $v;?></button><?php
										}
									}
									?>
								</div>
								<?php
							}
							?>
							<select id="trPaymentMethod_<?php echo $_GET['index'];?>" name="payment_method" class="form-control required" data-msg-required="<?php __('front_required_field');?>">
								<option value="">----</option>
								<?php
								foreach (__('payment_methods', true, false) as $k => $v)
								{
									if($tpl['option_arr']['o_allow_' . $k] == 'Yes')
									{
										?><option value="<?php echo $k; ?>"<?php echo isset($FORM['payment_method']) && $FORM['payment_method'] == $k ? ' selected="selected"' : NULL; ?>><?php echo $v; ?></option><?php
									}
								}
								?>
							</select>
							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
						</div><!-- /.form-group -->
						<div class="form-group pjLbsBankWrap" style="display: <?php echo @$FORM['payment_method'] != 'bank' ? 'none' : NULL; ?>">
							<label><?php __('front_bank_account')?></label>
							
							<div class="text-muted"><strong><?php echo !empty($tpl['option_arr']['o_bank_account']) ? nl2br(pjSanitize::html($tpl['option_arr']['o_bank_account'])) : ''; ?></strong></div>
						</div>
						<div class="pjLbsCcWrap" style="display: <?php echo isset($FORM['payment_method']) && $FORM['payment_method'] == 'creditcard' ? 'block' : 'none'; ?>">
							<div class="form-group">
								<label><?php __('front_cc_type')?></label>
								
								<select name="cc_type" class="form-control required" data-msg-required="<?php __('front_required_field'); ?>">
						    		<option value="">---</option>
						    		<?php
									foreach (__('cc_types', true) as $k => $v)
									{
										?><option value="<?php echo $k; ?>"<?php echo @$FORM['cc_type'] != $k ? NULL : ' selected="selected"'; ?>><?php echo $v; ?></option><?php
									}
									?>
						    	</select>
						    	<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div>
							<div class="form-group">
								<label><?php __('front_cc_num')?></label>
								
								<input type="text" name="cc_num" class="form-control required" value="<?php echo pjSanitize::html(@$FORM['cc_num']); ?>"  autocomplete="off" data-msg-required="<?php __('front_required_field'); ?>"/>
						    	<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div>
							<div class="form-group">
								<label><?php __('front_cc_code')?></label>
								
								<input type="text" name="cc_code" class="form-control required" value="<?php echo pjSanitize::html(@$FORM['cc_code']); ?>"  autocomplete="off" data-msg-required="<?php __('front_required_field'); ?>"/>
						    	<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div>
							<div class="form-group">
								<label><?php __('front_cc_exp')?></label>
								<div class="row">
									<div class="col-sm-7">
										<?php
										$rand = rand(1, 99999);
										$time = pjTime::factory()
											->attr('name', 'cc_exp_month')
											->attr('id', 'cc_exp_month_' . $rand)
											->attr('class', 'form-control required')
											->prop('format', 'F');
										if (isset($FORM['cc_exp_month']) && !is_null($FORM['cc_exp_month']))
										{
											$time->prop('selected', $FORM['cc_exp_month']);
										}
										echo $time->month();
										?>
									</div>
									<div class="col-sm-5">
										<?php
										$time = pjTime::factory()
											->attr('name', 'cc_exp_year')
											->attr('id', 'cc_exp_year_' . $rand)
											->attr('class', 'form-control required')
											->prop('left', 0)
											->prop('right', 10);
										if (isset($FORM['cc_exp_year']) && !is_null($FORM['cc_exp_year']))
										{
											$time->prop('selected', $FORM['cc_exp_year']);
										}
										echo $time->year();
										?>
									</div>
								</div>
							</div>
						</div>
						<?php
					}
					if (in_array($tpl['option_arr']['o_bf_include_captcha'], array(2, 3)))
					{
						?>
						<div class="form-group">
							<label><?php __('front_captcha'); ?></label>
	
							<div class="row">
								<div class="col-sm-6 col-xs-12">
									<div class="form-group">
										<input type="text" name="captcha" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_captcha'] == 3) ? ' required' : NULL; ?>" autocomplete="off" data-msg-required="<?php __('front_required_field'); ?>" data-msg-remote="<?php __('front_incorrect_captcha');?>"/>
										<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
									</div><!-- /.form-group -->
								</div><!-- /.col-sm-6 -->
	
								<div class="col-sm-4 col-xs-12">
									<img id="pjLbsImage_<?php echo $_GET['index']?>" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontEnd&amp;action=pjActionCaptcha&amp;rand=<?php echo rand(1, 99999); ?><?php echo isset($_GET['session_id']) ? '&session_id=' . $_GET['session_id'] : NULL;?>" alt="Captcha" style="vertical-align: middle; cursor: pointer">
								</div><!-- /.col-sm-6 -->
							</div><!-- /.row -->
						</div><!-- /.form-group -->
						<?php
					} 
					?>

					<div class="form-group">
						<div class="checkbox">
							<label><input type="checkbox" name="terms" class="required" data-msg-required="<?php __('front_required_field'); ?>"/>  <?php __('front_agree');?> <a href="#" class="pjTbModalTrigger" data-pj-toggle="modal" data-pj-target="#pjNcbTermModal" data-title="<?php __('front_terms_title');?>"><?php __('front_terms_conditions');?></a></label>
						</div>
						<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					</div><!-- /.form-group -->
					<?php if($pjLbsIs11){ ?></div><!-- /.pjLbs11-pgrid --><?php } ?>
				</div><!-- /.pjLbs-car -->							
		<?php if($pjLbsIs11){ ?>
			</div><!-- /.pjLbs11-left -->
			<div class="pjLbs11-right">
		<?php }else{ ?>
			</div><!-- /.col-sm-6 -->

			<div class="col-sm-6 col-xs-12">
		<?php } ?>
				<?php
				if(in_array($tpl['option_arr']['o_bf_include_airline_company'], array(2, 3)) || 
				   in_array($tpl['option_arr']['o_bf_include_flight_number'], array(2, 3)) ||
				   in_array($tpl['option_arr']['o_bf_include_flight_time'], array(2, 3)) ||
				   in_array($tpl['option_arr']['o_bf_include_termial'], array(2, 3))
				  ){
					?>
					<div class="pjLbs-box">
						<div class="pjLbs-box-title"><?php __('front_flight_details');?></div><!-- /.pjLbs-box-title -->
						<div class="form-group">
							<span><?php __('front_flight_details_desc');?></span>
						</div>
						<?php
						if (in_array($tpl['option_arr']['o_bf_include_airline_company'], array(2, 3)))
						{
							?>
							<div class="form-group">
								<label><?php __('front_airline'); ?></label>
								
								<input type="text" name="c_airline_company" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_airline_company'] == 3) ? ' required' : NULL; ?>" value="<?php echo isset($FORM['c_airline_company']) ? pjSanitize::clean($FORM['c_airline_company']) : null;?>" data-msg-required="<?php __('front_required_field');?>"/>
								<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div><!-- /.form-group -->
							<?php
						}
						if (in_array($tpl['option_arr']['o_bf_include_flight_number'], array(2, 3)))
						{
							?>
							<div class="form-group">
								<label><?php __('front_flight_number'); ?></label>
								
								<input type="text" name="c_flight_number" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_flight_number'] == 3) ? ' required' : NULL; ?>" value="<?php echo isset($FORM['c_flight_number']) ? pjSanitize::clean($FORM['c_flight_number']) : null;?>" data-msg-required="<?php __('front_required_field');?>"/>
								<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div><!-- /.form-group -->
							<?php
						}
						
						if (in_array($tpl['option_arr']['o_bf_include_flight_time'], array(2, 3)) || in_array($tpl['option_arr']['o_bf_include_terminal'], array(2, 3)))
						{ 
							?>
							<div class="row">
								<?php
								if (in_array($tpl['option_arr']['o_bf_include_flight_time'], array(2, 3)))
								{ 
									?>
									<div class="col-md-6 col-sm-7 col-xs-12">
										<div class="form-group">
											<label class="control-label"><?php __('front_flight_time');?></label>
											<div class="input-group time-pick">
												<span class="input-group-addon">
													<span class="glyphicon glyphicon-time" aria-hidden="true"></span>
												</span>
			
												<input type="text" name="c_flight_time" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_flight_time'] == 3) ? ' required' : NULL; ?>" value="<?php echo isset($FORM['c_flight_time']) ? pjSanitize::clean($FORM['c_flight_time']) : null;?>" data-msg-required="<?php __('front_required_field');?>"/>
											</div>
											<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
										</div><!-- /.form-group -->
									</div><!-- /.col-sm-6 -->
									<?php
								}
								if (in_array($tpl['option_arr']['o_bf_include_terminal'], array(2, 3)))
								{ 
									?>
			
									<div class="col-md-6 col-sm-5 col-xs-12">
										<div class="form-group">
											<label><?php __('front_terminal'); ?></label>
											
											<input type="text" name="c_terminal" class="form-control<?php echo ($tpl['option_arr']['o_bf_include_terminal'] == 3) ? ' required' : NULL; ?>" value="<?php echo isset($FORM['c_terminal']) ? pjSanitize::clean($FORM['c_terminal']) : null;?>" data-msg-required="<?php __('front_required_field');?>"/>
											<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
										</div><!-- /.form-group -->
									</div><!-- /.col-sm-6 -->
									<?php
								} 
								?>
							</div><!-- /.row -->
							<?php
						}
					?>
					</div>
					<?php
				}
				?>
				<div id="pjLbsPriceBox" >
					<?php
					include_once dirname(__FILE__) . '/pjActionGetPrices.php';
					?>
				</div>
		<?php if($pjLbsIs11){ ?>
			</div><!-- /.pjLbs11-right -->
			</div><!-- /.pjLbs11-cols -->
		<?php }else{ ?>
			</div><!-- /.col-sm-6 -->
		</div><!-- /.row -->
		<?php } ?>

		<div class="pjLbs-body-actions">
			<div class="row">
				<div class="col-sm-3 col-xs-12">
					<a href="#" class="btn btn-secondary btn-block pjLbsBtnBack" data-load="loadFleets"><?php __('front_btn_back');?></a>
				</div><!-- /.col-sm-3 -->

				<div class="col-sm-3 col-sm-offset-6 col-xs-12">
					<input type="submit" value="<?php __('front_btn_preview');?>" class="btn btn-primary btn-block" >
				</div><!-- /.col-sm-3 -->
			</div><!-- /.row -->
		</div><!-- /.pjLbs-body-actions -->
		<?php
		if($pjLbsIs11)
		{
			?>
			<div class="pjLbs11-mbar">
				<div><small><?php __('front_total');?></small><b class="pjLbs11MbarTotal"><?php echo pjUtil::formatCurrencySign(number_format($tpl['price_arr']['total'], 2), $tpl['option_arr']['o_currency']);?></b></div>
				<input type="submit" value="<?php __('front_btn_preview');?>" class="btn btn-primary">
			</div>
			<?php
		}
		?>
	</form>
</div><!-- /.pjLbs-body -->