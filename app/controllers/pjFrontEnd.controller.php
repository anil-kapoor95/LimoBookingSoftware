<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjFrontEnd extends pjFront
{
	public function __construct()
	{
		parent::__construct();
		$this->setAjax(true);
		$this->setLayout('pjActionEmpty');
	}

	public function pjActionLoad()
	{
		$this->setAjax(false);
		$this->setLayout('pjActionFront');
		
		// A fresh page load starts a new booking: drop any previously stored selection and entered details
		// (a logged-in client keeps their login and profile data via $_SESSION[defaultFrontClient]).
		unset($_SESSION[$this->defaultStore], $_SESSION[$this->defaultForm]);
		
		$_terms_conditions = pjMultiLangModel::factory()->select('t1.*')
			->where('t1.model','pjOption')
			->where('t1.locale', $this->getLocaleId())
			->where('t1.field', 'o_terms')
			->limit(0, 1)
			->findAll()->getData();
		$terms_conditions = '';
		if(!empty($_terms_conditions))
		{
			$terms_conditions = $_terms_conditions[0]['content'];
		}
		$this->set('terms_conditions', $terms_conditions);
		
		ob_start();
		header("Content-Type: text/javascript; charset=utf-8");
		header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
		header("Pragma: no-cache");
	}
	
	public function pjActionLoadCss()
	{
		$dm = new pjDependencyManager(PJ_INSTALL_PATH, PJ_THIRD_PARTY_PATH);
		$dm->load(PJ_CONFIG_PATH . 'dependencies.php')->resolve();
	
		$theme = $this->option_arr['o_theme'];
		$fonts = $this->option_arr['o_theme'];
		if(isset($_GET['theme']) && in_array($_GET['theme'], array('theme1', 'theme2', 'theme3', 'theme4', 'theme5', 'theme6', 'theme7', 'theme8', 'theme9', 'theme10', 'theme11')))
		{
			$theme = $_GET['theme'];
			$fonts = $_GET['theme'];
		}
		$arr = array(
				array('file' => 'bootstrap-datetimepicker.min.css', 'path' => $dm->getPath('pj_bootstrap_datetimepicker')),
				array('file' => "$fonts.css", 'path' => PJ_CSS_PATH . "fonts/"),
				array('file' => 'style.css', 'path' => PJ_CSS_PATH),
				array('file' => "$theme.css", 'path' => PJ_CSS_PATH . "themes/",
				array('file' => 'transitions.css', 'path' => PJ_CSS_PATH))
		);
		header("Content-Type: text/css; charset=utf-8");
		header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
		header("Pragma: no-cache");
		$theme11_design = '';
		if($theme == 'theme11')
		{
			$theme11_design = pjTheme11::buildCss($this->option_arr);
			echo pjTheme11::fontImport($this->option_arr);
		}
		foreach ($arr as $item)
		{
			ob_start();
			@readfile($item['path'] . $item['file']);
			$string = ob_get_contents();
			ob_end_clean();
				
			if ($string !== FALSE)
			{
				echo str_replace(
						array('../fonts/glyphicons', "pjWrapper"),
						array(
								PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/fonts/glyphicons',
								"pjWrapperLimoBooking_" . $theme
						),
						$string
				) . "\n";
			}
		}
		if($theme11_design != '')
		{
			echo str_replace("pjWrapper", "pjWrapperLimoBooking_" . $theme, $theme11_design) . "\n";
		}
		exit;
	}
	
	public function pjActionCaptcha()
	{
		$this->setAjax(true);
		header("Cache-Control: max-age=3600, private");
		$Captcha = new pjCaptcha(PJ_WEB_PATH.'obj/Anorexia.ttf', $this->defaultCaptcha, 6);
		$Captcha->setImage(PJ_IMG_PATH.'button.png')->init(isset($_GET['rand']) ? $_GET['rand'] : null);
		exit;
	}

	public function pjActionCheckCaptcha()
	{
		if (!isset($_GET['captcha']) || empty($_GET['captcha']) || strtoupper($_GET['captcha']) != $_SESSION[$this->defaultCaptcha]){
			echo 'false';
		}else{
			echo 'true';
		}
		exit;
	}
	
	public function pjActionSetService()
	{
		if($this->isXHR())
		{
			if($this->_is('fleet_id'))
			{
				$this->_unset('fleet_id');
			}
			if($this->_is('service_id'))
			{
				$this->_unset('service_id');
			}
			if(isset($_POST['fleet_id']) && (int) $_POST['fleet_id'] > 0)
			{
				$this->_set('fleet_id', $_POST['fleet_id']);
			}
			if(isset($_POST['service_id']) && (int) $_POST['service_id'] > 0)
			{
				$this->_set('service_id', $_POST['service_id']);
			}
			pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
		}
	}
	public function pjActionCheckLogin()
	{
		if($this->isXHR())
		{
			if(isset($_POST['lbs_login']))
			{
				$pjClientModel = pjClientModel::factory();
				
				$client = $pjClientModel
					->where('t1.email', $_POST['login_email'])
					->where(sprintf("t1.password = AES_ENCRYPT('%s', '%s')", pjObject::escapeString($_POST['login_password']), PJ_SALT))
					->limit(1)
					->findAll()
					->getData();
				
				if (count($client) != 1)
				{
					$client = $pjClientModel
						->reset()
						->where('t1.email', $_POST['login_email'])
						->limit(1)
						->findAll()
						->getData();
					if (count($client) != 1)
					{
						pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => __('front_email_does_not_exist', true)));
					}else{
						pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => __('front_incorrect_password', true)));
					}
				}else{
					if ($client[0]['status'] != 'T')
					{
						pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => __('front_your_account_disabled', true)));
					}else{
						$last_login = date("Y-m-d H:i:s");
							
						$client = $pjClientModel->reset()->find($client[0]['id'])->getData();
						
						$_SESSION[$this->defaultFrontClient] = $client;
				
						$_SESSION[$this->defaultForm]['c_email'] = $client['email'];
						$_SESSION[$this->defaultForm]['c_password'] = $client['password'];
						$_SESSION[$this->defaultForm]['c_fname'] = $client['fname'];
						$_SESSION[$this->defaultForm]['c_lname'] = $client['lname'];
						$_SESSION[$this->defaultForm]['c_phone'] = $client['phone'];
						
						$_SESSION[$this->defaultForm]['c_company'] = $client['company'];
						$_SESSION[$this->defaultForm]['c_address'] = $client['address'];
						$_SESSION[$this->defaultForm]['c_city'] = $client['city'];
						$_SESSION[$this->defaultForm]['c_state'] = $client['state'];
						$_SESSION[$this->defaultForm]['c_zip'] = $client['zip'];
						$_SESSION[$this->defaultForm]['c_country'] = $client['country_id'];
							
						$data = array();
						$data['last_login'] = $last_login;
						$pjClientModel->reset()->setAttributes(array('id' => $client['id']))->modify($data);
						pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
					}
				}
				
			}else{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => ''));
			}
		}
	}
	public function pjActionSendPassword()
	{
		if($this->isXHR())
		{
			$forgot_err = __('forgot_err', true);
			if(isset($_POST['lbs_forgot']))
			{
				$pjClientModel = pjClientModel::factory();
				$client = $pjClientModel
					->select("t1.*, AES_DECRYPT(t1.password, '".PJ_SALT."') AS `password`")
					->where('t1.email', $_POST['email'])
					->limit(1)
					->findAll()
					->getData();
	
				if (count($client) != 1)
				{
					pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => $forgot_err[100]));
				} else {
					$client = $client[0];
					if ($client['status'] != 'T')
					{
						pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => $forgot_err[101]));
					}
						
					pjAppController::pjActionForgotSend($this->option_arr, $client['id'], PJ_SALT, 'forgot');
						
					pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => $forgot_err[200]));
				}
			}else{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => $forgot_err[102]));
			}
		}
	}
	public function pjActionLogout()
	{
		if($this->isXHR())
		{
			if(isset($_SESSION[$this->defaultFrontClient]))
			{
				unset($_SESSION[$this->defaultFrontClient]);
			}
			pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => ''));
		}
	}
	
	public function pjActionSaveBooking()
	{
		if ($this->isXHR())
		{
			if (!isset($_POST['lbs_preview']) || !isset($_SESSION[$this->defaultForm]) || empty($_SESSION[$this->defaultForm]) || !isset($_SESSION[$this->defaultStore]) || empty($_SESSION[$this->defaultStore]))
			{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 109));
			}
			if ((int) $this->option_arr['o_bf_include_captcha'] === 3 && (!isset($_SESSION[$this->defaultForm]['captcha']) ||
					!pjCaptcha::validate($_SESSION[$this->defaultForm]['captcha'], $_SESSION[$this->defaultCaptcha]) ))
			{
				pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 110));
			}
	
			$STORE = @$_SESSION[$this->defaultStore];
			$FORM = @$_SESSION[$this->defaultForm];
			
			// The passengers value is checked again against the vehicle before anything is saved
			$pax_fleet = pjFleetModel::factory()->find($STORE['fleet_id'])->getData();
			$pax_max = !empty($pax_fleet) ? (int) $pax_fleet['passengers'] : 0;
			$pax_status = pjAppController::checkPassengers(isset($FORM['passengers']) ? $FORM['passengers'] : '', $pax_max);
			if ($pax_status != 'OK')
			{
				pjAppController::jsonResponse(array('code' => 123, 'text' => pjAppController::passengersMessage($pax_status, $pax_max)));
			}
			
			// A voucher that is no longer valid stops the booking before anything is saved
			if (!empty($FORM['voucher_code']))
			{
				$v_dt = pjAppController::getVoucherDateTime($FORM, $this->option_arr);
				$v_chk = pjVoucherModel::check($FORM['voucher_code'], $STORE['fleet_id'], $v_dt[0], $v_dt[1]);
				if ($v_chk['status'] != 'OK')
				{
					pjAppController::jsonResponse(array('code' => 121, 'text' => pjVoucherModel::message($v_chk['error'])));
				}
			}
	
			$data = array();
			$client_data = array();
			$pjClientModel = pjClientModel::factory();
				
			$data['client_id'] = ':NULL';
				
			$client_data['email'] = isset($FORM['c_email']) ? $FORM['c_email'] : ':NULL';
			$client_data['password'] = isset($FORM['c_password']) ? $FORM['c_password'] : 'pass';
			$client_data['email'] = isset($FORM['c_email']) ? $FORM['c_email'] : ':NULL';
			$client_data['title'] = isset($FORM['c_title']) ? $FORM['c_title'] : ':NULL';
			$client_data['fname'] = isset($FORM['c_fname']) ? $FORM['c_fname'] : ':NULL';
			$client_data['lname'] = isset($FORM['c_lname']) ? $FORM['c_lname'] : ':NULL';
			$client_data['phone'] = isset($FORM['c_phone']) ? $FORM['c_phone'] : ':NULL';
			$client_data['company'] = isset($FORM['c_company']) ? $FORM['c_company'] : ':NULL';
			$client_data['address'] = isset($FORM['c_address']) ? $FORM['c_address'] : ':NULL';
			$client_data['city'] = isset($FORM['c_city']) ? $FORM['c_city'] : ':NULL';
			$client_data['state'] = isset($FORM['c_state']) ? $FORM['c_state'] : ':NULL';
			$client_data['zip'] = isset($FORM['c_zip']) ? $FORM['c_zip'] : ':NULL';
			$client_data['country_id'] = isset($FORM['c_country']) ? $FORM['c_country'] : ':NULL';
				
			if($this->isFrontLogged())
			{
				$data['client_id'] = $_SESSION[$this->defaultFrontClient]['id'];
				$pjClientModel->reset()->where('id', $data['client_id'])->limit(1)->modifyAll($client_data);
			}else{
				if(isset($FORM['c_email']))
				{
					$client_arr = $pjClientModel->where('email', $FORM['c_email'])->limit(1)->findAll()->getData();
					if(count($client_arr) == 1)
					{
						$data['client_id'] = $client_arr[0]['id'];
						$pjClientModel->reset()->where('id', $client_arr[0]['id'])->limit(1)->modifyAll($client_data);
					}
				}
	
				if($data['client_id'] == ':NULL')
				{
					$client_data['status'] = 'T';
					$client_data['created'] = date('Y-m-d H:i:s');
	
					$client_id = $pjClientModel->reset()->setAttributes($client_data)->insert()->getInsertId();
					if ($client_id !== false && (int) $client_id > 0)
					{
						$data['client_id'] = $client_id;
						pjAppController::pjActionAccountSend($this->option_arr, $client_id, PJ_SALT, $this->getLocaleId());
					}
				}
			}
				
			$data['uuid'] = pjUtil::uuid();
			$data['fleet_id'] = $STORE['fleet_id'];
			$data['service_id'] = $STORE['service_id'];
			$data['ip'] = pjUtil::getClientIp();
			$data['status'] = $this->option_arr['o_booking_status'];
			$data['created'] = date('Y-m-d H:i:s');
			
			$passengers = isset($FORM['passengers']) ? $FORM['passengers'] : 1;
			$extra_id_arr = isset($FORM['extra_id']) && is_array($FORM['extra_id']) ? array_keys($FORM['extra_id']) : array();
			// The voucher is re-validated here: never trust the posted form, price it again on the server
			$v_code = isset($FORM['voucher_code']) ? pjVoucherModel::normalize($FORM['voucher_code']) : '';
			$v_dt = pjAppController::getVoucherDateTime($FORM, $this->option_arr);
			$price_arr = pjAppController::calPrice($STORE['fleet_id'], $STORE['service_id'], $extra_id_arr, $passengers, $this->option_arr, $v_code, $v_dt[0], $v_dt[1]);
			if ($v_code !== '' && $price_arr['voucher_status'] != 'OK')
			{
				pjAppController::jsonResponse(array('code' => 121, 'text' => pjVoucherModel::message($price_arr['voucher_status'])));
			}
			
			$data['sub_total'] = $price_arr['subtotal'];
			$data['tax'] = $price_arr['tax'];
			$data['total'] = $price_arr['total'];
			$data['deposit'] = $price_arr['deposit'];
			$data['discount'] = $price_arr['discount'];
			$data['voucher_id'] = $price_arr['voucher_id'] > 0 ? $price_arr['voucher_id'] : ':NULL';
			$data['voucher_code'] = $price_arr['voucher_status'] == 'OK' ? $price_arr['voucher_applied'] : ':NULL';
			$data['booking_date'] = pjUtil::formatDate($FORM['booking_date'], $this->option_arr['o_date_format']) . ' ' . date("H:i:s", strtotime($FORM['booking_time']));
			if($FORM['is_single'] == 'F')
			{
				$data['return_address'] = ':NULL';
			}
			$data['c_flight_time'] = isset($FORM['c_flight_time']) ? date("H:i:s", strtotime($FORM['c_flight_time'])) : ':NULL';
			
			$payment = ':NULL';
			if(isset($FORM['payment_method']))
			{
				if (isset($FORM['payment_method'])){
					$payment = $FORM['payment_method'];
				}
			}
				
			$pjBookingModel = pjBookingModel::factory();
			$id = $pjBookingModel->setAttributes(array_merge($FORM, $data))->insert()->getInsertId();
			if ($id !== false && (int) $id > 0)
			{
				$arr = $pjBookingModel
					->reset()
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
					->find($id)
					->getData();
	
				$pjBookingExtraModel = pjBookingExtraModel::factory();
				if (isset($FORM['extra_id']) && is_array($FORM['extra_id']) && count($FORM['extra_id']) > 0)
				{
					$pjBookingExtraModel->begin();
					foreach ($FORM['extra_id'] as $extra_id => $price)
					{
						$pjBookingExtraModel
						->reset()
						->set('booking_id', $id)
						->set('extra_id', $extra_id)
						->insert();
					}
					$pjBookingExtraModel->commit();
				}
				
				if ($price_arr['voucher_status'] == 'OK')
				{
					// snapshot of the voucher as it was used (the voucher itself can be edited or deleted later)
					pjVoucherUsageModel::factory()->setAttributes(array(
						'voucher_id' => $price_arr['voucher_id'],
						'booking_id' => $id,
						'voucher_code' => $price_arr['voucher_applied'],
						'discount_type' => $price_arr['voucher_type'],
						'discount_value' => $price_arr['voucher_value'],
						'discount_amount' => $price_arr['discount'],
						'subtotal_before' => $price_arr['subtotal'],
						'currency' => $this->option_arr['o_currency'],
						'client_email' => isset($FORM['c_email']) ? $FORM['c_email'] : ':NULL',
						'ip' => pjUtil::getClientIp()
					))->insert();
				}
				
				$pdata = array();
				$pdata['booking_id'] = $id;
				$pdata['payment_method'] = $payment;
				$pdata['payment_type'] = 'online';
				$pdata['amount'] = $arr['deposit'];
				$pdata['status'] = (float) $arr['deposit'] > 0 ? 'notpaid' : 'paid';
				pjBookingPaymentModel::factory()->setAttributes($pdata)->insert();
	
				pjAppController::pjActionConfirmSend($this->option_arr, $arr, PJ_SALT, 'confirm', $this->getLocaleId());
	
				unset($_SESSION[$this->defaultStore]);
				unset($_SESSION[$this->defaultForm]);
					
				// A 100% voucher leaves nothing to pay online: do not send the customer to a gateway for 0.00
				if ((float) $arr['deposit'] <= 0 && in_array($payment, array('paypal', 'authorize', 'stripe')))
				{
					$payment = 'cash';
				}
				$json = array('code' => 200, 'text' => '', 'booking_id' => $id, 'payment' => $payment);
				pjAppController::jsonResponse($json);
			}else {
				pjAppController::jsonResponse(array('code' => 'ERR', 'code' => 119));
			}
		}
	}
	
	public function pjActionConfirmAuthorize()
	{
		if (pjObject::getPlugin('pjAuthorize') === NULL)
		{
			$this->log('Authorize.NET plugin not installed');
			exit;
		}
		$pjBookingModel = pjBookingModel::factory();
	
		$booking_arr = $pjBookingModel
			->select("t1.*, t2.content as fleet, t3.content as reason, t4.content as service, t5.fname, t5.lname, t5.email, t5.phone")
			->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.fleet_id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
			->join('pjMultiLang', "t3.model='pjReason' AND t3.foreign_id=t1.reason_id AND t3.field='name' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
			->join('pjMultiLang', "t4.model='pjService' AND t4.foreign_id=t1.service_id AND t4.field='name' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
			->join('pjClient', "t5.id=t1.client_id", 'left outer')
			->find($_POST['x_invoice_num'])->getData();
		if (count($booking_arr) == 0)
		{
			$this->log('No such booking');
			pjUtil::redirect($this->option_arr['o_thankyou_page']);
		}
	
		if (count($booking_arr) > 0)
		{
			$params = array(
					'transkey' => $this->option_arr['o_authorize_transkey'],
					'x_login' => $this->option_arr['o_authorize_merchant_id'],
					'md5_setting' => $this->option_arr['o_authorize_md5_hash'],
					'key' => md5($this->option_arr['private_key'] . PJ_SALT)
			);
	
			$response = $this->requestAction(array('controller' => 'pjAuthorize', 'action' => 'pjActionConfirm', 'params' => $params), array('return'));
			if ($response !== FALSE && $response['status'] === 'OK')
			{
			    $pjBookingModel->reset()->set('id', $response['transaction_id'])->modify(array('status' => $this->option_arr['o_payment_status'], 'processed_on' => ':NOW()'));
	
			    pjBookingPaymentModel::factory()->where('booking_id', $response['transaction_id'])->where('payment_type', 'online')->limit(1)->modifyAll(array('status' => 'paid'));

				pjAppController::pjActionConfirmSend($this->option_arr, $booking_arr, PJ_SALT, 'payment', $this->getLocaleId());
				
			} elseif (!$response) {
				$this->log('Authorization failed');
			} else {
				$this->log('Booking not confirmed. ' . $response['response_reason_text']);
			}
			?>
				<script type="text/javascript">window.location.href="<?php echo $this->option_arr['o_thankyou_page']; ?>";</script>
			<?php
			return;
		}
	}
		
	public function pjActionConfirmPaypal()
	{
		if (pjObject::getPlugin('pjPaypal') === NULL)
		{
			$this->log('Paypal plugin not installed');
			pjAppController::jsonResponse(array('status' => 'ERR', 'text' => 'Paypal plugin not installed'));
		}
		
		$input = file_get_contents('php://input');
		$post = json_decode($input, true);
		if ($post) {
		    $_REQUEST = array_merge($_REQUEST, $post);
		}
		
		$pjBookingModel = pjBookingModel::factory();
	
		$booking_arr = $pjBookingModel
			->select("t1.*, t2.content as fleet, t3.content as reason, t4.content as service, t5.fname, t5.lname, t5.email, t5.phone")
			->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.fleet_id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
			->join('pjMultiLang', "t3.model='pjReason' AND t3.foreign_id=t1.reason_id AND t3.field='name' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
			->join('pjMultiLang', "t4.model='pjService' AND t4.foreign_id=t1.service_id AND t4.field='name' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
			->join('pjClient', "t5.id=t1.client_id", 'left outer')
			->find($_REQUEST['custom'])->getData();
		if (count($booking_arr) == 0)
		{
			$this->log('No such booking');
			pjAppController::jsonResponse(array('status' => 'ERR', 'text' => 'No such booking'));
		}
	
		$params = array(
		    'request'		=> $_REQUEST,
		    'cancel_hash'	=> sha1($booking_arr['uuid'].strtotime($booking_arr['created']).PJ_SALT),
		    'txn_id' => @$booking_arr['txn_id'],
		    'paypal_address' => $this->option_arr['o_paypal_address'],
		    'deposit' => @$booking_arr['deposit'],
		    'currency' => $this->option_arr['o_currency'],
		    'key' => md5($this->option_arr['private_key'] . PJ_SALT)
		);
		$response = $this->requestAction(array('controller' => 'pjPaypal', 'action' => 'pjActionConfirm', 'params' => $params), array('return'));	
		if ($response !== FALSE && $response['status'] === 'OK')
		{
			$this->log('Booking confirmed');
			$pjBookingModel->reset()->set('id', $booking_arr['id'])->modify(array(
					'status' => $this->option_arr['o_payment_status'],
					'txn_id' => $response['transaction_id'],
					'processed_on' => ':NOW()'
			));
			pjBookingPaymentModel::factory()->where('booking_id', $booking_arr['id'])->where('payment_type', 'online')->limit(1)->modifyAll(array('status' => 'paid'));

			pjAppController::pjActionConfirmSend($this->option_arr, $booking_arr, PJ_SALT, 'payment', $this->getLocaleId());
			pjAppController::jsonResponse(array('status' => 'OK', 'text' => 'Booking confirmed'));
		} elseif (!$response) {
			$this->log('Authorization failed');
			pjAppController::jsonResponse(array('status' => 'ERR', 'text' => 'Authorization failed'));
		} else {
			$this->log('Booking not confirmed');
			pjAppController::jsonResponse(array('status' => 'ERR', 'text' => 'Booking not confirmed'));
		}
	}
		
	private function stripeLoadBooking($require_stripe = TRUE)
	{
		$id = isset($_GET['booking_id']) ? (int) $_GET['booking_id'] : 0;
		$hash = isset($_GET['hash']) ? (string) $_GET['hash'] : '';
		if ($id <= 0 || $hash == '')
		{
			return FALSE;
		}
		$booking_arr = pjBookingModel::factory()
			->select("t1.*, t2.content as fleet, t3.content as reason, t4.content as service, t5.fname, t5.lname, t5.email, t5.phone")
			->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.fleet_id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
			->join('pjMultiLang', "t3.model='pjReason' AND t3.foreign_id=t1.reason_id AND t3.field='name' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
			->join('pjMultiLang', "t4.model='pjService' AND t4.foreign_id=t1.service_id AND t4.field='name' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
			->join('pjClient', "t5.id=t1.client_id", 'left outer')
			->find($id)->getData();
		if (empty($booking_arr) || ($require_stripe && $booking_arr['payment_method'] != 'stripe') || !hash_equals(pjAppController::stripeHash($booking_arr), $hash))
		{
			return FALSE;
		}
		return $booking_arr;
	}
	
	private function stripeShowStatus($state, $booking_arr = NULL)
	{
		$this->setAjax(false);
		$this->setLayout('pjActionCancel');
		$this->set('stripe_state', $state);
		if ($booking_arr)
		{
			$q = 'booking_id=' . (int) $booking_arr['id'] . '&hash=' . pjAppController::stripeHash($booking_arr) . $this->stripeBackQuery($booking_arr);
			$this->set('retry_url', PJ_INSTALL_URL . 'index.php?controller=pjFrontEnd&action=pjActionStripeRetry&' . $q);
			$this->set('start_url', PJ_INSTALL_URL . 'index.php?controller=pjFrontEnd&action=pjActionStripeStartOver&' . $q);
		}
	}
	
	/**
	 * The address of the page that holds the booking form travels (signed) with the payment pages,
	 * so "Start over" can take the customer back to Step 1 of that very page.
	 */
	private function stripeBackQuery($booking_arr)
	{
		$back = $this->stripeGetBack($booking_arr);
		return $back != '' ? '&back=' . rawurlencode($back) . '&bh=' . pjAppController::stripeBackSig($back, $booking_arr) : '';
	}
	
	private function stripeGetBack($booking_arr)
	{
		$src = $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['back']) ? $_POST : $_GET;
		$back = isset($src['back']) ? pjAppController::stripeBackUrl($src['back']) : '';
		$bh = isset($src['bh']) ? (string) $src['bh'] : '';
		if ($back == '' || $bh == '' || !hash_equals(pjAppController::stripeBackSig($back, $booking_arr), $bh))
		{
			return '';
		}
		return $back;
	}
	
	private function stripeIsPaid($booking_arr)
	{
		$payment_arr = pjBookingPaymentModel::factory()->reset()->where('booking_id', $booking_arr['id'])->where('payment_type', 'online')->limit(1)->findAll()->getData();
		return !empty($payment_arr) && $payment_arr[0]['status'] == 'paid';
	}
	
	public function pjActionStripeReturn()
	{
		$booking_arr = $this->stripeLoadBooking();
		if ($booking_arr === FALSE)
		{
			$this->stripeShowStatus('invalid');
			return;
		}
		
		$payment_arr = pjBookingPaymentModel::factory()->where('booking_id', $booking_arr['id'])->where('payment_type', 'online')->limit(1)->findAll()->getData();
		$already_paid = !empty($payment_arr) && $payment_arr[0]['status'] == 'paid' && (float) $booking_arr['deposit'] > 0;
		
		$session_id = isset($_GET['session_id']) ? (string) $_GET['session_id'] : '';
		if (!$already_paid)
		{
			if (!preg_match('/^cs_[A-Za-z0-9_]+$/', $session_id))
			{
				$this->stripeShowStatus('failed', $booking_arr);
				return;
			}
			// never trust the browser: ask Stripe what happened to this session
			$session = pjAppController::stripeApi(trim($this->option_arr['o_stripe_secret_key']), 'GET', '/v1/checkout/sessions/' . $session_id, array('expand' => array('payment_intent')));
			if (isset($session['error']) || empty($session['id']))
			{
				$this->log('Stripe: session lookup failed');
				$this->stripeShowStatus('failed', $booking_arr);
				return;
			}
			if ((string) @$session['client_reference_id'] !== (string) $booking_arr['id'])
			{
				$this->log('Stripe: session does not belong to booking ' . $booking_arr['id']);
				$this->stripeShowStatus('failed', $booking_arr);
				return;
			}
			$expected = pjAppController::stripeMinorAmount($booking_arr['deposit'], $this->option_arr['o_currency']);
			
			if (@$session['payment_status'] == 'paid')
			{
				if ((int) @$session['amount_total'] !== $expected || strtoupper((string) @$session['currency']) !== strtoupper($this->option_arr['o_currency']))
				{
					$this->log('Stripe: amount/currency mismatch for booking ' . $booking_arr['id']);
					$this->stripeShowStatus('failed', $booking_arr);
					return;
				}
				$pi = isset($session['payment_intent']) && is_array($session['payment_intent']) ? $session['payment_intent'] : array();
				if (!empty($pi) && @$pi['status'] != 'succeeded')
				{
					$this->stripeShowStatus('pending', $booking_arr);
					return;
				}
				$txn_id = !empty($pi['id']) ? $pi['id'] : (is_string(@$session['payment_intent']) ? $session['payment_intent'] : $session['id']);
				
				// duplicate protection: only the request that flips notpaid -> paid may confirm the booking
				$pjBookingPaymentModel = pjBookingPaymentModel::factory();
				$pjBookingPaymentModel->where('booking_id', $booking_arr['id'])->where('payment_type', 'online')->where('status', 'notpaid')->limit(1)->modifyAll(array('status' => 'paid'));
				if ($pjBookingPaymentModel->getAffectedRows() === 1)
				{
					pjBookingModel::factory()->set('id', $booking_arr['id'])->modify(array(
						'status' => $this->option_arr['o_payment_status'],
						'txn_id' => $txn_id,
						'processed_on' => ':NOW()'
					));
					$this->log('Stripe: booking ' . $booking_arr['id'] . ' confirmed');
					pjAppController::pjActionConfirmSend($this->option_arr, $booking_arr, PJ_SALT, 'payment', $this->getLocaleId());
				}
			} elseif (@$session['status'] == 'expired') {
				$this->stripeShowStatus('failed', $booking_arr);
				return;
			} else {
				$this->stripeShowStatus('pending', $booking_arr);
				return;
			}
		}
		header("Location: " . $this->option_arr['o_thankyou_page']);
		exit;
	}
	
	public function pjActionStripeCancel()
	{
		$booking_arr = $this->stripeLoadBooking();
		if ($booking_arr === FALSE)
		{
			$this->stripeShowStatus('invalid');
			return;
		}
		// opening this address again (refresh, Back, Forward) only reports the state: it never changes anything
		if ($this->stripeIsPaid($booking_arr))
		{
			$this->stripeShowStatus('paid', $booking_arr);
		} elseif ($booking_arr['status'] == 'cancelled') {
			$this->stripeShowStatus('invalid');
		} else {
			$this->stripeShowStatus('cancelled', $booking_arr);
		}
	}
	
	/**
	 * Start over: the unpaid booking is closed, nothing of it is left in the session, and the customer lands on Step 1.
	 */
	public function pjActionStripeStartOver()
	{
		$booking_arr = $this->stripeLoadBooking(FALSE);
		if ($booking_arr === FALSE)
		{
			$this->stripeShowStatus('invalid');
			return;
		}
		if ($_SERVER['REQUEST_METHOD'] != 'POST')
		{
			$this->stripeShowStatus($this->stripeIsPaid($booking_arr) ? 'paid' : 'cancelled', $booking_arr);
			return;
		}
		if (!$this->stripeIsPaid($booking_arr))
		{
			if ($booking_arr['status'] == 'pending')
			{
				pjBookingModel::factory()->reset()->where('id', $booking_arr['id'])->where('status', 'pending')->limit(1)->modifyAll(array('status' => 'cancelled'));
				$this->log('Stripe: unpaid booking ' . $booking_arr['id'] . ' closed by the customer (start over)');
				// the payment page that is still open must not be payable for a closed booking
				$old = (string) $booking_arr['txn_id'];
				if (preg_match('/^cs_[A-Za-z0-9_]+$/', $old) && $booking_arr['payment_method'] == 'stripe')
				{
					pjAppController::stripeApi(trim($this->option_arr['o_stripe_secret_key']), 'POST', '/v1/checkout/sessions/' . $old . '/expire');
				}
			}
		}
		unset($_SESSION[$this->defaultStore], $_SESSION[$this->defaultForm]);
		$back = $this->stripeGetBack($booking_arr);
		if ($back == '')
		{
			$back = PJ_INSTALL_URL . 'preview.php?theme=' . (isset($this->option_arr['o_theme']) ? $this->option_arr['o_theme'] : 'theme11');
		}
		header("Cache-Control: no-store");
		header("Location: " . $back . '#!/loadFleets');
		exit;
	}
	
	public function pjActionStripeRetry()
	{
		$booking_arr = $this->stripeLoadBooking();
		if ($booking_arr === FALSE || $booking_arr['status'] == 'cancelled')
		{
			$this->stripeShowStatus('invalid');
			return;
		}
		if ($this->stripeIsPaid($booking_arr))
		{
			$this->stripeShowStatus('paid', $booking_arr);
			return;
		}
		$secret = trim($this->option_arr['o_stripe_secret_key']);
		$old = (string) $booking_arr['txn_id'];
		if (preg_match('/^cs_[A-Za-z0-9_]+$/', $old))
		{
			// look at the session opened before: never open a second one next to a paid or still open one
			$session = pjAppController::stripeApi($secret, 'GET', '/v1/checkout/sessions/' . $old);
			if (!isset($session['error']) && !empty($session['id']) && (string) @$session['client_reference_id'] === (string) $booking_arr['id'])
			{
				if (@$session['payment_status'] == 'paid')
				{
					header("Location: " . PJ_INSTALL_URL . 'index.php?controller=pjFrontEnd&action=pjActionStripeReturn&booking_id=' . (int) $booking_arr['id'] . '&hash=' . pjAppController::stripeHash($booking_arr) . '&session_id=' . $old);
					exit;
				}
				if (@$session['status'] == 'open' && !empty($session['url']))
				{
					header("Location: " . $session['url']);
					exit;
				}
			}
		}
		$back = $this->stripeGetBack($booking_arr);
		$res = $this->stripeCreateSession($booking_arr, $back);
		if (!empty($res['url']))
		{
			header("Location: " . $res['url']);
			exit;
		}
		$this->stripeShowStatus('failed', $booking_arr);
	}
	
	public function pjActionCancel()
	{
		$this->setAjax(false);
		$this->setLayout('pjActionCancel');
	
		$pjBookingModel = pjBookingModel::factory();
	
		if (isset($_POST['booking_cancel']))
		{
			$booking_arr = $pjBookingModel
			->select("t1.*, t2.content as fleet, t3.content as reason, t4.content as service, t5.fname, t5.lname, t5.email, t5.phone")
			->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.fleet_id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
			->join('pjMultiLang', "t3.model='pjReason' AND t3.foreign_id=t1.reason_id AND t3.field='name' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
			->join('pjMultiLang', "t4.model='pjService' AND t4.foreign_id=t1.service_id AND t4.field='name' AND t4.locale='".$this->getLocaleId()."'", 'left outer')
			->join('pjClient', "t5.id=t1.client_id", 'left outer')
			->find($_POST['id'])->getData();
			if (count($booking_arr) > 0)
			{
				$sql = "UPDATE `".$pjBookingModel->getTable()."` SET status = 'cancelled' WHERE SHA1(CONCAT(`id`, `created`, '".PJ_SALT."')) = '" . $_POST['hash'] . "'";
	
				$pjBookingModel->reset()->execute($sql);
	
				$arr = $pjBookingModel->reset()->find($_POST['id'])->getData();
				pjAppController::pjActionConfirmSend($this->option_arr, $booking_arr, PJ_SALT, 'cancel', $this->getLocaleId());
				
				pjUtil::redirect($_SERVER['PHP_SELF'] . '?controller=pjFrontEnd&action=pjActionCancel&err=200');
			}
		}else{
			if (isset($_GET['hash']) && isset($_GET['id']))
			{
				$arr = $pjBookingModel
					->reset()
					->select("t1.*, t2.content as fleet, t3.content as reason, t4.content as service, t5.fname, t5.lname, t5.email, t5.phone, AES_DECRYPT(t1.cc_type, '".PJ_SALT."') AS `cc_type`,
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
				if (count($arr) == 0)
				{
					$this->set('status', 2);
				}else{
					if ($arr['status'] == 'cancelled')
					{
						$this->set('status', 4);
					}else{
						$hash = sha1($arr['id'] . $arr['created'] . PJ_SALT);
						if ($_GET['hash'] != $hash)
						{
							$this->set('status', 3);
						}else{
							$client = pjClientModel::factory()
								->select("t1.*, t2.content as country_title")
								->join('pjMultiLang', "t2.model='pjCountry' AND t2.foreign_id=t1.country_id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
								->find($arr['client_id'])->getData();
							
							$this->set('arr', $arr);
							$this->set('client', $client);
						}
					}
				}
			}else if (!isset($_GET['err'])) {
				$this->set('status', 1);
			}
		}
	}

}
?>