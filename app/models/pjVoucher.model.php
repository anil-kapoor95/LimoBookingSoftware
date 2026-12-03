<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjVoucherModel extends pjAppModel
{
	protected $primaryKey = 'id';
	
	protected $table = 'vouchers';
	
	protected $schema = array(
		array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'code', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'type', 'type' => 'enum', 'default' => 'percent'),
		array('name' => 'discount', 'type' => 'decimal', 'default' => ':NULL'),
		array('name' => 'valid', 'type' => 'enum', 'default' => 'period'),
		array('name' => 'date_from', 'type' => 'date', 'default' => ':NULL'),
		array('name' => 'date_to', 'type' => 'date', 'default' => ':NULL'),
		array('name' => 'time_from', 'type' => 'time', 'default' => ':NULL'),
		array('name' => 'time_to', 'type' => 'time', 'default' => ':NULL'),
		array('name' => 'every', 'type' => 'enum', 'default' => ':NULL'),
		array('name' => 'status', 'type' => 'enum', 'default' => 'T'),
		array('name' => 'created', 'type' => 'datetime', 'default' => ':NOW()')
	);
	
	public static $weekdays = array('sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday');
	
	public static function factory($attr=array())
	{
		return new self($attr);
	}
	
	/**
	 * Voucher codes are case-insensitive: trimmed, upper-cased, whitespace removed.
	 */
	public static function normalize($code)
	{
		return strtoupper(preg_replace('/\s+/', '', trim((string) $code)));
	}
	
	public static function isValidFormat($code)
	{
		return $code !== '' && strlen($code) <= 50 && preg_match('/^[A-Z0-9_.\-]+$/', $code);
	}
	
	/**
	 * True when at least one active voucher exists (the voucher box is hidden otherwise).
	 */
	public static function hasActive()
	{
		return pjVoucherModel::factory()->where('t1.status', 'T')->findCount()->getData() > 0;
	}
	
	/**
	 * Translatable message for an error key returned by check().
	 */
	public static function message($error)
	{
		$map = array(
			'empty' => 'front_voucher_err_empty',
			'invalid' => 'front_voucher_err_invalid',
			'notfound' => 'front_voucher_err_notfound',
			'expired' => 'front_voucher_err_expired',
			'fleet' => 'front_voucher_err_fleet',
			'date' => 'front_voucher_err_date'
		);
		$key = isset($map[$error]) ? $map[$error] : $map['invalid'];
		return __($key, true);
	}
	
	/**
	 * Validate a code for a limo at a pick-up date/time.
	 *
	 * @param string $code      Voucher code (any case)
	 * @param int    $fleet_id  Selected limo
	 * @param string $date      Pick-up date, Y-m-d
	 * @param string $time      Pick-up time, H:i:s
	 * @return array array('status' => 'OK', 'voucher' => row) or array('status' => 'ERR', 'error' => key)
	 */
	public static function check($code, $fleet_id, $date, $time)
	{
		$code = self::normalize($code);
		if ($code === '')
		{
			return array('status' => 'ERR', 'error' => 'empty');
		}
		if (!self::isValidFormat($code))
		{
			return array('status' => 'ERR', 'error' => 'invalid');
		}
		$pjVoucherModel = pjVoucherModel::factory();
		$arr = $pjVoucherModel->where('t1.code', $code)->where('t1.status', 'T')->limit(1)->findAll()->getData();
		if (empty($arr))
		{
			return array('status' => 'ERR', 'error' => 'notfound');
		}
		$arr = $arr[0];
		
		// both a real date and a real time are required: a missing or broken time must not be read as midnight
		if (empty($date) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $dm) || !checkdate((int) $dm[2], (int) $dm[3], (int) $dm[1])
			|| empty($time) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $time))
		{
			return array('status' => 'ERR', 'error' => 'date');
		}
		if (strlen($time) == 5)
		{
			$time .= ':00';
		}
		$dt = strtotime($date . ' ' . $time);
		$valid = false;
		switch ($arr['valid'])
		{
			case 'fixed':
				// one calendar day, between the two times
				$valid = $arr['date_from'] == date('Y-m-d', $dt)
					&& $dt >= strtotime($arr['date_from'] . ' ' . $arr['time_from'])
					&& $dt <= strtotime($arr['date_from'] . ' ' . $arr['time_to']);
				break;
			case 'period':
				// from date + time to date + time
				$valid = $dt >= strtotime($arr['date_from'] . ' ' . $arr['time_from'])
					&& $dt <= strtotime($arr['date_to'] . ' ' . $arr['time_to']);
				break;
			case 'recurring':
				// every given weekday, between the two times of that day
				$day = date('Y-m-d', $dt);
				$valid = $arr['every'] == self::$weekdays[(int) date('w', $dt)]
					&& $dt >= strtotime($day . ' ' . $arr['time_from'])
					&& $dt <= strtotime($day . ' ' . $arr['time_to']);
				break;
		}
		if (!$valid)
		{
			return array('status' => 'ERR', 'error' => 'expired');
		}
		
		// limos: no rows = every limo
		$fleet_arr = pjVoucherFleetModel::factory()->where('voucher_id', $arr['id'])->findAll()->getDataPair(null, 'fleet_id');
		if (!empty($fleet_arr) && !in_array((int) $fleet_id, array_map('intval', $fleet_arr)))
		{
			return array('status' => 'ERR', 'error' => 'fleet');
		}
		return array('status' => 'OK', 'voucher' => $arr);
	}
	
	/**
	 * Discount for a subtotal: never more than the subtotal, rounded to 2 decimals.
	 */
	public static function discountFor($voucher, $subtotal)
	{
		$subtotal = max(0, (float) $subtotal);
		$discount = $voucher['type'] == 'percent'
			? $subtotal * min(100, (float) $voucher['discount']) / 100
			: (float) $voucher['discount'];
		return round(min($discount, $subtotal), 2);
	}
}
?>
