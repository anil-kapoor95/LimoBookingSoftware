<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjAdminFleets extends pjAdmin
{
	public function pjActionCreate()
	{
		$this->checkLogin();
		
		if ($this->isAdmin())
		{
			$post_max_size = pjUtil::getPostMaxSize();
			if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SERVER['CONTENT_LENGTH']) && (int) $_SERVER['CONTENT_LENGTH'] > $post_max_size)
			{
				pjUtil::redirect(PJ_INSTALL_URL . "index.php?controller=pjAdminFleets&action=pjActionIndex&err=AF05");
			}
			if (isset($_POST['fleet_create']))
			{
				$data = array();
				
				$pjFleetModel = pjFleetModel::factory();
				$_POST['passengers'] = empty($_POST['passengers']) ? 0 : $_POST['passengers'];
				$_POST['luggage'] = empty($_POST['luggage']) ? 0 : $_POST['luggage'];
				$id = $pjFleetModel->setAttributes(array_merge($_POST, $data))->insert()->getInsertId();
				if ($id !== false && (int) $id > 0)
				{
					$pjFleetExtraModel = pjFleetExtraModel::factory();
					if (isset($_POST['extra_id']) && is_array($_POST['extra_id']) && count($_POST['extra_id']) > 0)
					{
						$pjFleetExtraModel->begin();
						foreach ($_POST['extra_id'] as $extra_id)
						{
							$pjFleetExtraModel
							->reset()
							->set('fleet_id', $id)
							->set('extra_id', $extra_id)
							->insert();
						}
						$pjFleetExtraModel->commit();
					}
					
					$pjMultiLangModel = pjMultiLangModel::factory();
					$pjServiceExtraModel = pjServiceExtraModel::factory();
					
					if(isset($_POST['index_arr']) && $_POST['index_arr'] != '')
					{
						$index_arr = explode("|", $_POST['index_arr']);
					
						$pjServiceModel = pjServiceModel::factory();
						foreach($index_arr as $k => $v)
						{
							$s_data = array();
							$s_data['fleet_id'] = $id;
							$s_data['price'] = $_POST['service_price'][$v];
							$service_id = $pjServiceModel->reset()->setAttributes($s_data)->insert()->getInsertId();
							if ($service_id !== false && (int) $service_id > 0)
							{
								if (isset($_POST['service_extra_id_' . $v]) && is_array($_POST['service_extra_id_' . $v]) && count($_POST['service_extra_id_' . $v]) > 0)
								{
									$pjServiceExtraModel->begin();
									foreach ($_POST['service_extra_id_' . $v] as $eid)
									{
										$pjServiceExtraModel
										->reset()
										->set('service_id', $service_id)
										->set('extra_id', $eid)
										->insert();
									}
									$pjServiceExtraModel->commit();
								}
								foreach ($_POST['i18n'] as $locale => $locale_arr)
								{
									foreach ($locale_arr as $field => $content)
									{
										if(is_array($content))
										{
											$insert_id = $pjMultiLangModel->reset()->setAttributes(array(
													'foreign_id' => $service_id,
													'model' => 'pjService',
													'locale' => $locale,
													'field' => $field,
													'content' => $content[$v],
													'source' => 'data'
											))->insert()->getInsertId();
					
											if ($insert_id === FALSE || (int) $insert_id <= 0)
											{
												$pjMultiLangModel->reset()
												->where('foreign_id', $service_id)
												->where('model', 'pjService')
												->where('locale', $locale)
												->where('field', $field)
												->limit(1)
												->modifyAll(array('content' => $content[$v]));
											}
										}
									}
								}
							}
						}
					}
					foreach ($_POST['i18n'] as $locale => $locale_arr)
					{
						foreach ($locale_arr as $field => $content)
						{
							if(!is_array($content))
							{
								$insert_id = $pjMultiLangModel->reset()->setAttributes(array(
										'foreign_id' => $id,
										'model' => 'pjFleet',
										'locale' => $locale,
										'field' => $field,
										'content' => $content,
										'source' => 'data'
								))->insert()->getInsertId();
					
								if ($insert_id === FALSE || (int) $insert_id <= 0)
								{
									$pjMultiLangModel->reset()
										->where('foreign_id', $id)
										->where('model', 'pjFleet')
										->where('locale', $locale)
										->where('field', $field)
										->limit(1)
										->modifyAll(array('content' => $content));
								}
							}
						}
					}
					
					if (isset($_FILES['image']))
					{
						if($_FILES['image']['error'] == 0)
						{
							$image_size = getimagesize($_FILES['image']['tmp_name']);
							if(!empty($image_size))
							{
								foreach (array(PJ_UPLOAD_PATH . 'fleets/source', PJ_UPLOAD_PATH . 'fleets/thumb') as $dir) { @is_dir($dir) || @mkdir($dir, 0775, true); if (!is_writable($dir)) { @chmod($dir, 0775); } if (!is_writable($dir)) { @chmod($dir, 0777); } }
							$Image = new pjImage();
								if ($Image->getErrorCode() !== 200)
								{
									$Image->setAllowedTypes(array('image/png', 'image/gif', 'image/jpg', 'image/jpeg', 'image/pjpeg'));
									if ($Image->load($_FILES['image']))
									{
										$resp = $Image->isConvertPossible();
										if ($resp['status'] === true)
										{
											$hash = md5(uniqid(rand(), true));
											$source_path = PJ_UPLOAD_PATH . 'fleets/source/' . $id . '_' . $hash . '.' . $Image->getExtension();
											$thumb_path = PJ_UPLOAD_PATH . 'fleets/thumb/' . $id . '_' . $hash . '.' . $Image->getExtension();
											if ($Image->save($source_path))
											{
												$Image->loadImage($source_path);
												if ($Image->getWidth() > 640) { $Image->resizeToWidth(640); }
												$Image->saveImage($thumb_path);
												
												$data['source_path'] = $source_path;
												$data['thumb_path'] = $thumb_path;
												$data['image_name'] = $_FILES['image']['name'];
												$pjFleetModel->reset()->where('id', $id)->limit(1)->modifyAll($data);
											}
										}
									}
								}
							}else{
								pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminFleets&action=pjActionUpdate&id=$id&err=AF11");
							}
						}else if($_FILES['image']['error'] != 4){
							pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminFleets&action=pjActionUpdate&id=$id&err=AF09");
						}
					}
					
					$err = 'AF03';
				} else {
					$err = 'AF04';
				}
				pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminFleets&action=pjActionIndex&err=$err");
			} else {
				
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
				
				$this->set('extra_arr', pjExtraModel::factory()
					->select('t1.*, t2.content AS name')
					->join('pjMultiLang', "t2.model='pjExtra' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->orderBy('name ASC')
					->findAll()
					->getData());
				
				$this->appendJs('jquery.multiselect.min.js', PJ_THIRD_PARTY_PATH . 'multiselect/');
				$this->appendCss('jquery.multiselect.css', PJ_THIRD_PARTY_PATH . 'multiselect/');
				$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
				$this->appendJs('jquery.multilang.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
				$this->appendJs('jquery.tipsy.js', PJ_THIRD_PARTY_PATH . 'tipsy/');
				$this->appendCss('jquery.tipsy.css', PJ_THIRD_PARTY_PATH . 'tipsy/');
				$this->appendJs('pjAdminFleets.js');
			}
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionDeleteFleet()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			$response = array();
			
			$pjFleetModel = pjFleetModel::factory();
			$arr = $pjFleetModel->find($_GET['id'])->getData();
			
			if (pjFleetModel::factory()->setAttributes(array('id' => $_GET['id']))->erase()->getAffectedRows() == 1)
			{
				if(file_exists(PJ_INSTALL_PATH . $arr['source_path']))
				{
					@unlink(PJ_INSTALL_PATH . $arr['source_path']);
				}
				if(file_exists(PJ_INSTALL_PATH . $arr['thumb_path']))
				{
					@unlink(PJ_INSTALL_PATH . $arr['thumb_path']);
				}

				$pjBookingModel = pjBookingModel::factory();
				$pjMultiLangModel = pjMultiLangModel::factory();
				$pjServiceModel = pjServiceModel::factory();
				
				$pjMultiLangModel->where('model', 'pjFleet')->where('foreign_id', $_GET['id'])->eraseAll();
				pjFleetExtraModel::factory()->where('fleet_id', $_GET['id'])->eraseAll();
				
				pjBookingModel::factory()->where('fleet_id', $_GET['id'])->limit(1)->modifyAll(array('fleet_id' => ':NULL'));
				
				$service_id_arr = $pjServiceModel->where('fleet_id', $_GET['id'])->findAll()->getDataPair(null, 'id');
				if(!empty($service_id_arr))
				{
					$pjMultiLangModel->reset()->where('model', 'pjService')->whereIn('foreign_id', $service_id_arr)->eraseAll();
					pjServiceExtraModel::factory()->whereIn('service_id', $service_id_arr)->eraseAll();
					$pjServiceModel->reset()->where('fleet_id', $_GET['id'])->eraseAll();
				}
				
				$response['code'] = 200;
			} else {
				$response['code'] = 100;
			}
			
			pjAppController::jsonResponse($response);
		}
		exit;
	}
	
	public function pjActionDeleteFleetBulk()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			if (isset($_POST['record']) && count($_POST['record']) > 0)
			{
				$pjFleetModel = pjFleetModel::factory();
				$arr = $pjFleetModel
					->reset()
					->whereIn('id', $_POST['record'])
					->findAll()
					->getData();
			
				foreach($arr as $v)
				{
					if(file_exists(PJ_INSTALL_PATH . $v['source_path']))
					{
						@unlink(PJ_INSTALL_PATH . $v['source_path']);
					}
					if(file_exists(PJ_INSTALL_PATH . $v['thumb_path']))
					{
						@unlink(PJ_INSTALL_PATH . $v['thumb_path']);
					}
				}
				$pjMultiLangModel = pjMultiLangModel::factory();
				$pjServiceModel = pjServiceModel::factory();
				
				$pjFleetModel->reset()->whereIn('id', $_POST['record'])->eraseAll();
				$pjMultiLangModel->where('model', 'pjFleet')->whereIn('foreign_id', $_POST['record'])->eraseAll();
				
				pjBookingModel::factory()->whereIn('fleet_id', $_POST['record'])->modifyAll(array('fleet_id' => ':NULL'));
				
				pjFleetExtraModel::factory()->whereIn('fleet_id', $_POST['record'])->eraseAll();
				
				$service_id_arr = $pjServiceModel->whereIn('fleet_id', $_POST['record'])->findAll()->getDataPair(null, 'id');
				if(!empty($service_id_arr))
				{
					$pjMultiLangModel->reset()->where('model', 'pjService')->whereIn('foreign_id', $service_id_arr)->eraseAll();
					pjServiceExtraModel::factory()->whereIn('service_id', $service_id_arr)->eraseAll();
					$pjServiceModel->reset()->where('fleet_id', $_GET['id'])->eraseAll();
				}
			}
		}
		exit;
	}
	
	public function pjActionExportFleet()
	{
		$this->checkLogin();
		
		if (isset($_POST['record']) && is_array($_POST['record']))
		{
			$arr = pjFleetModel::factory()
						->select("t1.*, t2.content as fleet, t3.content as description")
						->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
						->join('pjMultiLang', "t3.model='pjFleet' AND t3.foreign_id=t1.id AND t3.field='description' AND t3.locale='".$this->getLocaleId()."'", 'left outer')
						->whereIn('t1.id', $_POST['record'])
						->findAll()->getData();
			$csv = new pjCSV();
			$csv
				->setHeader(true)
				->setName("Fleets-".time().".csv")
				->process($arr)
				->download();
		}
		exit;
	}
	
	public function pjActionGetFleet()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			$pjFleetModel = pjFleetModel::factory();
			
			$pjFleetModel->join('pjMultiLang', "t2.model='pjFleet' AND t2.foreign_id=t1.id AND t2.field='fleet' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
						 ->join('pjMultiLang', "t3.model='pjFleet' AND t3.foreign_id=t1.id AND t3.field='description' AND t3.locale='".$this->getLocaleId()."'", 'left outer');
			
			if (isset($_GET['q']) && !empty($_GET['q']))
			{
				$q = pjObject::escapeString($_GET['q']);
				$pjFleetModel->where("(t2.content LIKE '%$q%' OR t3.content LIKE '%$q%')");
			}

			if (isset($_GET['status']) && !empty($_GET['status']) && in_array($_GET['status'], array('T', 'F')))
			{
				$pjFleetModel->where('t1.status', $_GET['status']);
			}
				
			$column = 'fleet';
			$direction = 'ASC';
			$allowed_columns = array('thumb_path', 'fleet', 'passengers', 'luggage', 'status');
			if (isset($_GET['direction']) && isset($_GET['column']) && in_array($_GET['column'], $allowed_columns) && in_array(strtoupper($_GET['direction']), array('ASC', 'DESC')))
			{
				$column = $_GET['column'];
				$direction = strtoupper($_GET['direction']);
			}

			$total = $pjFleetModel->findCount()->getData();
			$rowCount = isset($_GET['rowCount']) && (int) $_GET['rowCount'] > 0 ? (int) $_GET['rowCount'] : 10;
			$pages = ceil($total / $rowCount);
			$page = isset($_GET['page']) && (int) $_GET['page'] > 0 ? intval($_GET['page']) : 1;
			$offset = ((int) $page - 1) * $rowCount;
			if ($page > $pages)
			{
				$page = $pages;
			}

			$data = array();
			
			$data = $pjFleetModel
						->select('t1.id, t1.thumb_path, t2.content as fleet, t1.passengers, t1.status, t1.luggage')
						->orderBy("$column $direction")
						->limit($rowCount, $offset)
						->findAll()->getData();
				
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
			$this->appendJs('pjAdminFleets.js');
			$this->appendJs('index.php?controller=pjAdmin&action=pjActionMessages', PJ_INSTALL_URL, true);
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionSaveFleet()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			$pjFleetModel = pjFleetModel::factory();
			
			if (!in_array($_POST['column'], $pjFleetModel->i18n))
			{
				$value = $_POST['value'];
				
				$pjFleetModel->where('id', $_GET['id'])->limit(1)->modifyAll(array($_POST['column'] => $value));
			} else {
				pjMultiLangModel::factory()->updateMultiLang(array($this->getLocaleId() => array($_POST['column'] => $_POST['value'])), $_GET['id'], 'pjFleet', 'data');
			}
		}
		exit;
	}
	
	public function pjActionStatusFleet()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			if (isset($_POST['record']) && count($_POST['record']) > 0)
			{
				pjFleetModel::factory()->whereIn('id', $_POST['record'])->modifyAll(array(
					'status' => ":IF(`status`='F','T','F')"
				));
			}
		}
		exit;
	}
	
	public function pjActionUpdate()
	{
		$this->checkLogin();
		
		if ($this->isAdmin())
		{
			$post_max_size = pjUtil::getPostMaxSize();
			if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SERVER['CONTENT_LENGTH']) && (int) $_SERVER['CONTENT_LENGTH'] > $post_max_size)
			{
				pjUtil::redirect(PJ_INSTALL_URL . "index.php?controller=pjAdminFleets&action=pjActionIndex&err=AF06");
			}	
			if (isset($_POST['fleet_update']))
			{
				$pjFleetModel = pjFleetModel::factory();
				
				$arr = $pjFleetModel->find($_POST['id'])->getData();
				if (empty($arr))
				{
					pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminFleets&action=pjActionIndex&err=AF08");
				}
				
				$data = array();
				if (isset($_FILES['image']))
				{
					if($_FILES['image']['error'] == 0)
					{
						$image_size = getimagesize($_FILES['image']['tmp_name']);
						if(!empty($image_size))
						{
							if(!empty($arr['source_path']))
							{
								$source_path = PJ_INSTALL_PATH . $arr['source_path'];
								$thumb_path = PJ_INSTALL_PATH . $arr['thumb_path'];
								@unlink($source_path);
								@unlink($thumb_path);
							}
								
							foreach (array(PJ_UPLOAD_PATH . 'fleets/source', PJ_UPLOAD_PATH . 'fleets/thumb') as $dir) { @is_dir($dir) || @mkdir($dir, 0775, true); if (!is_writable($dir)) { @chmod($dir, 0775); } if (!is_writable($dir)) { @chmod($dir, 0777); } }
							$Image = new pjImage();
							if ($Image->getErrorCode() !== 200)
							{
								$Image->setAllowedTypes(array('image/png', 'image/gif', 'image/jpg', 'image/jpeg', 'image/pjpeg'));
								if ($Image->load($_FILES['image']))
								{
									$resp = $Image->isConvertPossible();
									if ($resp['status'] === true)
									{
										$hash = md5(uniqid(rand(), true));
										$source_path = PJ_UPLOAD_PATH . 'fleets/source/' . $_POST['id'] . '_' . $hash . '.' . $Image->getExtension();
										$thumb_path = PJ_UPLOAD_PATH . 'fleets/thumb/' . $_POST['id'] . '_' . $hash . '.' . $Image->getExtension();
										if ($Image->save($source_path))
										{
											$Image->loadImage($source_path);
											if ($Image->getWidth() > 640) { $Image->resizeToWidth(640); }
											$Image->saveImage($thumb_path);
											
											$data['source_path'] = $source_path;
											$data['thumb_path'] = $thumb_path;
											$data['image_name'] = $_FILES['image']['name'];
										}
									}
								}
							}
						}else{
							pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminFleets&action=pjActionUpdate&id=".$_POST['id']."&err=AF11");
						}
					}else if($_FILES['image']['error'] != 4){
						pjUtil::redirect($_SERVER['PHP_SELF'] . "?controller=pjAdminFleets&action=pjActionUpdate&id=".$_POST['id']."&err=AF10");
					}	
				}
				$_POST['passengers'] = empty($_POST['passengers']) ? 0 : $_POST['passengers'];
				$_POST['luggage'] = empty($_POST['luggage']) ? 0 : $_POST['luggage'];
				$pjFleetModel->reset()->where('id', $_POST['id'])->limit(1)->modifyAll(array_merge($_POST, $data));
								
				$pjFleetExtraModel = pjFleetExtraModel::factory();
				$pjFleetExtraModel->where('fleet_id', $_POST['id'])->eraseAll();
				if (isset($_POST['extra_id']) && is_array($_POST['extra_id']) && count($_POST['extra_id']) > 0)
				{
					$pjFleetExtraModel->begin();
					foreach ($_POST['extra_id'] as $extra_id)
					{
						$pjFleetExtraModel
						->reset()
						->set('fleet_id', $_POST['id'])
						->set('extra_id', $extra_id)
						->insert();
					}
					$pjFleetExtraModel->commit();
				}
					
				
				$pjMultiLangModel = pjMultiLangModel::factory();
				$pjServiceModel = pjServiceModel::factory();
				$pjServiceExtraModel = pjServiceExtraModel::factory();
				if (isset($_POST['i18n']))
				{
					if(isset($_POST['index_arr']) && $_POST['index_arr'] != '')
					{
						$index_arr = explode("|", $_POST['index_arr']);
				
						foreach($index_arr as $k => $v)
						{
							if(strpos($v, 'tr') !== false)
							{
								$s_data = array();
								$s_data['fleet_id'] = $_POST['id'];
								$s_data['price'] = $_POST['service_price'][$v];
								$service_id = $pjServiceModel->reset()->setAttributes($s_data)->insert()->getInsertId();
								if ($service_id !== false && (int) $service_id > 0)
								{
									if (isset($_POST['service_extra_id_' . $v]) && is_array($_POST['service_extra_id_' . $v]) && count($_POST['service_extra_id_' . $v]) > 0)
									{
										$pjServiceExtraModel->begin();
										foreach ($_POST['service_extra_id_' . $v] as $eid)
										{
											$pjServiceExtraModel
											->reset()
											->set('service_id', $service_id)
											->set('extra_id', $eid)
											->insert();
										}
										$pjServiceExtraModel->commit();
									}
									foreach ($_POST['i18n'] as $locale => $locale_arr)
									{
										foreach ($locale_arr as $field => $content)
										{
											if(is_array($content))
											{
												$insert_id = $pjMultiLangModel->reset()->setAttributes(array(
														'foreign_id' => $service_id,
														'model' => 'pjService',
														'locale' => $locale,
														'field' => $field,
														'content' => $content[$v],
														'source' => 'data'
												))->insert()->getInsertId();
											}
										}
									}
								}
							}else{
								$s_data = array();
								$s_data['fleet_id'] = $_POST['id'];
								$s_data['price'] = $_POST['service_price'][$v];
								$pjServiceModel->reset()->where('id', $v)->limit(1)->modifyAll($s_data);
				
								$pjServiceExtraModel->reset()->where('service_id', $v)->eraseAll();
								if (isset($_POST['service_extra_id_' . $v]) && is_array($_POST['service_extra_id_' . $v]) && count($_POST['service_extra_id_' . $v]) > 0)
								{
									$pjServiceExtraModel->begin();
									foreach ($_POST['service_extra_id_' . $v] as $eid)
									{
										$pjServiceExtraModel
										->reset()
										->set('service_id', $v)
										->set('extra_id', $eid)
										->insert();
									}
									$pjServiceExtraModel->commit();
								}
								
								foreach ($_POST['i18n'] as $locale => $locale_arr)
								{
									foreach ($locale_arr as $field => $content)
									{
										if(is_array($content))
										{
											$sql = sprintf("INSERT INTO `%1\$s` (`id`, `foreign_id`, `model`, `locale`, `field`, `content`, `source`)
												VALUES (NULL, :foreign_id, :model, :locale, :field, :update_content, :source)
												ON DUPLICATE KEY UPDATE `content` = :update_content, `source` = :source;",
													$pjMultiLangModel->getTable()
											);
											$foreign_id = $v;
											$model = 'pjService';
											$source = 'data';
											$update_content = $content[$v];
											$modelObj = $pjMultiLangModel->reset()->prepare($sql)->exec(compact('foreign_id', 'model', 'locale', 'field', 'update_content', 'source'));
											if ($modelObj->getAffectedRows() > 0 || $modelObj->getInsertId() > 0)
											{
				
											}
										}
									}
								}
							}
						}
					}
				
					foreach ($_POST['i18n'] as $locale => $locale_arr)
					{
						foreach ($locale_arr as $field => $content)
						{
							if(!is_array($content))
							{
								$sql = sprintf("INSERT INTO `%1\$s` (`id`, `foreign_id`, `model`, `locale`, `field`, `content`, `source`)
									VALUES (NULL, :foreign_id, :model, :locale, :field, :content, :source)
									ON DUPLICATE KEY UPDATE `content` = :content, `source` = :source;",
										$pjMultiLangModel->getTable()
								);
								$foreign_id = $_POST['id'];
								$model = 'pjFleet';
								$source = 'data';
								$modelObj = $pjMultiLangModel->reset()->prepare($sql)->exec(compact('foreign_id', 'model', 'locale', 'field', 'content', 'source'));
								if ($modelObj->getAffectedRows() > 0 || $modelObj->getInsertId() > 0)
								{
				
								}
							}
						}
					}
				}
				
				if(isset($_POST['remove_arr']) && $_POST['remove_arr'] != '')
				{
					$remove_arr = explode("|", $_POST['remove_arr']);
				
					$pjMultiLangModel->reset()->where('model', 'pjService')->whereIn('foreign_id', $remove_arr)->eraseAll();
					$pjServiceModel->reset()->whereIn('id', $remove_arr)->eraseAll();
					pjServiceExtraModel::factory()->whereIn('service_id', $remove_arr)->eraseAll();
				}
				
				pjUtil::redirect(PJ_INSTALL_URL . "index.php?controller=pjAdminFleets&action=pjActionIndex&err=AF01");
				
			} else {
				$pjMultiLangModel = pjMultiLangModel::factory();
				
				$arr = pjFleetModel::factory()->find($_GET['id'])->getData();
				if (count($arr) === 0)
				{
					pjUtil::redirect(PJ_INSTALL_URL. "index.php?controller=pjAdminFleets&action=pjActionIndex&err=AF08");
				}
				$arr['i18n'] = $pjMultiLangModel->getMultiLang($arr['id'], 'pjFleet');
				
				$locale_arr = pjLocaleModel::factory()->select('t1.*, t2.file')
					->join('pjLocaleLanguage', 't2.iso=t1.language_iso', 'left')
					->where('t2.file IS NOT NULL')
					->orderBy('t1.sort ASC')->findAll()->getData();
						
				$lp_arr = array();
				foreach ($locale_arr as $item)
				{
					$lp_arr[$item['id']."_"] = $item['file'];
				}
				
				$this->set('arr', $arr);
				$this->set('lp_arr', $locale_arr);
				$this->set('locale_str', pjAppController::jsonEncode($lp_arr));
				
				$this->set('extra_arr', pjExtraModel::factory()
					->select('t1.*, t2.content AS name')
					->join('pjMultiLang', "t2.model='pjExtra' AND t2.foreign_id=t1.id AND t2.field='name' AND t2.locale='".$this->getLocaleId()."'", 'left outer')
					->orderBy('name ASC')
					->findAll()
					->getData());
				
				$extra_id_arr = pjFleetExtraModel::factory()->where('fleet_id', $_GET['id'])->findAll()->getDataPair(null, 'extra_id');
				$this->set('extra_id_arr', $extra_id_arr);
				
				$pjServiceExtraModel = pjServiceExtraModel::factory();
				$service_arr = pjServiceModel::factory()->where('fleet_id', $_GET['id'])->findAll()->getData();
				foreach($service_arr as $k => $v)
				{
					$service_arr[$k]['i18n'] = $pjMultiLangModel->reset()->getMultiLang($v['id'], 'pjService');
					$service_arr[$k]['extra_id_arr'] = $pjServiceExtraModel->reset()->where('service_id', $v['id'])->findAll()->getDataPair(null, 'extra_id');
				}
				$this->set('service_arr', $service_arr);
				
				$this->appendJs('jquery.multiselect.min.js', PJ_THIRD_PARTY_PATH . 'multiselect/');
				$this->appendCss('jquery.multiselect.css', PJ_THIRD_PARTY_PATH . 'multiselect/');
				$this->appendJs('jquery.validate.min.js', PJ_THIRD_PARTY_PATH . 'validate/');
				$this->appendJs('jquery.multilang.js', PJ_FRAMEWORK_LIBS_PATH . 'pj/js/');
				$this->appendJs('jquery.tipsy.js', PJ_THIRD_PARTY_PATH . 'tipsy/');
				$this->appendCss('jquery.tipsy.css', PJ_THIRD_PARTY_PATH . 'tipsy/');
				$this->appendJs('pjAdminFleets.js');
			}
		} else {
			$this->set('status', 2);
		}
	}
	
	public function pjActionDeleteImage()
	{
		$this->setAjax(true);
	
		if ($this->isXHR())
		{
			$response = array();
			
			$pjFleetModel = pjFleetModel::factory();
			$arr = $pjFleetModel->find($_GET['id'])->getData(); 
			
			if(!empty($arr))
			{
				if(!empty($arr['source_path']))
				{
					$source_path = PJ_INSTALL_PATH . $arr['source_path'];
					$thumb_path = PJ_INSTALL_PATH . $arr['thumb_path'];
					@unlink($source_path);
					@unlink($thumb_path);
				}
				
				$data = array();
				$data['source_path'] = ':NULL';
				$data['thumb_path'] = ':NULL';
				$data['image_name'] = ':NULL';
				$pjFleetModel->reset()->where(array('id' => $_GET['id']))->limit(1)->modifyAll($data);
				
				$response['code'] = 200;
			}else{
				$response['code'] = 100;
			}
			
			pjAppController::jsonResponse($response);
		}
	}
}
?>