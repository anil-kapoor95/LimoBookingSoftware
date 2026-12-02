<select name="service_id" id="service_id" class="pj-form-field w300 required">
	<option value="">-- <?php __('lblChoose'); ?>--</option>
	<?php
	if(isset($tpl['service_arr']) && !empty($tpl['service_arr']))
	{
		foreach($tpl['service_arr'] as $k => $v)
		{
			?><option value="<?php echo $v['id']?>" data-price="<?php echo $v['price'];?>"><?php echo pjSanitize::html($v['name']);?></option><?php
		}
	} 
	?>
</select>