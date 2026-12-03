<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjAdminVouchers extends pjAdmin
{
	/**
	 * Remote validation: is this code free? (GET code, id)
	 */
	public function pjActionCheckCode()
	{
		$this->setAjax(true);
		
		if ($this->isXHR() && $this->isAdmin())
		{
			$code = isset($_GET['code']) ? pjVoucherModel::normalize($_GET['code']) : '';
			if ($code === '' || !pjVoucherModel::isValidFormat($code))
			{
				echo 'false';
				exit;
			}
			$pjVoucherModel = pjVoucherModel::factory()->where('t1.code', $code);
			if (isset($_GET['id']) && (int) $_GET['id'] > 0)
			{
				$pjVoucherModel->where('t1.id !=', (int) $_GET['id']);
			}
			echo $pjVoucherModel->findCount()->getData() == 0 ? 'true' : 'false';
		}
		exit;
	}
	
	/**
	 * Build and validate the row from the posted form. Returns array(data, ok).
	 */
	private function buildData($id = 0)
	{
		$data = array();
		$ok = true;
		
		$data['code'] = isset($_POST['code']) ? pjVoucherModel::normalize($_POST['code']) : '';
		if (!pjVoucherModel::isValidFormat($data['code']))
		{
			$ok = false;
		} else {
			$pjVoucherModel = pjVoucherModel::factory()->where('t1.code', $data['code']);
			if ($id > 0)
			{
				$pjVoucherModel->where('t1.id !=', $id);
			}
			if ($pjVoucherModel->findCount()->getData() > 0)
			{
				$ok = false;
			}
		}
		$data['type'] = isset($_POST['type']) && $_POST['type'] == 'amount' ? 'amount' : 'percent';
		$discount = isset($_POST['discount']) ? (float) str_replace(',', '.', $_POST['discount']) : 0;
		$discount = round($discount, 2);
		// after rounding: 0.004 would be saved as 0.00; the column holds at most 9999999.99
		if ($discount <= 0 || $discount > 9999999.99 || ($data['type'] == 'percent' && $discount > 100))
		{
			$ok = false;
			$discount = max(0, min($discount, 9999999.99));
		}
		$data['discount'] = $discount;
		$data['status'] = isset($_POST['status']) && $_POST['status'] == 'F' ? 'F' : 'T';
		
		$valid = isset($_POST['valid']) && in_array($_POST['valid'], array('fixed', 'period', 'recurring')) ? $_POST['valid'] : 'period';
		$data['valid'] = $valid;
		$re_date = '/^\d{4}-\d{2}-\d{2}$/';
		// real calendar dates only (2026-02-31 is not a date)
		$is_date = function ($d) use ($re_date) { return preg_match($re_date, $d) && checkdate((int) substr($d, 5, 2), (int) substr($d, 8, 2), (int) substr($d, 0, 4)); };
		$re_time = '/^\d{2}:\d{2}(:\d{2})?$/';
		$date_from = isset($_POST['date_from']) ? $_POST['date_from'] : '';
		$date_to = isset($_POST['date_to']) ? $_POST['date_to'] : '';
		$time_from = isset($_POST['time_from']) ? $_POST['time_from'] : '';
		$time_to = isset($_POST['time_to']) ? $_POST['time_to'] : '';
		if (!preg_match($re_time, $time_from) || !preg_match($re_time, $time_to))
		{
			$ok = false;
			$time_from = '00:00';
			$time_to = '23:59';
		}
		$time_from = substr($time_from, 0, 5) . ':00';
		$time_to = substr($time_to, 0, 5) . ':59';
		switch ($valid)
		{
			case 'fixed':
				if (!$is_date($date_from) || $time_to < $time_from)
				{
					$ok = false;
				}
				$data['date_from'] = $is_date($date_from) ? $date_from : ':NULL';
				$data['date_to'] = $data['date_from'];
				$data['every'] = ':NULL';
				break;
			case 'period':
				if (!$is_date($date_from) || !$is_date($date_to) || strtotime($date_from . ' ' . $time_from) >= strtotime($date_to . ' ' . $time_to))
				{
					$ok = false;
				}
				$data['date_from'] = $is_date($date_from) ? $date_from : ':NULL';
				$data['date_to'] = $is_date($date_to) ? $date_to : ':NULL';
				$data['every'] = ':NULL';
				break;
			case 'recurring':
				$every = isset($_POST['every']) ? $_POST['every'] : '';
				if (!in_array($every, pjVoucherModel::$weekdays) || $time_to < $time_from)
				{
					$ok = false;
				}
				$data['date_from'] = ':NULL';
				$data['date_to'] = ':NULL';
				$data['every'] = in_array($every, pjVoucherModel::$weekdays) ? $every : ':NULL';
				break;
		}
		$data['time_from'] = $time_from;
		$data['time_to'] = $time_to;
		return array($data, $ok);
	}
	
	private function saveFleets($voucher_id)
	{
		$pjVoucherFleetModel = pjVoucherFleetModel::factory();
		$pjVoucherFleetModel->where('voucher_id', $voucher_id)->eraseAll();
		if (isset($_POST['fleet_id']) && is_array($_POST['fleet_id']) && count($_POST['fleet_id']) > 0)
		{
			$pjVoucherFleetModel->begin();
			foreach (array_unique($_POST['fleet_id']) as $fleet_id)
			{
				if ((int) $fleet_id > 0)
				{
					$pjVoucherFleetModel->reset()->setAttributes(array('voucher_id' => $voucher_id, 'fleet_id' => (int) $fleet_id))->insert();
				}
			}
			$pjVoucherFleetModel->commit();
		}
	}
	
	private function formAssets()
	{
		$fleet_arr = pjFleetModel::factory()
			->select('t1.id, t2.content AS name')
			->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
			->orderBy('`name` ASC')->findAll()->getData();
		$this->set('fleet_arr', $fleet_arr);
		
		$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
		$this->appendJs('pjAdminVouchers.js');
	}
	
	public function pjActionCreate()
	{
		$this->checkLogin();
		
		if ($this->isAdmin())
		{
			if (isset($_POST['voucher_create']))
			{
				list($data, $ok) = $this->buildData(0);
				$err = 'AV02';
				if ($ok)
				{
					$data['created'] = date('Y-m-d H:i:s');
					$id = pjVoucherModel::factory()->setAttributes($data)->insert()->getInsertId();
					if ($id !== false && (int) $id > 0)
					{
						$this->saveFleets($id);
						$err = 'AV01';
					}
				}
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminVouchers&action=pjActionIndex&err=$err");
			} else {
				$this->formAssets();
			}
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionUpdate()
	{
		$this->checkLogin();
		
		if ($this->isAdmin())
		{
			if (isset($_POST['voucher_update']))
			{
				$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
				$arr = pjVoucherModel::factory()->find($id)->getData();
				if (empty($arr))
				{
					pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminVouchers&action=pjActionIndex&err=AV08");
				}
				list($data, $ok) = $this->buildData($id);
				$err = 'AV06';
				if ($ok)
				{
					pjVoucherModel::factory()->where('id', $id)->limit(1)->modifyAll($data);
					$this->saveFleets($id);
					$err = 'AV05';
				}
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminVouchers&action=pjActionIndex&err=$err");
			} else {
				$arr = pjVoucherModel::factory()->find(isset($_GET['id']) ? (int) $_GET['id'] : 0)->getData();
				if (empty($arr))
				{
					pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminVouchers&action=pjActionIndex&err=AV08");
				}
				$this->set('arr', $arr);
				$this->set('vf_arr', pjVoucherFleetModel::factory()->where('t1.voucher_id', $arr['id'])->findAll()->getDataPair('fleet_id', 'fleet_id'));
				$this->formAssets();
			}
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionDeleteVoucher()
	{
		$this->setAjax(true);
		
		if ($this->isXHR() && $this->isAdmin())
		{
			$response = array();
			$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
			if ($id > 0 && pjVoucherModel::factory()->setAttributes(array('id' => $id))->erase()->getAffectedRows() == 1)
			{
				pjVoucherFleetModel::factory()->where('voucher_id', $id)->eraseAll();
				$response['code'] = 200;
			} else {
				$response['code'] = 100;
			}
			pjAppController::jsonResponse($response);
		}
		exit;
	}
	
	public function pjActionDeleteVoucherBulk()
	{
		$this->setAjax(true);
		
		if ($this->isXHR() && $this->isAdmin())
		{
			if (isset($_POST['record']) && is_array($_POST['record']) && count($_POST['record']) > 0)
			{
				$record = array_map('intval', $_POST['record']);
				pjVoucherModel::factory()->whereIn('id', $record)->eraseAll();
				pjVoucherFleetModel::factory()->whereIn('voucher_id', $record)->eraseAll();
			}
		}
		exit;
	}
	
	public function pjActionStatusVoucher()
	{
		$this->setAjax(true);
		
		if ($this->isXHR() && $this->isAdmin())
		{
			if (isset($_POST['record']) && is_array($_POST['record']) && count($_POST['record']) > 0)
			{
				pjVoucherModel::factory()->whereIn('id', array_map('intval', $_POST['record']))->modifyAll(array(
					'status' => ":IF(`status`='F','T','F')"
				));
			}
		}
		exit;
	}
	
	public function pjActionSaveVoucher()
	{
		$this->setAjax(true);
		
		if ($this->isXHR() && $this->isAdmin())
		{
			// the grid edits only the status inline
			if (isset($_POST['column']) && $_POST['column'] == 'status' && isset($_POST['value']) && in_array($_POST['value'], array('T', 'F')))
			{
				pjVoucherModel::factory()->where('id', (int) $_GET['id'])->limit(1)->modifyAll(array('status' => $_POST['value']));
			}
		}
		exit;
	}
	
	public function pjActionGetVoucher()
	{
		$this->setAjax(true);
		
		if ($this->isXHR() && $this->isAdmin())
		{
			$pjVoucherModel = pjVoucherModel::factory();
			
			if (isset($_GET['q']) && !empty($_GET['q']))
			{
				$q = pjObject::escapeString($_GET['q']);
				$pjVoucherModel->where('t1.code LIKE', "%$q%");
			}
			if (isset($_GET['status']) && in_array($_GET['status'], array('T', 'F')))
			{
				$pjVoucherModel->where('t1.status', $_GET['status']);
			}
			
			$column = 'code';
			$direction = 'ASC';
			$allowed_columns = array('code', 'discount', 'valid', 'used', 'status');
			if (isset($_GET['direction']) && isset($_GET['column']) && in_array($_GET['column'], $allowed_columns) && in_array(strtoupper($_GET['direction']), array('ASC', 'DESC')))
			{
				$column = $_GET['column'];
				$direction = strtoupper($_GET['direction']);
			}
			
			$total = $pjVoucherModel->findCount()->getData();
			$rowCount = isset($_GET['rowCount']) && (int) $_GET['rowCount'] > 0 ? (int) $_GET['rowCount'] : 20;
			$pages = ceil($total / $rowCount);
			$page = isset($_GET['page']) && (int) $_GET['page'] > 0 ? intval($_GET['page']) : 1;
			$offset = ((int) $page - 1) * $rowCount;
			if ($page > $pages)
			{
				$page = $pages;
			}
			
			$data = $pjVoucherModel
				->select(sprintf("t1.*,
					(SELECT COUNT(*) FROM `%1\$s` AS TU WHERE TU.voucher_id = t1.id) AS `used`,
					(SELECT GROUP_CONCAT(TL.content SEPARATOR ', ')
						FROM `%2\$s` AS TVF
						INNER JOIN `%3\$s` AS TL ON TL.model='pjFleet' AND TL.foreign_id=TVF.fleet_id AND TL.field='fleet' AND TL.locale='%4\$d'
						WHERE TVF.voucher_id = t1.id) AS `fleets`",
					pjVoucherUsageModel::factory()->getTable(), pjVoucherFleetModel::factory()->getTable(), pjMultiLangModel::factory()->getTable(), (int) $this->getLocaleId()))
				->orderBy("$column $direction")
				->limit($rowCount, $offset)
				->findAll()
				->getData();
			
			$days = __('days', true);
			foreach ($data as $k => $v)
			{
				$df = $this->option_arr['o_date_format'];
				$data[$k]['discount'] = $v['type'] == 'amount' ? pjUtil::formatCurrencySign(number_format($v['discount'], 2), $this->option_arr['o_currency']) : (float) $v['discount'] . '%';
				$data[$k]['fleets'] = !empty($v['fleets']) ? pjSanitize::html($v['fleets']) : __('lblVoucherAllFleets', true);
				$t1 = substr($v['time_from'], 0, 5);
				$t2 = substr($v['time_to'], 0, 5);
				switch ($v['valid'])
				{
					case 'fixed':
						$data[$k]['valid'] = sprintf('%s, %s - %s', date($df, strtotime($v['date_from'])), $t1, $t2);
						break;
					case 'period':
						$data[$k]['valid'] = sprintf('%s %s - %s %s', date($df, strtotime($v['date_from'])), $t1, date($df, strtotime($v['date_to'])), $t2);
						break;
					case 'recurring':
						$idx = array_search($v['every'], pjVoucherModel::$weekdays);
						$data[$k]['valid'] = sprintf('%s, %s - %s', $idx !== false && isset($days[$idx]) ? $days[$idx] : $v['every'], $t1, $t2);
						break;
				}
			}
			
			pjAppController::jsonResponse(compact('data', 'total', 'pages', 'page', 'rowCount', 'column', 'direction'));
		}
		exit;
	}
	
	public function pjActionIndex()
	{
		$this->checkLogin();
		
		if ($this->isAdmin())
		{
			$this->appendJs('jquery.datagrid.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
			$this->appendJs('pjAdminVouchers.js');
		} else {
			$this->set('status', 2);
		}
	}
}
?>
