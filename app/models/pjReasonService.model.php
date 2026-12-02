<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjReasonServiceModel extends pjAppModel
{
	protected $primaryKey = null;
	
	protected $table = 'reasons_services';
	
	protected $schema = array(
		array('name' => 'reason_id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'service_id', 'type' => 'int', 'default' => ':NULL')
	);
	
	public static function factory($attr=array())
	{
		return new pjReasonServiceModel($attr);
	}
}
?>