<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjAppController extends pjController
{
	public $models = array();

	/**
	 * Generate (or return existing) CSRF token for the current session.
	 */
	/**
	 * Cache-busting token: a fresh timestamp (with seconds) per page load, shared by every asset of that request.
	 */
	public static function assetVersion()
	{
		static $v = null;
		if ($v === null)
		{
			$v = date('YmdHis') . mt_rand(100, 999);
		}
		return $v;
	}

	public static function getCsrfToken()
	{
		if (empty($_SESSION['csrf_token']))
		{
			$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		}
		return $_SESSION['csrf_token'];
	}

	/**
	 * Validate CSRF token (admin requests).
	 */
	public static function validateCsrfToken()
	{
		$token = '';
		if (!empty($_POST['csrf_token'])) {
			$token = $_POST['csrf_token'];
		} elseif (!empty($_GET['csrf_token'])) {
			$token = $_GET['csrf_token'];
		} elseif (!empty($_SERVER['HTTP_X_CSRF_TOKEN'])) {
			$token = $_SERVER['HTTP_X_CSRF_TOKEN'];
		}
		if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string) $token))
		{
			header('HTTP/1.1 403 Forbidden');
			exit('Invalid CSRF token.');
		}
	}
	
	public $option_arr = array();
	
	public $defaultLocale = 'admin_locale_id';
  
	public $defaultFields = 'fields';
	
	public $defaultFieldsIndex = 'fields_index';
  
	protected function loadSetFields($force=FALSE, $locale_id=NULL, $fields=NULL)
	{
		if (is_null($locale_id))
		{
			$locale_id = $this->getLocaleId();
		}
		
		if (is_null($fields))
		{
			$fields = $this->defaultFields;
		}
		
		$registry = pjRegistry::getInstance();
		if ($force
				|| !isset($_SESSION[$this->defaultFieldsIndex])
				|| $_SESSION[$this->defaultFieldsIndex] != $this->option_arr['o_fields_index']
				|| !isset($_SESSION[$fields])
				|| empty($_SESSION[$fields]))
		{
			pjAppController::setFields($locale_id);
	
			# Update session
			if ($registry->is('fields'))
			{
				$_SESSION[$fields] = $registry->get('fields');
			}
			$_SESSION[$this->defaultFieldsIndex] = $this->option_arr['o_fields_index'];
		}
	
		if (isset($_SESSION[$fields]) && !empty($_SESSION[$fields]))
		{
			# Load fields from session
			$registry->set('fields', $_SESSION[$fields]);
		}
		
		return TRUE;
	}
	
	public function isCountryReady()
    {
    	return $this->isAdmin();
    }
    
	public function isOneAdminReady()
    {
    	return $this->isAdmin();
    }
	
	public static function setTimezone($timezone="UTC")
    {
    	if (in_array(version_compare(phpversion(), '5.1.0'), array(0,1)))
		{
			date_default_timezone_set($timezone);
		} else {
			$safe_mode = ini_get('safe_mode');
			if ($safe_mode)
			{
				putenv("TZ=".$timezone);
			}
		}
    }

	public static function setMySQLServerTime($offset="-0:00")
    {
		pjAppModel::factory()->prepare("SET SESSION time_zone = :offset;")->exec(compact('offset'));
    }
    
	/**
	 * Timezones with a half / three-quarter hour offset: seconds from GMT => PHP timezone without daylight saving.
	 */
	public static $halfHourZones = array(
		16200 => 'Asia/Kabul',
		19800 => 'Asia/Kolkata',
		20700 => 'Asia/Kathmandu',
		23400 => 'Asia/Yangon',
		34200 => 'Australia/Darwin'
	);
	
	public function setTime()
	{
		if (isset($this->option_arr['o_timezone']) && isset(self::$halfHourZones[(int) $this->option_arr['o_timezone']]))
		{
			# zones that are not a whole number of hours away from GMT (e.g. India GMT+05:30) have no Etc/GMT name
			$seconds = (int) $this->option_arr['o_timezone'];
			pjAppController::setTimezone(self::$halfHourZones[$seconds]);
			$abs = abs($seconds);
			pjAppController::setMySQLServerTime(sprintf("%s%d:%02d", $seconds < 0 ? '-' : '+', floor($abs / 3600), ($abs % 3600) / 60));
		} elseif (isset($this->option_arr['o_timezone']))
		{
			$offset = $this->option_arr['o_timezone'] / 3600;
			if ($offset > 0)
			{
				$offset = "-".$offset;
			} elseif ($offset < 0) {
				$offset = "+".abs($offset);
			} elseif ($offset === 0) {
				$offset = "+0";
			}
	
			pjAppController::setTimezone('Etc/GMT' . $offset);
			if (strpos($offset, '-') !== false)
			{
				$offset = str_replace('-', '+', $offset);
			} elseif (strpos($offset, '+') !== false) {
				$offset = str_replace('+', '-', $offset);
			}
			pjAppController::setMySQLServerTime($offset . ":00");
		}
	}
    
	/**
	 * Leading/trailing whitespace (spaces, tabs, line breaks, non-breaking and zero-width spaces) is never part of a value.
	 * Passwords, captcha and tokens are left exactly as typed.
	 */
	public static function trimInput(&$arr)
	{
		if (!is_array($arr))
		{
			return;
		}
		foreach ($arr as $k => &$v)
		{
			if (is_array($v))
			{
				self::trimInput($v);
			} elseif (is_string($v) && !preg_match('/pass|pwd|captcha|csrf|token/i', (string) $k))
			{
				$t = preg_replace('/^[\s\x{00A0}\x{200B}\x{FEFF}]+|[\s\x{00A0}\x{200B}\x{FEFF}]+$/u', '', $v);
				if ($t !== NULL)
				{
					$v = $t;
				}
			}
		}
		unset($v);
	}
	
    public function beforeFilter()
    {
		self::trimInput($_POST);
		if (strtoupper(@$_SERVER['REQUEST_METHOD']) === 'POST')
		{
			$_csrf_ctrl = isset($_GET['controller']) ? $_GET['controller'] : '';
			$_csrf_act = isset($_GET['action']) ? $_GET['action'] : '';
			if (strpos($_csrf_ctrl, 'pjAdmin') === 0
				&& !in_array($_csrf_act, array('pjActionLogin', 'pjActionForgot', 'pjActionLogout'), true)) {
				pjAppController::validateCsrfToken();
			}
		}

    	$this->appendJs('jquery.min.js', PJ_THIRD_PARTY_PATH . 'jquery/');
    	$baseDir = defined("PJ_INSTALL_PATH") ? PJ_INSTALL_PATH : null;
		$dm = new pjDependencyManager($baseDir, PJ_THIRD_PARTY_PATH);
		$dm->load(PJ_CONFIG_PATH . 'dependencies.php')->resolve();
		$this->appendJs('jquery-migrate.min.js', $dm->getPath('jquery_migrate'), FALSE, FALSE);
		$this->appendJs('pjAdminCore.js');
		$this->appendCss('reset.css');
		 
		$this->appendJs('js/jquery-ui.custom.min.js', PJ_THIRD_PARTY_PATH . 'jquery_ui/');
		$this->appendCss('css/smoothness/jquery-ui.min.css', PJ_THIRD_PARTY_PATH . 'jquery_ui/');
				
		$this->appendCss('pj-all.css', PJ_FRAMEWORK_LIBS_PATH . 'pj/css/');
		$this->appendCss('admin.css');
		
    	if ($_GET['controller'] != 'pjInstaller')
		{
			$this->models['Option'] = pjOptionModel::factory();
			$this->option_arr = $this->models['Option']->getPairs($this->getForeignId());
			$this->set('option_arr', $this->option_arr);
			$this->setTime();
			
			if (!isset($_SESSION[$this->defaultLocale]))
			{
				$locale_arr = pjLocaleModel::factory()->where('is_default', 1)->limit(1)->findAll()->getData();
				if (count($locale_arr) === 1)
				{
					$this->setLocaleId($locale_arr[0]['id']);
				}
			}
			$this->loadSetFields();
		}
    }
    
    public function isEditor()
    {
    	return $this->getRoleId() == 2;
    }
    public function isTeacher()
    {
    	if(isset($_SESSION[$this->defaultUser]))
    	{
    		$teacher = $_SESSION[$this->defaultUser];
    		if(isset($teacher['is_teacher']))
    		{
    			return true;
    		}else{
    			return false;
    		}
    	}else{
    		return false;
    	}
    }
    public function isStudent()
    {
    	if(isset($_SESSION[$this->defaultUser]))
    	{
    		$student = $_SESSION[$this->defaultUser];
    		if(isset($student['is_student']))
    		{
    			return true;
    		}else{
    			return false;
    		}
    	}else{
    		return false;
    	}
    }
    public function getForeignId()
    {
    	return 1;
    }
    
    public static function setFields($locale)
    {
    if(isset($_SESSION['lang_show_id']) && (int) $_SESSION['lang_show_id'] == 1)
		{
			$fields = pjMultiLangModel::factory()
				->select('CONCAT(t1.content, CONCAT(":", t2.id, ":")) AS content, t2.key')
				->join('pjField', "t2.id=t1.foreign_id", 'inner')
				->where('t1.locale', $locale)
				->where('t1.model', 'pjField')
				->where('t1.field', 'title')
				->findAll()
				->getDataPair('key', 'content');
		}else{
			$fields = pjMultiLangModel::factory()
				->select('t1.content, t2.key')
				->join('pjField', "t2.id=t1.foreign_id", 'inner')
				->where('t1.locale', $locale)
				->where('t1.model', 'pjField')
				->where('t1.field', 'title')
				->findAll()
				->getDataPair('key', 'content');
		}
		$registry = pjRegistry::getInstance();
		$tmp = array();
		if ($registry->is('fields'))
		{
			$tmp = $registry->get('fields');
		}
		$arrays = array();
		foreach ($fields as $key => $value)
		{
			if (strpos($key, '_ARRAY_') !== false)
			{
				list($prefix, $suffix) = explode("_ARRAY_", $key);
				if (!isset($arrays[$prefix]))
				{
					$arrays[$prefix] = array();
				}
				$arrays[$prefix][$suffix] = $value;
			}
		}
		require PJ_CONFIG_PATH . 'settings.inc.php';
		$fields = array_merge($tmp, $fields, $settings, $arrays);
		$registry->set('fields', $fields);
    }

    public static function jsonDecode($str)
	{
		$Services_JSON = new pjServices_JSON();
		return $Services_JSON->decode($str);
	}
	
	public static function jsonEncode($arr)
	{
		$Services_JSON = new pjServices_JSON();
		return $Services_JSON->encode($arr);
	}
	
	public static function jsonResponse($arr)
	{
		header("Content-Type: application/json; charset=utf-8");
		echo pjAppController::jsonEncode($arr);
		exit;
	}

	public function getLocaleId()
	{
		return isset($_SESSION[$this->defaultLocale]) && (int) $_SESSION[$this->defaultLocale] > 0 ? (int) $_SESSION[$this->defaultLocale] : false;
	}
	
	public function setLocaleId($locale_id)
	{
		$_SESSION[$this->defaultLocale] = (int) $locale_id;
	}
	
	public function pjActionCheckInstall()
	{
		$this->setLayout('pjActionEmpty');
		
		$result = array('status' => 'OK', 'code' => 200, 'text' => 'Operation succeeded', 'info' => array());
		$folders = array(
							'app/web/upload',
							'app/web/upload/fleets/source',
							'app/web/upload/fleets/thumb'
						);
		foreach ($folders as $dir)
		{
			@is_dir($dir) || @mkdir($dir, 0775, true); if (!is_writable($dir)) { @chmod($dir, 0775); } if (!is_writable($dir)) { @chmod($dir, 0777); }
			if (!is_writable($dir))
			{
				$result['status'] = 'ERR';
				$result['code'] = 101;
				$result['text'] = 'Permission requirement';
				$result['info'][] = sprintf('Folder \'<span class="bold">%1$s</span>\' is not writable. You need to set write permissions (chmod 777) to directory located at \'<span class="bold">%1$s</span>\'', $dir);
			}
		}
		
		return $result;
	}
	
	public function friendlyURL($str, $divider='-')
	{
		$str = mb_strtolower($str, mb_detect_encoding($str));
		$str = trim($str);
		$str = preg_replace('/[_|\s]+/', $divider, $str);
		$str = preg_replace('/\x{00C5}/u', 'AA', $str);
		$str = preg_replace('/\x{00C6}/u', 'AE', $str);
		$str = preg_replace('/\x{00D8}/u', 'OE', $str);
		$str = preg_replace('/\x{00E5}/u', 'aa', $str);
		$str = preg_replace('/\x{00E6}/u', 'ae', $str);
		$str = preg_replace('/\x{00F8}/u', 'oe', $str);
		$str = preg_replace('/[^a-z\x{0400}-\x{04FF}0-9-]+/u', '', $str);
		$str = preg_replace('/[-]+/', $divider, $str);
		$str = preg_replace('/^-+|-+$/', '', $str);
		return $str;
	}
	
	public function getAdminEmail()
	{
		$arr = pjUserModel::factory()
			->findAll()
			->orderBy("t1.id ASC")
			->limit(1)
			->getData();
		return !empty($arr) ? $arr[0]['email'] : null;	
	}
	
	public function getAllAdminEmails()
	{
		$arr = pjUserModel::factory()
			->where('role_id', 1)
			->orderBy("t1.id ASC")
			->findAll()
			->getDataPair(null, 'email');
		return $arr;
	}
	
	public function getAdminPhone()
	{
		$arr = pjUserModel::factory()
			->findAll()
			->orderBy("t1.id ASC")
			->limit(1)
			->getData();
		return !empty($arr) ? (!empty($arr[0]['phone']) ? $arr[0]['phone'] : null) : null;	
	}
	
	/**
	 * pjUtil::formatDate() rolls 31-02 over into March; this checks the day, month and year the person actually entered.
	 */
	public static function isRealDate($date, $format)
	{
		foreach (array('.', '-', '/') as $limiter)
		{
			if (strpos($format, $limiter) !== FALSE)
			{
				$parts = explode($limiter, trim($date));
				$fmt = array_flip(explode($limiter, $format));
				if (count($parts) !== 3)
				{
					return FALSE;
				}
				$m = $parts[isset($fmt['m']) ? $fmt['m'] : (isset($fmt['n']) ? $fmt['n'] : 0)];
				$d = $parts[isset($fmt['d']) ? $fmt['d'] : (isset($fmt['j']) ? $fmt['j'] : 0)];
				$y = $parts[isset($fmt['Y']) ? $fmt['Y'] : 0];
				return ctype_digit($m) && ctype_digit($d) && ctype_digit($y) && checkdate((int) $m, (int) $d, (int) $y);
			}
		}
		return FALSE;
	}
	
	/**
	 * Pick-up date (Y-m-d) and time (H:i:s) from posted / stored form data, as used to check a voucher's validity.
	 * Returns array(date|NULL, time|NULL).
	 */
	public static function getVoucherDateTime($src, $option_arr)
	{
		$date = NULL;
		$time = NULL;
		if (is_array($src) && !empty($src['booking_date']) && is_string($src['booking_date']))
		{
			$d = pjUtil::formatDate($src['booking_date'], $option_arr['o_date_format']);
			// a real calendar date only: 31 February must not roll over into March
			if (!empty($d) && self::isRealDate($src['booking_date'], $option_arr['o_date_format']))
			{
				$date = $d;
			}
		}
		if (is_array($src) && !empty($src['booking_time']) && is_string($src['booking_time']) && strtotime($src['booking_time']) !== FALSE)
		{
			$time = date('H:i:s', strtotime($src['booking_time']));
		}
		return array($date, $time);
	}
	
	/**
	 * Tax, total and deposit for a subtotal after the voucher discount. One place, so every screen
	 * (customer, admin create, admin update) calculates the same way.
	 */
	public static function priceAfterDiscount($subtotal, $discount, $option_arr)
	{
		$subtotal_after = $subtotal - $discount;
		$tax = $subtotal_after * (float) $option_arr['o_tax_payment'] / 100;
		$total = $subtotal_after + $tax;
		$deposit = $total * (float) $option_arr['o_deposit_payment'] / 100;
		return array('subtotal_after' => $subtotal_after, 'tax' => $tax, 'total' => $total, 'deposit' => $deposit);
	}
	
	/**
	 * Server-side check of the passengers value coming from the browser: digits only, at least 1 and,
	 * when the vehicle has a capacity, not above it.
	 *
	 * @return string 'OK', 'invalid' (not a positive whole number) or 'max' (above the vehicle capacity)
	 */
	public static function checkPassengers($value, $max)
	{
		if (!is_scalar($value) || is_bool($value))
		{
			return 'invalid';
		}
		$value = trim((string) $value);
		if (!preg_match('/^[0-9]{1,4}$/', $value) || (int) $value < 1)
		{
			return 'invalid';
		}
		if ((int) $max > 0 && (int) $value > (int) $max)
		{
			return 'max';
		}
		return 'OK';
	}
	
	/**
	 * Message (a multilingual label) for a failed passengers check.
	 */
	public static function passengersMessage($status, $max)
	{
		if ($status == 'max')
		{
			return str_replace('%s', (int) $max, __('front_passengers_max', true));
		}
		return __('front_passengers_invalid', true);
	}
	
	/**
	 * Price of an enquiry.
	 *
	 * 'subtotal' is the amount BEFORE the voucher discount; 'discount' is taken off it and tax,
	 * total and deposit are calculated on the discounted amount. Without a voucher the result is
	 * exactly what it was before (discount = 0).
	 *
	 * @param string|null $voucher_code Voucher code typed by the customer
	 * @param string|null $date         Pick-up date, Y-m-d (voucher validity)
	 * @param string|null $time         Pick-up time, H:i:s (voucher validity)
	 */
	public static function calPrice($fleet_id, $service_id, $extra_id_arr, $passengers, $option_arr, $voucher_code=NULL, $date=NULL, $time=NULL)
	{
		$subtotal = 0;
		$tax = 0;
		$total = 0;
		$deposit = 0;
		$extra = 0;
		
		// the number of passengers comes from the browser: a negative or non-numeric value must never lower the price
		$passengers = max(1, (int) $passengers);
		
		$service_arr = pjServiceModel::factory()->find($service_id)->getData();
		$subtotal += $service_arr['price'];
		
		if(!empty($extra_id_arr))
		{
			$avail_extra_arr = pjFleetExtraModel::factory()
				->join('pjExtra', "t1.extra_id=t2.id", 'left')
				->select("t1.*, t2.price, t2.per")
				->where('t1.fleet_id', $fleet_id)
				->findAll()->getData();
			foreach($avail_extra_arr as $k => $v)
			{
				if(in_array($v['extra_id'], $extra_id_arr))
				{
					if($v['per'] == 'person')
					{
						$subtotal += $v['price'] * $passengers;
						$extra += $v['price'] * $passengers;
					}else{
						$subtotal += $v['price'];
						$extra += $v['price'];
					}
				}
			}
		}
		
		$discount = 0;
		$voucher_id = 0;
		$voucher_applied = NULL;
		$voucher_type = NULL;
		$voucher_value = 0;
		$voucher_status = NULL;
		if ($voucher_code !== NULL && pjVoucherModel::normalize($voucher_code) !== '')
		{
			$check = pjVoucherModel::check($voucher_code, $fleet_id, $date, $time);
			if ($check['status'] == 'OK')
			{
				$discount = pjVoucherModel::discountFor($check['voucher'], $subtotal);
				$voucher_id = (int) $check['voucher']['id'];
				$voucher_applied = $check['voucher']['code'];
				$voucher_type = $check['voucher']['type'];
				$voucher_value = $check['voucher']['discount'];
				$voucher_status = 'OK';
			} else {
				$voucher_status = $check['error'];
			}
		}
		$after = self::priceAfterDiscount($subtotal, $discount, $option_arr);
		$subtotal_after = $after['subtotal_after'];
		$tax = $after['tax'];
		$total = $after['total'];
		$deposit = $after['deposit'];
		
		return compact('subtotal', 'tax', 'total', 'deposit', 'extra', 'discount', 'subtotal_after', 'voucher_id', 'voucher_applied', 'voucher_type', 'voucher_value', 'voucher_status');
	}
	
	public function getTokens($option_arr, $booking_arr, $salt, $locale_id)
	{
		$country = NULL;
		if (isset($booking_arr['c_country']) && !empty($booking_arr['c_country']))
		{
			$country_arr = pjCountryModel::factory()
						->select('t1.id, t2.content AS country_title')
						->join('pjMultiLang', "t2.model='pjCountry' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$locale_id."'", 'left outer')
						->find($booking_arr['c_country'])->getData();
			if (!empty($country_arr))
			{
				$country = $country_arr['country_title'];
			}
		}
		
		$title = $booking_arr['c_title'];
		$first_name = $booking_arr['c_fname'];
		$last_name = $booking_arr['c_lname'];
		$phone = $booking_arr['c_phone'];
		$email = $booking_arr['c_email'];
		if (isset($booking_arr['client_id']) && (int) $booking_arr['client_id'] > 0)
		{
			$client = pjClientModel::factory()->find($booking_arr['client_id'] )->getData();
			$title = $client['title'];
			$first_name = $client['fname'];
			$last_name = $client['lname'];
			$phone = $client['phone'];
			$email = $client['email'];
		}
		
		$sub_total = pjUtil::formatCurrencySign($booking_arr['sub_total'], $option_arr['o_currency']);
		$tax = pjUtil::formatCurrencySign($booking_arr['tax'], $option_arr['o_currency']);
		$total = pjUtil::formatCurrencySign($booking_arr['total'], $option_arr['o_currency']);
		$deposit = pjUtil::formatCurrencySign($booking_arr['deposit'], $option_arr['o_currency']);
		$voucher_code = !empty($booking_arr['voucher_code']) ? pjSanitize::html($booking_arr['voucher_code']) : NULL;
		$voucher_discount = !empty($booking_arr['discount']) && (float) $booking_arr['discount'] > 0 ? pjUtil::formatCurrencySign($booking_arr['discount'], $option_arr['o_currency']) : NULL;
		
		$booking_date = NULL;
		if (isset($booking_arr['booking_date']) && !empty($booking_arr['booking_date']))
		{
			$tm = strtotime(@$booking_arr['booking_date']);
			$booking_date = date($option_arr['o_date_format'], $tm) . ', ' . date($option_arr['o_time_format'], $tm);
		}
		
		$extras = NULL;
		$extra_arr = array();
		$avail_extra_arr = pjBookingExtraModel::factory()
			->join('pjMultiLang', "t2.model='pjExtra' AND t2.foreign_id=t1.extra_id AND t2.field='name' AND t2.locale='".$locale_id."'", 'left outer')
			->join('pjExtra', "t1.extra_id=t3.id", 'left')
			->select("t1.*, t2.content as name, t3.price, t3.per")
			->where('t1.booking_id', $booking_arr['id'])
			->orderBy("name ASC")
			->findAll()->getData();
		
		foreach($avail_extra_arr as $k => $v)
		{
			$extra_arr[] = pjSanitize::html($v['name']) . " (" . pjUtil::formatCurrencySign($v['price'], $option_arr['o_currency']) .  ($v['per'] == 'person' ? ' ' . __('lblPerPerson', true) : '') . ')';
		}
		
		if(isset($booking_arr['service_id']) && (int)$booking_arr['service_id'] >0)
		{
			$included_extra_arr = pjServiceExtraModel::factory()
			->join('pjMultiLang', "t2.model='pjExtra' AND t2.foreign_id=t1.extra_id AND t2.field='name' AND t2.locale='".$locale_id."'", 'left outer')
			->join('pjExtra', "t1.extra_id=t3.id", 'left')
			->select("t1.*, t2.content as name, t3.price, t3.per")
			->where('t1.service_id', $booking_arr['service_id'])
			->orderBy("name ASC")
			->findAll()->getData();
		
			foreach($included_extra_arr as $k => $v)
			{
				$extra_arr[] = pjSanitize::html($v['name']) . " (" . pjUtil::formatCurrencySign($v['price'], $option_arr['o_currency']) .  ($v['per'] == 'person' ? ' ' . __('lblPerPerson', true) : '') . ')';
			}
		}
		$extras = join("<br/>", $extra_arr);
		
		$flight_time = null;
		if(!empty($booking_arr['c_flight_time']))
		{
			$flight_time = date($option_arr['o_time_format'], strtotime($booking_arr['c_flight_time']));
		}
		$cc_exp = NULL;
		$cc_exp = $booking_arr['cc_exp_month'] . '-' . $booking_arr['cc_exp_year'];
		$cancelURL = PJ_INSTALL_URL . 'index.php?controller=pjFrontEnd&action=pjActionCancel&id='.@$booking_arr['id'].'&hash='.sha1(@$booking_arr['id'].@$booking_arr['created'].$salt);
		$cancelURL = '<a href="'.$cancelURL.'">'.$cancelURL.'</a>';
		$search = array(
			'{Title}', '{FirstName}', '{LastName}', '{Email}', '{Phone}', '{Country}',
			'{City}', '{State}', '{Zip}', '{Address}',
			'{Airline}', '{FlightNumber}', '{ArrivalTime}', '{Terminal}',
			'{Company}', '{CCType}', '{CCNum}', '{CCExp}','{CCSec}', '{PaymentMethod}', 
			'{UniqueID}', '{DateTime}', '{From}', '{To}', '{Fleet}', '{Service}', '{Passengers}', '{ReasonForHire}', '{Extras}',
			'{SubTotal}', '{Tax}', '{Total}', '{Deposit}', '{Notes}',
			'{CancelURL}', '{VoucherCode}', '{Discount}');
		$replace = array(
			$title, $first_name, $last_name, $email, $phone, $country,
			$booking_arr['c_city'], $booking_arr['c_state'], $booking_arr['c_zip'], $booking_arr['c_address'],
			$booking_arr['c_airline_company'], $booking_arr['c_flight_number'], $flight_time, $booking_arr['c_terminal'],
		    $booking_arr['c_company'], @$booking_arr['cc_type'], @$booking_arr['cc_num'], (@$booking_arr['payment_method'] == 'creditcard' ? $cc_exp : NULL), @$booking_arr['cc_code'], @$booking_arr['payment_method'], 
			@$booking_arr['uuid'], $booking_date, @$booking_arr['pickup_address'], @$booking_arr['return_address'], @$booking_arr['fleet'], @$booking_arr['service'], @$booking_arr['passengers'], @$booking_arr['reason'],$extras,
			@$sub_total, @$tax, @$total, @$deposit, @$booking_arr['c_notes'],
			$cancelURL, $voucher_code, $voucher_discount);

		return compact('search', 'replace');
	}
	public function getClientTokens($option_arr, $client, $salt, $locale_id)
	{
		$name_titles = __('personal_titles', true, false);
		
		$first_name = $client['fname'];
		$last_name = $client['lname'];
		$phone = $client['phone'];
		$email = $client['email'];
		$password = $client['password'];
		$title = !empty($client['title']) ? $name_titles[$client['title']] : NULL;
	
		$search = array('{Title}', '{FirstName}', '{LastName}', '{Email}', '{Password}', '{Phone}');
		$replace = array($title, $first_name, $last_name, $email, $password, $phone);
	
		return compact('search', 'replace');
	}
	
	public function pjActionAccountSend($option_arr, $client_id, $salt, $locale_id)
	{
		$Email = new pjEmail();
		if ($option_arr['o_send_email'] == 'smtp')
		{
			$Email
			->setTransport('smtp')
			->setSmtpHost($option_arr['o_smtp_host'])
			->setSmtpPort($option_arr['o_smtp_port'])
			->setSmtpUser($option_arr['o_smtp_user'])
			->setSmtpPass($option_arr['o_smtp_pass'])
			->setSender($option_arr['o_smtp_user'])
			;
		}
		$Email->setContentType('text/html');
	
		$client = pjClientModel::factory()->find($client_id)->getData();
		$tokens = pjAppController::getClientTokens($option_arr, $client, PJ_SALT, $locale_id);
			
		$pjMultiLangModel = pjMultiLangModel::factory();
	
		$locale_id = $this->getLocaleId();
	
		$admin_email = $this->getAdminEmail();
	
		if ($option_arr['o_email_client_account'] == 1)
		{
			$lang_message = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_email_client_account_message')
			->limit(0, 1)
			->findAll()->getData();
			$lang_subject = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_email_client_account_subject')
			->limit(0, 1)
			->findAll()->getData();
	
			if (count($lang_message) === 1 && count($lang_subject) === 1)
			{
				$message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
	
				$Email
				->setTo($client['email'])
				->setFrom($admin_email)
				->setSubject($lang_subject[0]['content'])
				->send(pjUtil::textToHtml($message));
			}
		}
		if ($option_arr['o_admin_email_client_account'] == 1)
		{
			$lang_message = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_admin_email_client_account_message')
			->limit(0, 1)
			->findAll()->getData();
			$lang_subject = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_admin_email_client_account_subject')
			->limit(0, 1)
			->findAll()->getData();
	
			if (count($lang_message) === 1 && count($lang_subject) === 1)
			{
				$message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
	
				$Email
				->setTo($admin_email)
				->setFrom($admin_email)
				->setSubject($lang_subject[0]['content'])
				->send(pjUtil::textToHtml($message));
			}
		}
	}
	public function pjActionForgotSend($option_arr, $client_id, $salt, $locale_id)
	{
		$Email = new pjEmail();
		if ($option_arr['o_send_email'] == 'smtp')
		{
			$Email
			->setTransport('smtp')
			->setSmtpHost($option_arr['o_smtp_host'])
			->setSmtpPort($option_arr['o_smtp_port'])
			->setSmtpUser($option_arr['o_smtp_user'])
			->setSmtpPass($option_arr['o_smtp_pass'])
			->setSender($option_arr['o_smtp_user'])
			;
		}
		$Email->setContentType('text/html');
	
		$client = pjClientModel::factory()->find($client_id)->getData();
		$tokens = pjAppController::getClientTokens($option_arr, $client, PJ_SALT, $locale_id);
			
		$pjMultiLangModel = pjMultiLangModel::factory();
	
		$locale_id = $this->getLocaleId();
	
		$admin_email = $this->getAdminEmail();
	
		$lang_message = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_email_forgot_message')
			->limit(0, 1)
			->findAll()->getData();
		$lang_subject = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_email_forgot_subject')
			->limit(0, 1)
			->findAll()->getData();
	
		if (count($lang_message) === 1 && count($lang_subject) === 1)
		{
			$message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);

			$Email
			->setTo($client['email'])
			->setFrom($admin_email)
			->setSubject($lang_subject[0]['content'])
			->send(pjUtil::textToHtml($message));
		}
	}
	
	public function pjActionConfirmSend($option_arr, $booking_arr, $salt, $opt, $locale_id)
	{
		$Email = new pjEmail();
		if ($option_arr['o_send_email'] == 'smtp')
		{
			$Email
			->setTransport('smtp')
			->setSmtpHost($option_arr['o_smtp_host'])
			->setSmtpPort($option_arr['o_smtp_port'])
			->setSmtpUser($option_arr['o_smtp_user'])
			->setSmtpPass($option_arr['o_smtp_pass'])
			->setSender($option_arr['o_smtp_user'])
			;
		}
		$Email->setContentType('text/html');
	
		$tokens = pjAppController::getTokens($option_arr, $booking_arr, PJ_SALT, $locale_id);
		
		$pjMultiLangModel = pjMultiLangModel::factory();
	
		$admin_email = $this->getAdminEmail();
		$admin_phone = $this->getAdminPhone();
	
		if ($option_arr['o_email_payment'] == 1 && $opt == 'payment')
		{
			$lang_message = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_email_payment_message')
			->limit(0, 1)
			->findAll()->getData();
			$lang_subject = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_email_payment_subject')
			->limit(0, 1)
			->findAll()->getData();
	
			if (count($lang_message) === 1 && count($lang_subject) === 1 && !empty($lang_subject[0]['content']) && !empty($lang_message[0]['content']))
			{
				$message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
	
				$Email
				->setTo($booking_arr['c_email'])
				->setFrom($admin_email)
				->setSubject($lang_subject[0]['content'])
				->send(pjUtil::textToHtml($message));
			}
		}
		if ($option_arr['o_admin_email_payment'] == 1 && $opt == 'payment')
		{
			$lang_message = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_admin_email_payment_message')
			->limit(0, 1)
			->findAll()->getData();
			$lang_subject = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_admin_email_payment_subject')
			->limit(0, 1)
			->findAll()->getData();
	
			if (count($lang_message) === 1 && count($lang_subject) === 1 && !empty($lang_subject[0]['content']) && !empty($lang_message[0]['content']))
			{
				$message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
	
				$Email
				->setTo($admin_email)
				->setFrom($admin_email)
				->setSubject($lang_subject[0]['content'])
				->send(pjUtil::textToHtml($message));
			}
		}
		if(!empty($admin_phone) && $opt == 'payment')
		{
			$lang_message = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_admin_sms_payment_message')
			->limit(0, 1)
			->findAll()->getData();
			if (count($lang_message) === 1 && !empty($lang_message[0]['content']))
			{
				$message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
				$params = array(
						'text' => $message,
						'type' => 'unicode',
						'key' => md5($option_arr['private_key'] . PJ_SALT)
				);
				$params['number'] = $admin_phone;
				$this->requestAction(array('controller' => 'pjSms', 'action' => 'pjActionSend', 'params' => $params), array('return'));
			}
		}
		
		if ($option_arr['o_email_confirmation'] == 1 && $opt == 'confirm')
		{
			$lang_message = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_email_confirmation_message')
			->limit(0, 1)
			->findAll()->getData();
			$lang_subject = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_email_confirmation_subject')
			->limit(0, 1)
			->findAll()->getData();
			if (count($lang_message) === 1 && count($lang_subject) === 1 && !empty($lang_subject[0]['content']) && !empty($lang_subject[0]['content']))
			{
				$message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
				
				$Email
				->setTo($booking_arr['c_email'])
				->setFrom($admin_email)
				->setSubject($lang_subject[0]['content'])
				->send(pjUtil::textToHtml($message));
			}
		}
		
		if (!empty($booking_arr['c_phone']) == 1 && $opt == 'confirm')
		{
		    $lang_message = $pjMultiLangModel->reset()->select('t1.*')
		    ->where('t1.model','pjOption')
		    ->where('t1.locale', $locale_id)
		    ->where('t1.field', 'o_sms_confirmation_message')
		    ->limit(0, 1)
		    ->findAll()->getData();
		    if (count($lang_message) === 1 && !empty($lang_message[0]['content']))
		    {
		        $message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
		        $params = array(
		            'text' => $message,
		            'type' => 'unicode',
		            'key' => md5($option_arr['private_key'] . PJ_SALT)
		        );
		        $params['number'] = $booking_arr['c_phone'];
		        $this->requestAction(array('controller' => 'pjSms', 'action' => 'pjActionSend', 'params' => $params), array('return'));
		    }
		}
		
		if ($option_arr['o_admin_email_confirmation'] == 1 && $opt == 'confirm')
		{
			$lang_message = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_admin_email_confirmation_message')
			->limit(0, 1)
			->findAll()->getData();
			$lang_subject = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_admin_email_confirmation_subject')
			->limit(0, 1)
			->findAll()->getData();
				
			if (count($lang_message) === 1 && count($lang_subject) === 1 && !empty($lang_subject[0]['content']) && !empty($lang_message[0]['content']))
			{
				$message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
	
				$Email
				->setTo($admin_email)
				->setFrom($admin_email)
				->setSubject($lang_subject[0]['content'])
				->send(pjUtil::textToHtml($message));
			}
		}
		if(!empty($admin_phone) && $opt == 'confirm')
		{
			$lang_message = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_admin_sms_confirmation_message')
			->limit(0, 1)
			->findAll()->getData();
			if (count($lang_message) === 1 && !empty($lang_message[0]['content']))
			{
				$message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
				$params = array(
						'text' => $message,
						'type' => 'unicode',
						'key' => md5($option_arr['private_key'] . PJ_SALT)
				);
				$params['number'] = $admin_phone;
				$this->requestAction(array('controller' => 'pjSms', 'action' => 'pjActionSend', 'params' => $params), array('return'));
			}
		}
	
		if ($option_arr['o_email_cancel'] == 1 && $opt == 'cancel')
		{
			$lang_message = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_email_cancel_message')
			->limit(0, 1)
			->findAll()->getData();
			$lang_subject = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_email_cancel_subject')
			->limit(0, 1)
			->findAll()->getData();
				
			if (count($lang_message) === 1 && count($lang_subject) === 1 && !empty($lang_subject[0]['content']) && !empty($lang_message[0]['content']))
			{
				$message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
	
				$Email
				->setTo($booking_arr['c_email'])
				->setFrom($admin_email)
				->setSubject($lang_subject[0]['content'])
				->send(pjUtil::textToHtml($message));
			}
		}
		if ($option_arr['o_admin_email_cancel'] == 1 && $opt == 'cancel')
		{
			$lang_message = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_admin_email_cancel_message')
			->limit(0, 1)
			->findAll()->getData();
			$lang_subject = $pjMultiLangModel->reset()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $locale_id)
			->where('t1.field', 'o_admin_email_cancel_subject')
			->limit(0, 1)
			->findAll()->getData();
				
			if (count($lang_message) === 1 && count($lang_subject) === 1 && !empty($lang_subject[0]['content']) && !empty($lang_message[0]['content']))
			{
				$message = str_replace($tokens['search'], $tokens['replace'], $lang_message[0]['content']);
	
				$Email
				->setTo($admin_email)
				->setFrom($admin_email)
				->setSubject($lang_subject[0]['content'])
				->send(pjUtil::textToHtml($message));
			}
		}
	}

	/**
	 * Stripe: call the Stripe REST API (server side only). The secret key is sent in the Authorization header
	 * and is never returned to the browser or written to any log.
	 */
	public static function stripeApi($secret_key, $method, $path, $data = array())
	{
		$url = 'https://api.stripe.com' . $path;
		$body = '';
		if (!empty($data))
		{
			$body = http_build_query($data, '', '&');
		}
		if ($method == 'GET' && $body != '')
		{
			$url .= '?' . $body;
		}
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
		curl_setopt($ch, CURLOPT_TIMEOUT, 40);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, TRUE);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . $secret_key, 'Content-Type: application/x-www-form-urlencoded'));
		if ($method == 'POST')
		{
			curl_setopt($ch, CURLOPT_POST, TRUE);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
		}
		$response = curl_exec($ch);
		$errno = curl_errno($ch);
		curl_close($ch);
		if ($response === FALSE || $errno)
		{
			return array('error' => array('message' => 'Connection error (' . $errno . ')'));
		}
		$json = json_decode($response, true);
		return is_array($json) ? $json : array('error' => array('message' => 'Invalid response'));
	}

	/**
	 * Stripe: amount in the smallest currency unit
	 */
	public static function stripeMinorAmount($amount, $currency)
	{
		$zero = array('BIF','CLP','DJF','GNF','JPY','KMF','KRW','MGA','PYG','RWF','UGX','VND','VUV','XAF','XOF','XPF');
		return in_array(strtoupper($currency), $zero) ? (int) round((float) $amount) : (int) round((float) $amount * 100);
	}

	public static function stripeHash($booking_arr)
	{
		return sha1($booking_arr['uuid'] . strtotime($booking_arr['created']) . PJ_SALT);
	}

	/**
	 * Stripe: create a Checkout Session for a booking. Returns array('url' => ...) or array('error' => ...)
	 */
	public static function stripeBackUrl($back)
	{
		$back = trim((string) $back);
		if ($back == '' || strlen($back) > 500 || !preg_match('#^https?://[^\s<>"\'\\\\]+$#i', $back))
		{
			return '';
		}
		return preg_replace('/#.*$/', '', $back);
	}
	
	public static function stripeBackSig($back, $booking_arr)
	{
		return sha1($back . self::stripeHash($booking_arr) . PJ_SALT);
	}
	
	public function stripeCreateSession($booking_arr, $back = '')
	{
		$secret = isset($this->option_arr['o_stripe_secret_key']) ? trim($this->option_arr['o_stripe_secret_key']) : '';
		$public = isset($this->option_arr['o_stripe_public_key']) ? trim($this->option_arr['o_stripe_public_key']) : '';
		if ($secret == '' || $public == '' || strpos($secret, 'sk_') !== 0 || strpos($public, 'pk_') !== 0)
		{
			return array('error' => 'config');
		}
		$amount = self::stripeMinorAmount($booking_arr['deposit'], $this->option_arr['o_currency']);
		if ($amount <= 0)
		{
			return array('error' => 'amount');
		}
		$hash = self::stripeHash($booking_arr);
		$base = PJ_INSTALL_URL . 'index.php?controller=pjFrontEnd&booking_id=' . (int) $booking_arr['id'] . '&hash=' . $hash . '&action=';
		$back = self::stripeBackUrl($back);
		$cancel_extra = $back != '' ? '&back=' . rawurlencode($back) . '&bh=' . self::stripeBackSig($back, $booking_arr) : '';
		$data = array(
			'mode' => 'payment',
			'client_reference_id' => (string) $booking_arr['id'],
			'line_items' => array(array(
				'quantity' => 1,
				'price_data' => array(
					'currency' => strtolower($this->option_arr['o_currency']),
					'unit_amount' => $amount,
					'product_data' => array('name' => $booking_arr['uuid'])
				)
			)),
			'metadata' => array('booking_id' => (string) $booking_arr['id'], 'booking_uuid' => (string) $booking_arr['uuid']),
			'payment_intent_data' => array('metadata' => array('booking_id' => (string) $booking_arr['id'])),
			'success_url' => $base . 'pjActionStripeReturn&session_id={CHECKOUT_SESSION_ID}',
			'cancel_url' => $base . 'pjActionStripeCancel' . $cancel_extra
		);
		$res = self::stripeApi($secret, 'POST', '/v1/checkout/sessions', $data);
		if (!empty($res['url']) && !empty($res['id']))
		{
			// remember the open session so a retry can reuse it (or check it) instead of opening a second one
			pjBookingModel::factory()->reset()->where('id', $booking_arr['id'])->limit(1)->modifyAll(array('txn_id' => $res['id']));
			return array('url' => $res['url']);
		}
		return array('error' => 'api', 'message' => isset($res['error']['message']) ? $res['error']['message'] : '');
	}
}
?>