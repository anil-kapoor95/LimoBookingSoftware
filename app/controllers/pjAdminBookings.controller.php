<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjAdminBookings extends pjAdmin
{
	public function pjActionCheckID()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			if (!isset($_GET['uuid']) || empty($_GET['uuid']))
			{
				echo 'false';
				exit;
			}
			$pjBookingModel = pjBookingModel::factory()->where('t1.uuid', $_GET['uuid']);
			if (isset($_GET['id']) && (int) $_GET['id'] > 0)
			{
				$pjBookingModel->where('t1.id !=', $_GET['id']);
			}
			echo $pjBookingModel->findCount()->getData() == 0 ? 'true' : 'false';
		}
		exit;
	}
	
	public function pjActionIndex()
	{
		$this->checkLogin();
		
		if ($this->isAdmin() || $this->isEditor())
		{
			
			$this->appendJs('chosen.jquery.min.js', PJ_THIRD_PARTY_PATH . 'chosen/');
			$this->appendCss('chosen.css', PJ_THIRD_PARTY_PATH . 'chosen/');
			
			$this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
			$this->appendJs('pjAdminBookings.js');
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionGetBooking()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			$pjBookingModel = pjBookingModel::factory()
				->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.fleet_id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
				->join('pjClient', "t3.id=t1.client_id", 'left')
				->join('pjMultiLang', "t4.model='pjService' AND t4.foreign_id=t1.service_id AND t4.field='name' AND t4.locale='".$this->getLocaleId()."'", 'left outer');
			
			if (isset($_GET['q']) && !empty($_GET['q']))
			{
				$q = pjObject::escapeString($_GET['q']);
				$pjBookingModel->where("(t3.fname LIKE '%$q%' OR t3.lname LIKE '%$q%' OR t3.email LIKE '%$q%')");
			}
			
			if (isset($_GET['fleet_id']) && !empty($_GET['fleet_id']))
			{
				$fleet_id = pjObject::escapeString($_GET['fleet_id']);
				$pjBookingModel->where("(t1.fleet_id='".$fleet_id."')");
			}
			if (isset($_GET['client_id']) && (int) $_GET['client_id'] > 0)
			{
				$client_id = pjObject::escapeString($_GET['client_id']);
				$pjBookingModel->where("(t1.client_id='".$client_id."')");
			}
			if (isset($_GET['status']) && !empty($_GET['status']) && in_array($_GET['status'], array('confirmed','cancelled','pending')))
			{
				$pjBookingModel->where('t1.status', $_GET['status']);
			}

			if (isset($_GET['name']) && !empty($_GET['name']))
			{
				$q = pjObject::escapeString($_GET['name']);
				$pjBookingModel->where('t10.fname LIKE', "%$q%");
				$pjBookingModel->orWhere('t10.lname LIKE', "%$q%");
			}
			if (isset($_GET['email']) && !empty($_GET['email']))
			{
				$q = pjObject::escapeString($_GET['email']);
				$pjBookingModel->where('t10.email LIKE', "%$q%");
			}
			if (isset($_GET['phone']) && !empty($_GET['phone']))
			{
				$q = pjObject::escapeString($_GET['phone']);
				$pjBookingModel->where('t10.phone LIKE', "%$q%");
			}
			if (isset($_GET['date']) && !empty($_GET['date']))
			{
				$pjBookingModel->where("(DATE_FORMAT(t1.booking_date, '%Y-%m-%d')='".pjObject::escapeString($_GET['date'])."')");
			}
			$column = 'created';
			$direction = 'DESC';
			$allowed_columns = array('client', 'fleet', 'service', 'date_time', 'status');
			if (isset($_GET['direction']) && isset($_GET['column']) && in_array($_GET['column'], $allowed_columns) && in_array(strtoupper($_GET['direction']), array('ASC', 'DESC')))
			{
				$column = $_GET['column'];
				$direction = strtoupper($_GET['direction']);
			}
			
			$total = $pjBookingModel->findCount()->getData();
			
			$rowCount = isset($_GET['rowCount']) && (int) $_GET['rowCount'] > 0 ? (int) $_GET['rowCount'] : 10;
			$pages = ceil($total / $rowCount);
			$page = isset($_GET['page']) && (int) $_GET['page'] > 0 ? intval($_GET['page']) : 1;
			$offset = ((int) $page - 1) * $rowCount;
			if ($page > $pages)
			{
				$page = $pages;
			}

			$data = array();
			
			$data = $pjBookingModel
				->select("t1.*, t2.content as fleet, t3.fname, t3.lname, t3.email,t3.phone, t4.content as service, 
                                AES_DECRYPT(t1.cc_type, '".PJ_SALT."') AS `cc_type`,
								AES_DECRYPT(t1.cc_num, '".PJ_SALT."') AS `cc_num`,
								AES_DECRYPT(t1.cc_exp_month, '".PJ_SALT."') AS `cc_exp_month`,
								AES_DECRYPT(t1.cc_exp_year, '".PJ_SALT."') AS `cc_exp_year`,
								AES_DECRYPT(t1.cc_code, '".PJ_SALT."') AS `cc_code`")
				->orderBy("$column $direction")
				->limit($rowCount, $offset)
				->findAll()
				->getData();
				
			foreach($data as $k => $v)
			{
				$client_arr = array();
				if(!empty($v['c_fname']) || !empty($v['fname']))
				{
					$client_arr[] = !empty($v['client_id']) ? pjSanitize::html($v['fname']) : pjSanitize::html($v['c_fname']) ;
				}
				if(!empty($v['c_lname']) || !empty($v['lname']))
				{
					$client_arr[] = !empty($v['client_id']) ? pjSanitize::html($v['lname']) : pjSanitize::html($v['c_lname']) ;
				}
				$v['client'] = join(" ", $client_arr) . "<br/>" . (!empty($v['client_id']) ? pjSanitize::html($v['email']) : pjSanitize::html($v['lname']) );
				$v['date_time']  = pjUtil::formatTime(date('H:i:s', strtotime($v['booking_date'])), 'H:i:s', $this->option_arr['o_time_format']) . ',<br/>' . pjUtil::formatDate(date('Y-m-d', strtotime($v['booking_date'])), 'Y-m-d', $this->option_arr['o_date_format']);
				$data[$k] = $v;
			}
						
			pjAppController::jsonResponse(compact('data', 'total', 'pages', 'page', 'rowCount', 'column', 'direction'));
		}
		exit;
	}
	
	public function pjActionSaveBooking()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			$pjBookingModel = pjBookingModel::factory();
			$pjBookingModel->reset()->where('id', $_GET['id'])->limit(1)->modifyAll(array($_POST['column'] => $_POST['value']));
		}
		exit;
	}
	
	public function pjActionExportBooking()
	{
		$this->checkLogin();
		
		if (isset($_POST['record']) && is_array($_POST['record']))
		{
			$arr = pjBookingModel::factory()->whereIn('id', $_POST['record'])->findAll()->getData();
			$csv = new pjCSV();
			$csv
				->setHeader(true)
				->setName("Bookings-".time().".csv")
				->process($arr)
				->download();
		}
		exit;
	}
	
	public function pjActionPrint()
	{
		$this->checkLogin();
		$this->setLayout('pjActionPrint');
		$transfer_arr = array();
		
		if ((isset($_GET['record']) && $_GET['record'] != '') || isset($_GET['today']) || isset($_GET['id']))
		{
			$pjBookingModel = pjBookingModel::factory()
				->select("t1.*, t2.content as fleet, t3.content as reason, t4.content as service, t5.fname, t5.lname, t5.email, t5.phone, t5.company, t5.address, t5.city, t5.state, t5.zip, t6.content as country,
                                AES_DECRYPT(t1.cc_type, '".PJ_SALT."') AS `cc_type`,
								AES_DECRYPT(t1.cc_num, '".PJ_SALT."') AS `cc_num`,
								AES_DECRYPT(t1.cc_exp_month, '".PJ_SALT."') AS `cc_exp_month`,
								AES_DECRYPT(t1.cc_exp_year, '".PJ_SALT."') AS `cc_exp_year`,
								AES_DECRYPT(t1.cc_code, '".PJ_SALT."') AS `cc_code`")
				->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.fleet_id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
				->join('pjMultiLang', "t3.model='pjReason' AND t3.foreign_id=t1.reason_id AND t3.field='name' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
				->join('pjMultiLang', "t4.model='pjService' AND t4.foreign_id=t1.service_id AND t4.field='name' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
				->join('pjClient', "t5.id=t1.client_id", 'left outer')
				->join('pjMultiLang', "t6.model='pjCountry' AND t6.foreign_id=t5.country_id AND t6.field='name' AND t6.locale='".$this->getLocaleId()."'", 'left outer');
						
			if(!isset($_GET['id']))
			{
				if (isset($_GET['record']) && $_GET['record'] != '')
				{
					$pjBookingModel->whereIn("t1.id", explode(",", $_GET['record']));			
				}else{
					$pjBookingModel->where("(DATE_FORMAT(t1.booking_date, '%Y-%m-%d')=DATE_FORMAT(NOW(), '%Y-%m-%d'))")	;
					$pjBookingModel->where("t1.status <> 'cancelled'");
				}
			}else{
				$pjBookingModel->where("t1.id", $_GET['id']);
				
				$extras = NULL;
				$extra_arr = array();
				$avail_extra_arr = pjBookingExtraModel::factory()
					->join('pjMultiLang', "t2.model='pjExtra' AND t2.foreign_id=t1.extra_id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjExtra', "t1.extra_id=t3.id", 'left')
					->select("t1.*, t2.content as name, t3.price, t3.per")
					->where('t1.booking_id', $_GET['id'])
					->orderBy("name ASC")
					->findAll()->getData();
				
				foreach($avail_extra_arr as $v)
				{
					$extra_arr[] = pjSanitize::html($v['name']) . " (" . pjUtil::formatCurrencySign($v['price'], $this->option_arr['o_currency']) .  ($v['per'] == 'person' ? ' ' . __('lblPerPerson', true) : '') . ')';
				}
				
				$temp_booking_arr = $pjBookingModel->findAll()->getData();
				if(count($temp_booking_arr) > 0)
				{
					$booking_arr = $temp_booking_arr[0];
					if(isset($booking_arr['service_id']) && (int)$booking_arr['service_id'] >0)
					{
						$included_extra_arr = pjServiceExtraModel::factory()
							->join('pjMultiLang', "t2.model='pjExtra' AND t2.foreign_id=t1.extra_id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
							->join('pjExtra', "t1.extra_id=t3.id", 'left')
							->select("t1.*, t2.content as name, t3.price, t3.per")
							->where('t1.service_id', $booking_arr['service_id'])
							->orderBy("name ASC")
							->findAll()->getData();
					
						foreach($included_extra_arr as $v)
						{
							$extra_arr[] = pjSanitize::html($v['name']) . " (" . pjUtil::formatCurrencySign($v['price'], $this->option_arr['o_currency']) .  ($v['per'] == 'person' ? ' ' . __('lblPerPerson', true) : '') . ')';
						}
					}
				}
				$extras = join("<br/>", $extra_arr);
				$this->set('extras', $extras);
			}
			$transfer_arr = $pjBookingModel
				->orderBy("t1.created DESC")
				->findAll()
				->getData();
		}		
		$this->set('transfer_arr', $transfer_arr);
	}
	
	public function pjActionDeleteBooking()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			$response = array();
			$pjBookingModel = pjBookingModel::factory();
			if ($pjBookingModel->setAttributes(array('id' => $_GET['id']))->erase()->getAffectedRows() == 1)
			{
				pjBookingPaymentModel::factory()->where('booking_id', $_GET['id'])->eraseAll();
				pjBookingExtraModel::factory()->where('booking_id', $_GET['id'])->eraseAll();
				$response['code'] = 200;
			} else {
				$response['code'] = 100;
			}
			pjAppController::jsonResponse($response);
		}
		exit;
	}
	
	public function pjActionDeleteBookingBulk()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			if (isset($_POST['record']) && count($_POST['record']) > 0)
			{
				$pjBookingModel = pjBookingModel::factory();
				$pjBookingModel->whereIn('id', $_POST['record'])->eraseAll();
				pjBookingPaymentModel::factory()->whereIn('booking_id', $_POST['record'])->eraseAll();
				pjBookingExtraModel::factory()->whereIn('booking_id', $_POST['record'])->eraseAll();
			}
		}
		exit;
	}
	
	public function pjActionCreate()
	{
		$this->checkLogin();
		
		if ($this->isAdmin() || $this->isEditor())
		{
			if (isset($_POST['booking_create']))
			{
				$_date = $_POST['booking_date']; unset($_POST['booking_date']);
				if(count(explode(" ", $_date)) == 3)
				{
					list($date, $time, $period) = explode(" ", $_date);
					$time = pjUtil::formatTime($time . ' ' . $period, $this->option_arr['o_time_format']);
				}else{
					list($date, $time) = explode(" ", $_date);
					$time = pjUtil::formatTime($time, $this->option_arr['o_time_format']);
				}
				
				// the voucher is decided here, from the code alone: posted discount/voucher ids are never trusted
				$v_code_posted = isset($_POST['voucher_code']) && is_string($_POST['voucher_code']) ? $_POST['voucher_code'] : '';
				unset($_POST['voucher_code'], $_POST['voucher_id'], $_POST['discount']);
				
				$data = array();
				$data['uuid'] = pjUtil::uuid();
				$data['ip'] = pjUtil::getClientIp();
				$data['booking_date'] = pjUtil::formatDate($date, $this->option_arr['o_date_format']) . ' ' . $time;
				if($_POST['is_single'] == 'F')
				{
					$data['return_address'] = ':NULL';
				}
				$data['c_flight_time'] = isset($_POST['c_flight_time']) ? date("H:i:s", strtotime($_POST['c_flight_time'])) : ':NULL';
				
				if(!isset($_POST['client_id']) || (isset($_POST['client_id']) && $_POST['client_id'] == ''))
				{
					$c_data = array();
					$c_data['title'] = isset($_POST['c_title']) ? $_POST['c_title'] : ':NULL';
					$c_data['fname'] = isset($_POST['c_fname']) ? $_POST['c_fname'] : ':NULL';
					$c_data['lname'] = isset($_POST['c_lname']) ? $_POST['c_lname'] : ':NULL';
					$c_data['email'] = isset($_POST['c_email']) ? $_POST['c_email'] : ':NULL';
					$c_data['password'] = pjUtil::getRandomPassword(6);
					$c_data['phone'] = isset($_POST['c_phone']) ? $_POST['c_phone'] : ':NULL';
					$c_data['status'] = 'T';
					if($c_data['email'] != ':NULL')
					{
						$pjClientModel = pjClientModel::factory();
						$client_arr = $pjClientModel->where('email', $c_data['email'])->limit(1)->findAll()->getData();
						if(count($client_arr) == 1)
						{
							$data['client_id'] = $client_arr[0]['id'];
						}else{
							$client_id = $pjClientModel->reset()->setAttributes($c_data)->insert()->getInsertId();
							if ($client_id !== false && (int) $client_id > 0)
							{
								$data['client_id'] = $client_id;
								pjAppController::pjActionAccountSend($this->option_arr, $client_id, PJ_SALT, $this->getLocaleId());
							}
						}
					}
				}
				
				$v_price = NULL;
				if (pjVoucherModel::normalize($v_code_posted) !== '' && !empty($_POST['fleet_id']) && !empty($_POST['service_id']) && pjAppController::isRealDate($date, $this->option_arr['o_date_format']))
				{
					$v_extra = isset($_POST['extra_id']) && is_array($_POST['extra_id']) ? array_values($_POST['extra_id']) : array();
					$v_price = pjAppController::calPrice((int) $_POST['fleet_id'], (int) $_POST['service_id'], $v_extra, isset($_POST['passengers']) ? $_POST['passengers'] : 1, $this->option_arr, $v_code_posted, substr($data['booking_date'], 0, 10), substr($data['booking_date'], 11, 8));
					if ($v_price['voucher_status'] == 'OK')
					{
						$data['sub_total'] = round($v_price['subtotal'], 2);
						$data['discount'] = round($v_price['discount'], 2);
						$data['tax'] = round($v_price['tax'], 2);
						$data['total'] = round($v_price['total'], 2);
						$data['deposit'] = round($v_price['deposit'], 2);
						$data['voucher_id'] = $v_price['voucher_id'];
						$data['voucher_code'] = $v_price['voucher_applied'];
					} else {
						$v_price = NULL;
					}
				}
				
				$id = pjBookingModel::factory(array_merge($_POST, $data))->insert()->getInsertId();
				
				if ($id !== false && (int) $id > 0)
				{
					if ($v_price !== NULL)
					{
						pjVoucherUsageModel::factory()->setAttributes(array(
							'voucher_id' => $v_price['voucher_id'],
							'booking_id' => $id,
							'voucher_code' => $v_price['voucher_applied'],
							'discount_type' => $v_price['voucher_type'],
							'discount_value' => $v_price['voucher_value'],
							'discount_amount' => $v_price['discount'],
							'subtotal_before' => $v_price['subtotal'],
							'currency' => $this->option_arr['o_currency'],
							'client_email' => !empty($_POST['c_email']) ? $_POST['c_email'] : ':NULL',
							'ip' => pjUtil::getClientIp()
						))->insert();
					}
					
					$pjBookingExtraModel = pjBookingExtraModel::factory();
					if (isset($_POST['extra_id']) && is_array($_POST['extra_id']) && count($_POST['extra_id']) > 0)
					{
						$pjBookingExtraModel->begin();
						foreach ($_POST['extra_id'] as $extra_id)
						{
							$pjBookingExtraModel
							->reset()
							->set('booking_id', $id)
							->set('extra_id', $extra_id)
							->insert();
						}
						$pjBookingExtraModel->commit();
					}
					
					$err = 'ABB03';
				}else{
					$err = 'ABB04';
				}
				
				pjUtil::redirect(PJ_INSTALL_URL. "index.php?controller=pjAdminBookings&action=pjActionIndex&err=$err");
			}else{
				$country_arr = pjCountryModel::factory()
					->select('t1.id, t2.content AS country_title')
					->join('pjMultiLang', "t2.model='pjCountry' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->orderBy('`country_title` ASC')
					->findAll()
					->getData();
						
				$this->set('country_arr', $country_arr);
				
				$reason_arr = pjReasonModel::factory()
					->select('t1.id, t2.content AS name')
					->join('pjMultiLang', "t2.model='pjReason' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->orderBy('t2.content ASC')
					->findAll()
					->getData();
				
				$this->set('reason_arr', $reason_arr);
				
				$client_arr = pjClientModel::factory()->select('t1.*')->orderBy('`fname` ASC')->findAll()->getData();
				
				$this->set('client_arr', $client_arr);
				
				$fleet_arr = pjFleetModel::factory()
					->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->select("t1.*, t2.content as fleet")
					->where('t1.status', 'T')
					->orderBy("fleet ASC")
					->findAll()->getData();
				
				$this->set('fleet_arr', $fleet_arr);

				$api_key = isset($this->option_arr['o_google_api_key']) && !empty($this->option_arr['o_google_api_key']) ? '&key=' . $this->option_arr['o_google_api_key'] : '';
				$this->appendJs('//maps.googleapis.com/maps/api/js?libraries=places' . $api_key, null, true);
				$this->appendJs('jquery-ui-sliderAccess.js', PJ_THIRD_PARTY_PATH . 'timepicker/');
				$this->appendJs('jquery-ui-timepicker-addon.js', PJ_THIRD_PARTY_PATH . 'timepicker/');
				$this->appendCss('jquery-ui-timepicker-addon.css', PJ_THIRD_PARTY_PATH . 'timepicker/');
				$this->appendJs('chosen.jquery.min.js', PJ_THIRD_PARTY_PATH . 'chosen/');
				$this->appendCss('chosen.css', PJ_THIRD_PARTY_PATH . 'chosen/');
				$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
				$this->appendJs('additional-methods.js', PJ_THIRD_PARTY_PATH . 'validate/');
				$this->appendJs('pjAdminBookings.js');
			}
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionUpdate()
	{
		$this->checkLogin();
		
		if ($this->isAdmin() || $this->isEditor())
		{
			if (isset($_POST['booking_update']))
			{
				$pjBookingModel = pjBookingModel::factory();
				
				$data = array();
				$arr = $pjBookingModel->find($_POST['id'])->getData();
				if (empty($arr))
				{
					pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminBookings&action=pjActionIndex&err=ABB08");
				}

				if(count(explode(" ", $_POST['booking_date'])) == 3)
				{
					list($date, $time, $period) = explode(" ", $_POST['booking_date']);
					$time = pjUtil::formatTime($time . ' ' . $period, $this->option_arr['o_time_format']);
				}else{
					list($date, $time) = explode(" ", $_POST['booking_date']);
					$time = pjUtil::formatTime($time, $this->option_arr['o_time_format']);
				}
				unset($_POST['booking_date']);
				
				// the voucher on an enquiry is set by the customer, never by this form; only its discount amount follows the price
				unset($_POST['voucher_id'], $_POST['voucher_code']);
				if (!empty($arr['voucher_code']))
				{
					$v_sub = isset($_POST['sub_total']) ? (float) $_POST['sub_total'] : (float) $arr['sub_total'];
					$v_disc = isset($_POST['discount']) ? (float) $_POST['discount'] : (float) $arr['discount'];
					$data['discount'] = round(max(0, min($v_disc, $v_sub)), 2);
				} else {
					unset($_POST['discount']);
				}
				
				$data['ip'] = pjUtil::getClientIp();
				$data['booking_date'] = pjUtil::formatDate($date, $this->option_arr['o_date_format']) . ' ' . $time;
				if($_POST['is_single'] == 'F')
				{
					$data['return_address'] = ':NULL';
				}
				$data['c_flight_time'] = isset($_POST['c_flight_time']) ? date("H:i:s", strtotime($_POST['c_flight_time'])) : ':NULL';
				
				if(!isset($_POST['client_id']) || (isset($_POST['client_id']) && $_POST['client_id'] == ''))
				{
					$c_data = array();
					$c_data['title'] = isset($_POST['c_title']) ? $_POST['c_title'] : ':NULL';
					$c_data['fname'] = isset($_POST['c_fname']) ? $_POST['c_fname'] : ':NULL';
					$c_data['lname'] = isset($_POST['c_lname']) ? $_POST['c_lname'] : ':NULL';
					$c_data['email'] = isset($_POST['c_email']) ? $_POST['c_email'] : ':NULL';
					$c_data['password'] = pjUtil::getRandomPassword(6);
					$c_data['phone'] = isset($_POST['c_phone']) ? $_POST['c_phone'] : ':NULL';
					$c_data['status'] = 'T';
					if($c_data['email'] != ':NULL')
					{
						$pjClientModel = pjClientModel::factory();
						$client_arr = $pjClientModel->where('email', $c_data['email'])->limit(1)->findAll()->getData();
						if(count($client_arr) == 1)
						{
							$data['client_id'] = $client_arr[0]['id'];
						}else{
							$client_id = $pjClientModel->reset()->setAttributes($c_data)->insert()->getInsertId();
							if ($client_id !== false && (int) $client_id > 0)
							{
								$data['client_id'] = $client_id;
								pjAppController::pjActionAccountSend($this->option_arr, $client_id, PJ_SALT, $this->getLocaleId());
							}
						}
					}
				}
								
				$pjBookingModel->reset()->where('id', $_POST['id'])->limit(1)->modifyAll(array_merge($_POST, $data));
				
				$pjBookingExtraModel = pjBookingExtraModel::factory();
				$pjBookingExtraModel->where('booking_id', $_POST['id'])->eraseAll();
				if (isset($_POST['extra_id']) && is_array($_POST['extra_id']) && count($_POST['extra_id']) > 0)
				{
					$pjBookingExtraModel->begin();
					foreach ($_POST['extra_id'] as $extra_id)
					{
						$pjBookingExtraModel
						->reset()
						->set('booking_id', $_POST['id'])
						->set('extra_id', $extra_id)
						->insert();
					}
					$pjBookingExtraModel->commit();
				}
				
				$err = 'ABB01';
				pjUtil::redirect(PJ_INSTALL_URL. "index.php?controller=pjAdminBookings&action=pjActionIndex&err=$err");
			}else{
				
				$arr = pjBookingModel::factory()
					->find($_GET['id'])
					->getData();

				if(count($arr) <= 0)
				{
					pjUtil::redirect(PJ_INSTALL_URL. "index.php?controller=pjAdminBookings&action=pjActionIndex&err=ABB08");
				}
				
				$country_arr = pjCountryModel::factory()
							->select('t1.id, t2.content AS country_title')
							->join('pjMultiLang', "t2.model='pjCountry' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
							->orderBy('`country_title` ASC')->findAll()->getData();
						
				$this->set('country_arr', $country_arr);
				$this->set('arr', $arr);
				
				if (!empty($arr['voucher_code']))
				{
					// the voucher as it was when the customer used it
					$usage_arr = pjVoucherUsageModel::factory()->where('t1.booking_id', $arr['id'])->orderBy('t1.id DESC')->limit(1)->findAll()->getData();
					$this->set('voucher_usage', !empty($usage_arr) ? $usage_arr[0] : array());
				}
				
				$client_arr = pjClientModel::factory()->select('t1.*')->orderBy('`fname` ASC')->findAll()->getData();
				$this->set('client_arr', $client_arr);
				
				$reason_arr = pjReasonModel::factory()
					->select('t1.id, t2.content AS name')
					->join('pjMultiLang', "t2.model='pjReason' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->orderBy('t2.content ASC')
					->findAll()
					->getData();
				
				$this->set('reason_arr', $reason_arr);
				
				$fleet_arr = pjFleetModel::factory()
					->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->select("t1.*, t2.content as fleet")
					->where('t1.status', 'T')
					->orderBy("fleet ASC")
					->findAll()->getData();
				$this->set('fleet_arr', $fleet_arr);
				
				$service_arr = pjServiceModel::factory()
					->join('pjMultiLang', "t2.model='pjService' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->select("t1.*, t2.content as name")
					->where('t1.fleet_id', $arr['fleet_id'])
					->orderBy("name ASC")
					->findAll()->getData();
				$this->set('service_arr', $service_arr);
				
				if(isset($arr['service_id']) && (int)$arr['service_id'] >0)
				{
					$pjServiceExtraModel = pjServiceExtraModel::factory();
					$included_extra_arr = $pjServiceExtraModel
						->join('pjMultiLang', "t2.model='pjExtra' AND t2.foreign_id=t1.extra_id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
						->join('pjExtra', "t1.extra_id=t3.id", 'left')
						->select("t1.*, t2.content as name, t3.price, t3.per")
						->where('t1.service_id', $arr['service_id'])
						->orderBy("name ASC")
						->findAll()->getData();
					$this->set('included_extra_arr', $included_extra_arr);
					$included_extra_id_arr = $pjServiceExtraModel->findAll()->getDataPair(null, 'extra_id');
				}
				
				$pjFleetExtraModel = pjFleetExtraModel::factory()
					->join('pjMultiLang', "t2.model='pjExtra' AND t2.foreign_id=t1.extra_id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjExtra', "t1.extra_id=t3.id", 'left')
					->select("t1.*, t2.content as name, t3.price, t3.per")
					->where('t1.fleet_id', $arr['fleet_id'])
					->orderBy("name ASC");
				if(isset($included_extra_id_arr) && !empty($included_extra_id_arr))
				{
					$pjFleetExtraModel->whereNotIn('extra_id', $included_extra_id_arr);
				}
				$avail_extra_arr = $pjFleetExtraModel->findAll()->getData();
				$this->set('avail_extra_arr', $avail_extra_arr);
				
				$extra_id_arr = pjBookingExtraModel::factory()->where('booking_id', $_GET['id'])->findAll()->getDataPair(null, 'extra_id');
				$this->set('extra_id_arr', $extra_id_arr);
				
				$api_key = isset($this->option_arr['o_google_api_key']) && !empty($this->option_arr['o_google_api_key']) ? '&key=' . $this->option_arr['o_google_api_key'] : '';
				$this->appendJs('//maps.googleapis.com/maps/api/js?libraries=places' . $api_key, null, true);
				$this->appendJs('chosen.jquery.min.js', PJ_THIRD_PARTY_PATH . 'chosen/');
				$this->appendCss('chosen.css', PJ_THIRD_PARTY_PATH . 'chosen/');
				$this->appendJs('jquery-ui-sliderAccess.js', PJ_THIRD_PARTY_PATH . 'timepicker/');
				$this->appendJs('jquery-ui-timepicker-addon.js', PJ_THIRD_PARTY_PATH . 'timepicker/');
				$this->appendCss('jquery-ui-timepicker-addon.css', PJ_THIRD_PARTY_PATH . 'timepicker/');
				$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
				$this->appendJs('additional-methods.js', PJ_THIRD_PARTY_PATH . 'validate/');
				$this->appendJs('pjAdminBookings.js');
			}
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionGetServices()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			if(isset($_GET['fleet_id']) && (int) $_GET['fleet_id'] > 0)
			{
				$fleet_id = $_GET['fleet_id'];
				
				$service_arr = pjServiceModel::factory()
					->join('pjMultiLang', "t2.model='pjService' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->select("t1.*, t2.content as name")
					->where('t1.fleet_id', $fleet_id)
					->orderBy("name ASC")
					->findAll()->getData();
				$this->set('service_arr', $service_arr);
			}
		}
	}

	public function pjActionCheckVoucher()
	{
		$this->setAjax(true);
		
		if ($this->isXHR() && ($this->isAdmin() || $this->isEditor()))
		{
			$code = isset($_POST['voucher_code']) && is_string($_POST['voucher_code']) ? $_POST['voucher_code'] : '';
			$fleet_id = isset($_POST['fleet_id']) ? (int) $_POST['fleet_id'] : 0;
			$service_id = isset($_POST['service_id']) ? (int) $_POST['service_id'] : 0;
			if (pjVoucherModel::normalize($code) === '')
			{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 'empty', 'text' => __('lblAdmVoucherErrEmpty', true)));
			}
			if ($fleet_id <= 0 || $service_id <= 0)
			{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 'select', 'text' => __('lblAdmVoucherErrSelect', true)));
			}
			$dt = pjAppController::getVoucherDateTime(array(
				'booking_date' => isset($_POST['booking_date_only']) ? $_POST['booking_date_only'] : '',
				'booking_time' => isset($_POST['booking_time_only']) ? $_POST['booking_time_only'] : ''
			), $this->option_arr);
			$extra = isset($_POST['extra_id']) && is_array($_POST['extra_id']) ? array_values($_POST['extra_id']) : array();
			$price = pjAppController::calPrice($fleet_id, $service_id, $extra, isset($_POST['passengers']) ? $_POST['passengers'] : 1, $this->option_arr, $code, $dt[0], $dt[1]);
			if ($price['voucher_status'] == 'OK')
			{
				pjAppController::jsonResponse(array(
					'status' => 'OK',
					'code' => $price['voucher_applied'],
					'type' => $price['voucher_type'],
					'value' => $price['voucher_value'],
					'discount' => round($price['discount'], 2),
					'text' => str_replace('%s', pjUtil::formatCurrencySign(number_format($price['discount'], 2), $this->option_arr['o_currency']), __('lblAdmVoucherSaved', true))
				));
			}
			$map = array('empty' => 'lblAdmVoucherErrEmpty', 'invalid' => 'lblAdmVoucherErrInvalid', 'notfound' => 'lblAdmVoucherErrNotFound', 'expired' => 'lblAdmVoucherErrExpired', 'fleet' => 'lblAdmVoucherErrFleet', 'date' => 'lblAdmVoucherErrDate');
			$key = isset($map[$price['voucher_status']]) ? $map[$price['voucher_status']] : 'lblAdmVoucherErrInvalid';
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => $price['voucher_status'], 'text' => __($key, true)));
		}
		exit;
	}

	public function pjActionGetExtras()
	{
		$this->setAjax(true);
		
		if ($this->isXHR())
		{
			if(isset($_POST['fleet_id']) && (int)$_POST['fleet_id'] >0)
			{
				if(isset($_POST['service_id']) && (int)$_POST['service_id'] >0)
				{
					$pjServiceExtraModel = pjServiceExtraModel::factory();
					$included_extra_arr = $pjServiceExtraModel
						->join('pjMultiLang', "t2.model='pjExtra' AND t2.foreign_id=t1.extra_id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
						->join('pjExtra', "t1.extra_id=t3.id", 'left')
						->select("t1.*, t2.content as name, t3.price, t3.per")
						->where('t1.service_id', $_POST['service_id'])
						->orderBy("name ASC")
						->findAll()->getData();
					$this->set('included_extra_arr', $included_extra_arr);
					$included_extra_id_arr = $pjServiceExtraModel->findAll()->getDataPair(null, 'extra_id');
				}
				
				$pjFleetExtraModel = pjFleetExtraModel::factory()
					->join('pjMultiLang', "t2.model='pjExtra' AND t2.foreign_id=t1.extra_id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjExtra', "t1.extra_id=t3.id", 'left')
					->select("t1.*, t2.content as name, t3.price, t3.per")
					->where('t1.fleet_id', $_POST['fleet_id'])
					->orderBy("name ASC");
				if(isset($included_extra_id_arr) && !empty($included_extra_id_arr))
				{
					$pjFleetExtraModel->whereNotIn('extra_id', $included_extra_id_arr);
				}
				$avail_extra_arr = $pjFleetExtraModel->findAll()->getData();
				$this->set('avail_extra_arr', $avail_extra_arr);
			}
		}
	}
	
	public function pjActionResend()
	{
		$this->checkLogin();
		
		if ($this->isAdmin() || $this->isEditor())
		{
			if (isset($_POST['reminder']))
			{
				$pjEmail = new pjEmail();
				if ($this->option_arr['o_send_email'] == 'smtp')
				{
					$pjEmail
						->setTransport('smtp')
						->setSmtpHost($this->option_arr['o_smtp_host'])
						->setSmtpPort($this->option_arr['o_smtp_port'])
						->setSmtpUser($this->option_arr['o_smtp_user'])
						->setSmtpPass($this->option_arr['o_smtp_pass'])
						->setSender($this->option_arr['o_smtp_user'])
					;
				}
				
				$pjEmail
					->setContentType('text/html')
					->setTo($_POST['to'])
					->setFrom($this->getAdminEmail())
					->setSubject($_POST['subject']);
				if ($pjEmail->send($_POST['message']))
				{
					$err = 'AB09';
				} else {
					$err = 'AB10';
				}
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminBookings&action=pjActionIndex&err=$err");
			} else {
				
				$arr = pjBookingModel::factory()
					->select("t1.*, t2.content as fleet, t3.content as reason, t4.content as service, t5.fname, t5.lname, t5.email, t5.phone,
                                AES_DECRYPT(t1.cc_type, '".PJ_SALT."') AS `cc_type`,
								AES_DECRYPT(t1.cc_num, '".PJ_SALT."') AS `cc_num`,
								AES_DECRYPT(t1.cc_exp_month, '".PJ_SALT."') AS `cc_exp_month`,
								AES_DECRYPT(t1.cc_exp_year, '".PJ_SALT."') AS `cc_exp_year`,
								AES_DECRYPT(t1.cc_code, '".PJ_SALT."') AS `cc_code`")
					->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.fleet_id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjMultiLang', "t3.model='pjReason' AND t3.foreign_id=t1.reason_id AND t3.field='name' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjMultiLang', "t4.model='pjService' AND t4.foreign_id=t1.service_id AND t4.field='name' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjClient', "t5.id=t1.client_id", 'left outer')
					->find($_GET['id'])
					->getData();
					
				if (count($arr) === 0)
				{
					pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminBookings&action=pjActionIndex&err=AB08");
				}
												 				
				$arr['data'] = pjAppController::getTokens($this->option_arr, $arr, PJ_SALT, $this->getLocaleId());
				
				$lang_message = pjMultiLangModel::factory()->select('t1.*')
											 ->where('t1.model','pjOption')
											 ->where('t1.locale', $this->getLocaleId())
											 ->where('t1.field', 'o_email_confirmation_message')
											 ->limit(0, 1)
											 ->findAll()->getData();
				$lang_subject = pjMultiLangModel::factory()->select('t1.*')
											 ->where('t1.model','pjOption')
											 ->where('t1.locale', $this->getLocaleId())
											 ->where('t1.field', 'o_email_confirmation_subject')
											 ->limit(0, 1)
											 ->findAll()->getData();
				
				$this->set('arr', $arr);
				$this->set('lang_subject', $lang_subject[0]['content']);
				$this->set('lang_message', $lang_message[0]['content']);
				
				$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
				$this->appendJs('tinymce.min.js', PJ_THIRD_PARTY_PATH . 'tinymce/');
				$this->appendJs('pjAdminBookings.js');
			}
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionCancel()
	{
		$this->checkLogin();
	
		if ($this->isAdmin() || $this->isEditor())
		{
			if (isset($_POST['reminder']))
			{
				$pjEmail = new pjEmail();
				if ($this->option_arr['o_send_email'] == 'smtp')
				{
					$pjEmail
						->setTransport('smtp')
						->setSmtpHost($this->option_arr['o_smtp_host'])
						->setSmtpPort($this->option_arr['o_smtp_port'])
						->setSmtpUser($this->option_arr['o_smtp_user'])
						->setSmtpPass($this->option_arr['o_smtp_pass'])
						->setSender($this->option_arr['o_smtp_user'])
					;
				}
	
				$pjEmail
					->setContentType('text/html')
					->setTo($_POST['to'])
					->setFrom($this->getAdminEmail())
					->setSubject($_POST['subject']);
				if ($pjEmail->send($_POST['message']))
				{
					$err = 'AB13';
				} else {
					$err = 'AB14';
				}
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminBookings&action=pjActionIndex&err=$err");
			} else {
	
				$arr = pjBookingModel::factory()
					->select("t1.*, t2.content as fleet, t3.content as reason, t4.content as service, t5.fname, t5.lname, t5.email, t5.phone,
                                AES_DECRYPT(t1.cc_type, '".PJ_SALT."') AS `cc_type`,
								AES_DECRYPT(t1.cc_num, '".PJ_SALT."') AS `cc_num`,
								AES_DECRYPT(t1.cc_exp_month, '".PJ_SALT."') AS `cc_exp_month`,
								AES_DECRYPT(t1.cc_exp_year, '".PJ_SALT."') AS `cc_exp_year`,
								AES_DECRYPT(t1.cc_code, '".PJ_SALT."') AS `cc_code`")
					->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.fleet_id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjMultiLang', "t3.model='pjReason' AND t3.foreign_id=t1.reason_id AND t3.field='name' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjMultiLang', "t4.model='pjService' AND t4.foreign_id=t1.service_id AND t4.field='name' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjClient', "t5.id=t1.client_id", 'left outer')
					->find($_GET['id'])
					->getData();
					
				if (count($arr) === 0)
				{
					pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminBookings&action=pjActionIndex&err=AB08");
				}
					
				$arr['data'] = pjAppController::getTokens($this->option_arr, $arr, PJ_SALT, $this->getLocaleId());
	
				$lang_message = pjMultiLangModel::factory()->select('t1.*')
					->where('t1.model','pjOption')
					->where('t1.locale', $this->getLocaleId())
					->where('t1.field', 'o_email_cancel_message')
					->limit(0, 1)
					->findAll()->getData();
				$lang_subject = pjMultiLangModel::factory()->select('t1.*')
					->where('t1.model','pjOption')
					->where('t1.locale', $this->getLocaleId())
					->where('t1.field', 'o_email_cancel_subject')
					->limit(0, 1)
					->findAll()->getData();
	
				$this->set('arr', $arr);
				$this->set('lang_subject', $lang_subject[0]['content']);
				$this->set('lang_message', $lang_message[0]['content']);
	
				$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
				$this->appendJs('tinymce.min.js', PJ_THIRD_PARTY_PATH . 'tinymce/');
				$this->appendJs('pjAdminBookings.js');
			}
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionSendSms()
	{
		$this->checkLogin();
		
		if ($this->isAdmin() || $this->isEditor())
		{
			if (isset($_POST['send_sms']) && isset($_POST['to']) && !empty($_POST['to']) && !empty($_POST['message']) && !empty($_POST['id']))
			{
				$params = array(
					'text' => $_POST['message'],
					'type' => 'unicode',						
					'key' => md5($this->option_arr['private_key'] . PJ_SALT)
				);
				
				$params['number'] = $_POST['to'];
				$result = $this->requestAction(array('controller' => 'pjSms', 'action' => 'pjActionSend', 'params' => $params), array('return'));
			
				if (isset($result) && (int) $result === 1)
				{
					$err = 'AB11';
				}else{
					$err = 'AB12';
				}
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminBookings&action=pjActionUpdate&id=".$_POST['id']."&err=$err");
			} else {
				
				$arr = pjBookingModel::factory()
					->select("t1.*, t2.content as fleet, t3.content as reason, t4.content as service, t5.fname, t5.lname, t5.email, t5.phone,
                                AES_DECRYPT(t1.cc_type, '".PJ_SALT."') AS `cc_type`,
								AES_DECRYPT(t1.cc_num, '".PJ_SALT."') AS `cc_num`,
								AES_DECRYPT(t1.cc_exp_month, '".PJ_SALT."') AS `cc_exp_month`,
								AES_DECRYPT(t1.cc_exp_year, '".PJ_SALT."') AS `cc_exp_year`,
								AES_DECRYPT(t1.cc_code, '".PJ_SALT."') AS `cc_code`")
					->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.fleet_id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjMultiLang', "t3.model='pjReason' AND t3.foreign_id=t1.reason_id AND t3.field='name' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjMultiLang', "t4.model='pjService' AND t4.foreign_id=t1.service_id AND t4.field='name' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
					->join('pjClient', "t5.id=t1.client_id", 'left outer')
					->find($_GET['id'])
					->getData();
					
				if (count($arr) === 0)
				{
					pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminBookings&action=pjActionIndex&err=AB08");
				}
												 				
				$arr['data'] = pjAppController::getTokens($this->option_arr, $arr, PJ_SALT, $this->getLocaleId());
				
				$lang_message = pjMultiLangModel::factory()->select('t1.*')
											 ->where('t1.model','pjOption')
											 ->where('t1.locale', $this->getLocaleId())
											 ->where('t1.field', 'o_sms_confirmation_message')
											 ->limit(0, 1)
											 ->findAll()->getData();
					
				$this->set('arr', $arr);
				$this->set('lang_message', $lang_message[0]['content']);
				
				$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
				$this->appendJs('pjAdminBookings.js');
			}
		} else {
			$this->set('status', 2);
		}
	}
}
?>