<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjAdminOptions extends pjAdmin
{
	public function pjActionIndex()
	{
		$this->checkLogin();

		if ($this->isAdmin())
		{
			$arr = pjOptionModel::factory()
				->where('t1.foreign_id', $this->getForeignId())
				->orderBy('t1.order ASC')
				->findAll()
				->getData();
			
			$this->set('arr', $arr);
			
			$this->appendJs('pjAdminOptions.js');
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionBooking()
	{
		$this->checkLogin();

		if ($this->isAdmin())
		{
			$arr = pjOptionModel::factory()
				->where('t1.foreign_id', $this->getForeignId())
				->orderBy('t1.order ASC')
				->findAll()
				->getData();
			
			$this->set('arr', $arr);
			
			$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
			$this->appendJs('additional-methods.js', PJ_THIRD_PARTY_PATH . 'validate/');
			$this->appendJs('pjAdminOptions.js');
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionBookingForm()
	{
		$this->checkLogin();

		if ($this->isAdmin())
		{
			$arr = pjOptionModel::factory()
				->where('t1.foreign_id', $this->getForeignId())
				->orderBy('t1.order ASC')
				->findAll()
				->getData();
			
			$this->set('arr', $arr);
			$this->appendJs('pjAdminOptions.js');
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionConfirmation()
	{
		$this->checkLogin();
		
		if ($this->isAdmin())
		{
			
			$arr = pjOptionModel::factory()
				->where('t1.foreign_id', $this->getForeignId())
				->orderBy('t1.order ASC')
				->findAll()
				->getData();
			
			$arr['i18n'] = pjMultiLangModel::factory()->getMultiLang(1, 'pjOption');
				
			$this->set('arr', $arr);
			
			$locale_arr = pjLocaleModel::factory()->select('t1.*, t2.file')
				->join('pjLocaleLanguage', 't2.iso=t1.language_iso', 'left')
				->where('t2.file IS NOT NULL')
				->orderBy('t1.sort ASC')->findAll()->getData();
			
			$lp_arr = array();
			foreach ($locale_arr as $item)
			{
				$lp_arr[$item['id']."_"] = $item['file'];
			}
			$this->set('lp_arr', $locale_arr);
			$this->set('locale_str', pjAppController::jsonEncode($lp_arr));
			
			$this->appendJs('jquery.multilang.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
			$this->appendJs('jquery.tipsy.js', PJ_THIRD_PARTY_PATH . 'tipsy/');
			$this->appendCss('jquery.tipsy.css', PJ_THIRD_PARTY_PATH . 'tipsy/');
			$this->appendJs('tinymce.min.js', PJ_THIRD_PARTY_PATH . 'tinymce/');
			$this->appendJs('pjAdminOptions.js');
			
		}
	}
	
	public function pjActionTerm()
	{
		$this->checkLogin();
		
		if ($this->isAdmin())
		{
			
			$arr = pjOptionModel::factory()
				->where('t1.foreign_id', $this->getForeignId())
				->orderBy('t1.order ASC')
				->findAll()
				->getData();
			
			$arr['i18n'] = pjMultiLangModel::factory()->getMultiLang(1, 'pjOption');
				
			$this->set('arr', $arr);
			
			$locale_arr = pjLocaleModel::factory()->select('t1.*, t2.file')
				->join('pjLocaleLanguage', 't2.iso=t1.language_iso', 'left')
				->where('t2.file IS NOT NULL')
				->orderBy('t1.sort ASC')->findAll()->getData();
			
			$lp_arr = array();
			foreach ($locale_arr as $item)
			{
				$lp_arr[$item['id']."_"] = $item['file'];
			}
			$this->set('lp_arr', $locale_arr);
			$this->set('locale_str', pjAppController::jsonEncode($lp_arr));
			
			$this->appendJs('jquery.multilang.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
			$this->appendJs('jquery.tipsy.js', PJ_THIRD_PARTY_PATH . 'tipsy/');
			$this->appendCss('jquery.tipsy.css', PJ_THIRD_PARTY_PATH . 'tipsy/');
			$this->appendJs('pjAdminOptions.js');
			
		}
	}
	
	public function pjActionUpdate()
	{
		$this->checkLogin();

		if ($this->isAdmin())
		{
			if (isset($_POST['options_update']))
			{
				$OptionModel = new pjOptionModel();
			
				foreach ($_POST as $key => $value)
				{
					if (preg_match('/value-(string|text|int|float|enum|bool|color)-(.*)/', $key) === 1)
					{
						list(, $type, $k) = explode("-", $key);
						if ($k == 'o_stripe_secret_key')
						{
							// blank = keep the stored key; a key that is not a Stripe secret key is ignored
							$value = trim($value);
							if ($value == '' || strpos($value, 'sk_') !== 0)
							{
								continue;
							}
						}
						if ($k == 'o_stripe_public_key')
						{
							$value = trim($value);
							if ($value != '' && strpos($value, 'pk_') !== 0)
							{
								continue;
							}
						}
						if (!empty($k))
						{
							$OptionModel
								->reset()
								->where('foreign_id', $this->getForeignId())
								->where('`key`', $k)
								->limit(1)
								->modifyAll(array('value' => $value));
						}
					}
				}
				if (isset($_POST['i18n']))
				{
					pjMultiLangModel::factory()->updateMultiLang($_POST['i18n'], 1, 'pjOption', 'data');
				}
				
				if (isset($_POST['next_action']))
				{
					switch ($_POST['next_action'])
					{
						case 'pjActionIndex':
							$err = 'AO01';
							break;
						case 'pjActionBooking':
							$err = 'AO02';
							break;
						case 'pjActionBookingForm':
							$err = 'AO03';
							break;
						case 'pjActionConfirmation':
							$err = 'AO04&tab_id=' . $_POST['tab_id'];
							break;
						case 'pjActionTerm':
							$err = 'AO05';
							break;
					}
				}
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminOptions&action=" . @$_POST['next_action'] . "&err=$err");
			}
		} else {
			$this->set('status', 2);
		}
	}
	
	/**
	 * Email Settings tab (SMTP configuration, test connection, test email)
	 */
	public function pjActionEmailSettings()
	{
		$this->checkLogin();

		if ($this->isAdmin())
		{
			$arr = pjOptionModel::factory()
				->where('t1.foreign_id', $this->getForeignId())
				->findAll()
				->getData();
			$opts = array();
			foreach ($arr as $row)
			{
				$opts[$row['key']] = $row['value'];
			}
			$this->set('opts', $opts);
			
			$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
			$this->appendJs('additional-methods.js', PJ_THIRD_PARTY_PATH . 'validate/');
			$this->appendJs('pjAdminEmailSettings.js');
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionEmailSettingsUpdate()
	{
		$this->checkLogin();

		if ($this->isAdmin() && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email_settings_update']))
		{
			$cfg = $this->getEmailSettingsFromPost();
			$errors = array();
			if ($cfg['method'] === 'smtp')
			{
				if ($cfg['host'] === '' || !preg_match('/^[A-Za-z0-9\.\-_:\[\]]+$/', $cfg['host'])) { $errors[] = 'host'; }
				if ($cfg['port'] < 1 || $cfg['port'] > 65535) { $errors[] = 'port'; }
				if ($cfg['user'] === '') { $errors[] = 'user'; }
			}
			if ($cfg['sender_email'] !== '' && !pjValidation::pjActionEmail($cfg['sender_email']))
			{
				$errors[] = 'sender';
			}
			if (!empty($errors))
			{
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminOptions&action=pjActionEmailSettings&es_err=" . join(',', $errors));
			}
			
			$pass = $cfg['pass'] !== '' ? $cfg['pass'] : (string) @$this->option_arr['o_smtp_pass'];
			$data = array(
				'o_send_email' => 'mail|smtp::' . $cfg['method'],
				'o_smtp_host' => $cfg['host'],
				'o_smtp_port' => $cfg['port'] > 0 ? (string) $cfg['port'] : '25',
				'o_smtp_user' => $cfg['user'],
				'o_smtp_pass' => $pass,
				'o_smtp_secure' => 'none|ssl|tls::' . $cfg['secure'],
				'o_sender_email' => $cfg['sender_email'],
				'o_sender_name' => $cfg['sender_name']
			);
			$OptionModel = pjOptionModel::factory();
			foreach ($data as $key => $value)
			{
				$OptionModel
					->reset()
					->where('foreign_id', $this->getForeignId())
					->where('`key`', $key)
					->limit(1)
					->modifyAll(array('value' => $value));
			}
			pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminOptions&action=pjActionEmailSettings&es_ok=1");
		}
		pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminOptions&action=pjActionEmailSettings");
	}
	
	public function pjActionAjaxSmtp()
	{
		$this->setAjax(true);
		
		if (!$this->isXHR() || !$this->isAdmin() || $_SERVER['REQUEST_METHOD'] !== 'POST')
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => __('lblEsErrRequest', true)));
		}
		
		$cfg = $this->getEmailSettingsFromPost();
		if ($cfg['pass'] === '')
		{
			$cfg['pass'] = (string) @$this->option_arr['o_smtp_pass'];
		}
		if ($cfg['host'] === '' || $cfg['port'] < 1 || $cfg['port'] > 65535 || $cfg['user'] === '')
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => __('lblEsErrMissing', true)));
		}
		
		$message = NULL;
		$result = false;
		try {
			$mail = $this->getEmailSettingsMailer($cfg);
			$result = $mail->smtpConnect();
			$mail->smtpClose();
		} catch (Exception $e) {
			$message = $e->getMessage();
		}
		
		if ($result)
		{
			pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => __('lblEsConnOk', true)));
		}
		pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => __('lblEsConnFail', true), 'message' => $this->cleanEmailError($message, $cfg)));
	}
	
	public function pjActionAjaxSend()
	{
		$this->setAjax(true);
		
		if (!$this->isXHR() || !$this->isAdmin() || $_SERVER['REQUEST_METHOD'] !== 'POST')
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 100, 'text' => __('lblEsErrRequest', true)));
		}
		
		$to = isset($_POST['test_email']) && is_string($_POST['test_email']) ? trim($_POST['test_email']) : '';
		if ($to === '')
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 102, 'text' => __('lblEsErrRecipientEmpty', true)));
		}
		if (!pjValidation::pjActionEmail($to))
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 103, 'text' => __('lblEsErrRecipientInvalid', true)));
		}
		
		$cfg = $this->getEmailSettingsFromPost();
		if ($cfg['pass'] === '')
		{
			$cfg['pass'] = (string) @$this->option_arr['o_smtp_pass'];
		}
		if ($cfg['method'] === 'smtp' && ($cfg['host'] === '' || $cfg['port'] < 1 || $cfg['port'] > 65535 || $cfg['user'] === ''))
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 101, 'text' => __('lblEsErrMissing', true)));
		}
		if ($cfg['sender_email'] !== '' && !pjValidation::pjActionEmail($cfg['sender_email']))
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => __('lblEsErrSender', true)));
		}
		
		$from = $cfg['sender_email'];
		if ($from === '' && $cfg['method'] === 'smtp' && pjValidation::pjActionEmail($cfg['user']))
		{
			$from = $cfg['user'];
		}
		if ($from === '')
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 106, 'text' => __('lblEsErrSenderRequired', true)));
		}
		if (!pjValidation::pjActionEmail($from))
		{
			pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 104, 'text' => __('lblEsErrSender', true)));
		}
		
		$message = NULL;
		$sent = false;
		try {
			$mail = $this->getEmailSettingsMailer($cfg);
			if ($cfg['method'] !== 'smtp')
			{
				$mail->isMail();
			}
			$mail->set('CharSet', 'utf-8');
			$mail->setFrom($from, $cfg['sender_name'], false);
			$mail->Sender = $from;
			$mail->addAddress($to);
			$mail->Subject = __('lblEsTestSubject', true);
			$mail->Body = __('lblEsTestBody', true);
			$mail->isHTML(true);
			$sent = $mail->send();
		} catch (Exception $e) {
			$message = $e->getMessage();
		}
		
		if ($sent)
		{
			pjAppController::jsonResponse(array('status' => 'OK', 'code' => 200, 'text' => __($cfg['method'] === 'smtp' ? 'lblEsSendOk' : 'lblEsSendOkMail', true) . ' ' . $to));
		}
		if (empty($message) && isset($mail) && !empty($mail->ErrorInfo))
		{
			$message = $mail->ErrorInfo;
		}
		pjAppController::jsonResponse(array('status' => 'ERR', 'code' => 105, 'text' => __('lblEsSendFail', true), 'message' => $this->cleanEmailError($message, $cfg)));
	}
	
	private function getEmailSettingsFromPost()
	{
		$str = function ($key, $max) {
			$v = isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
			$v = trim(preg_replace('/[\x00-\x1F\x7F]+/', '', $v));
			return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
		};
		$method = isset($_POST['o_send_email']) && $_POST['o_send_email'] === 'smtp' ? 'smtp' : 'mail';
		$secure = isset($_POST['o_smtp_secure']) && in_array($_POST['o_smtp_secure'], array('ssl', 'tls'), true) ? $_POST['o_smtp_secure'] : 'none';
		$host = preg_replace('#^(ssl|tls)://#i', '', $str('o_smtp_host', 255));
		$pass = isset($_POST['o_smtp_pass']) && is_string($_POST['o_smtp_pass']) ? substr($_POST['o_smtp_pass'], 0, 255) : '';
		return array(
			'method' => $method,
			'host' => $host,
			'port' => (int) $str('o_smtp_port', 5),
			'user' => $str('o_smtp_user', 255),
			'pass' => $pass,
			'secure' => $secure,
			'sender_email' => $str('o_sender_email', 255),
			'sender_name' => $str('o_sender_name', 100)
		);
	}
	
	private function getEmailSettingsMailer($cfg)
	{
		$mail = new pjPHPMailer(true);
		$mail->Timeout = 15;
		if ($cfg['method'] === 'smtp')
		{
			$mail->isSMTP();
			$mail->Host = $cfg['host'];
			$mail->Port = $cfg['port'];
			if (in_array($cfg['secure'], array('ssl', 'tls'), true))
			{
				$mail->SMTPSecure = $cfg['secure'];
			}
			if ($cfg['user'] !== '')
			{
				$mail->SMTPAuth = true;
				$mail->Username = $cfg['user'];
				$mail->Password = $cfg['pass'];
			}
		}
		return $mail;
	}
	
	private function cleanEmailError($message, $cfg)
	{
		$message = trim(strip_tags((string) $message));
		if ($message === '')
		{
			return '';
		}
		if (!empty($cfg['pass']))
		{
			$message = str_replace($cfg['pass'], '********', $message);
		}
		return function_exists('mb_substr') ? mb_substr($message, 0, 300, 'UTF-8') : substr($message, 0, 300);
	}
	
	public function pjActionInstall()
	{
		$this->checkLogin();
		
		if ($this->isAdmin())
		{
			$locale_arr = pjLocaleModel::factory()->select('t1.*, t2.title')
				->join('pjLocaleLanguage', 't2.iso=t1.language_iso', 'left outer')
				->orderBy('t1.sort ASC')->findAll()->getData();
			$this->set('locale_arr', $locale_arr);

			$this->appendJs('pjAdminOptions.js');
		} else {
			$this->set('status', 2);
		}
	}
		
	public function pjActionPreview()
	{
		$this->checkLogin();
	
		if ($this->isAdmin())
		{
			$this->appendJs('pjAdminOptions.js');
		} else {
			$this->set('status', 2);
		}
	}

	public function pjActionUpdateTheme()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			pjOptionModel::factory()
				->where('foreign_id', $this->getForeignId())
				->where('`key`', 'o_theme')
				->limit(1)
				->modifyAll(array('value' => 'theme1|theme2|theme3|theme4|theme5|theme6|theme7|theme8|theme9|theme10|theme11::theme' . (int) $_GET['theme']));
			
		}
	}
	
	public function pjActionSaveDesign()
	{
		$this->setAjax(true);
		$this->checkLogin();
		
		header("Content-Type: application/json; charset=utf-8");
		if ($this->isXHR() && $this->isAdmin() && isset($_POST['design']) && is_array($_POST['design']))
		{
			$design = pjTheme11::normalize($_POST['design']);
			$OptionModel = pjOptionModel::factory();
			$where = array('foreign_id' => $this->getForeignId(), 'key' => 'o_theme11_design');
			$exists = $OptionModel->reset()->where('foreign_id', $this->getForeignId())->where('`key`', 'o_theme11_design')->findCount()->getData();
			if ($exists)
			{
				$OptionModel->reset()->where('foreign_id', $this->getForeignId())->where('`key`', 'o_theme11_design')->limit(1)->modifyAll(array('value' => json_encode($design)));
			} else {
				$OptionModel->reset()->setAttributes(array('foreign_id' => $this->getForeignId(), 'key' => 'o_theme11_design', 'tab_id' => 99, 'value' => json_encode($design), 'type' => 'string', 'is_visible' => 0))->insert();
			}
			echo json_encode(array('status' => 'OK'));
		} else {
			echo json_encode(array('status' => 'ERR'));
		}
		exit;
	}
}
?>
