<?php

use Bitrix\Main\Diag\Debug;

class AmoCRM {
	private $subdomain = AMOCRM_SUBDOMAIN;
	private $client_secret = AMOCRM_CLIENT_SECRET;
	private $client_id = AMOCRM_CLIENT_ID;
	private $code;
	private $token_file = __DIR__ . '/token.txt';
	private $redirect_uri = 'https://' . SITE_SERVER_NAME . '/amo-auth.php';
	private $access_token = '';
	
	
	function __construct(string $code = null) {
		$this->code = $code;
		$this->getToken();
	}
	
	private function getToken() {
		
		if( !file_exists($this->token_file) ) {
			// Получить токен
			if (empty($this->code)) {
				return false;
			}
			
			$data = [
				'client_id' => $this->client_id,
				'client_secret' => $this->client_secret,
				'grant_type' => 'authorization_code',
				'code' => $this->code,
				'redirect_uri' => $this->redirect_uri
			];
			
			$this->access_token = $this->auth($data);
			
		} else {
			
			$dataToken = file_get_contents($this->token_file);
			$dataToken = json_decode($dataToken, true);
			
			if( $dataToken['endTokenTime'] - 60 < time() ) {
				// Обновить токен
				
				$data = [
					'client_id' => $this->client_id,
					'client_secret' => $this->client_secret,
					'grant_type'    => 'refresh_token',
					'refresh_token' => $dataToken['refresh_token'],
					'redirect_uri' => $this->redirect_uri
				];
				
				$this->access_token = $this->auth($data);
				
			} else {
				
				$this->access_token = $dataToken['access_token'];
				
			}
			
		}
	
	}
	
	private function auth(array $data = []) {
		if( empty($data) ) return false;
		
		$url = 'https://' . $this->subdomain . '.amocrm.ru/oauth2/access_token';
		
		$curl = curl_init();
		curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl,CURLOPT_USERAGENT,'amoCRM-oAuth-client/1.0');
		curl_setopt($curl,CURLOPT_URL, $url);
		curl_setopt($curl,CURLOPT_HTTPHEADER, ['Content-Type:application/json']);
		curl_setopt($curl,CURLOPT_HEADER, false);
		curl_setopt($curl,CURLOPT_CUSTOMREQUEST, 'POST');
		curl_setopt($curl,CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($curl,CURLOPT_SSL_VERIFYPEER, 1);
		curl_setopt($curl,CURLOPT_SSL_VERIFYHOST, 2);
		$out = curl_exec($curl);
		$code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		curl_close($curl);
		$code = (int)$code;
		
		if ($out === false) {
			throw new \RuntimeException(curl_error($ch));
		}
		
		$response = json_decode($out, true);
		
		if( $response['token_type'] == 'Bearer' && $response['access_token'] <> '' && $response['refresh_token'] <> '' ) {
			
			$arrParamsAmo = $response;
			$arrParamsAmo['endTokenTime'] = $response['expires_in'] + time();
			$arrParamsAmo['time'] = date('d.m.Y H:i:s');
			$arrParamsAmo = json_encode($arrParamsAmo);
			$f = fopen($this->token_file, 'w');
			fwrite($f, $arrParamsAmo);
			fclose($f);
			
		} else {
			
			pr($response);
			
		}
		
		return $response['access_token'];
		
	}
	
	public function createUnsortedLead(array $form_data = []) {
		if( empty($form_data) ) return false;
		
		$rsSites = CSite::GetByID(SITE_ID);
		$arSite = $rsSites->Fetch();
		
		$fields = $this->getLeadFields();
		
		$pipelines = $this->getPipelines();
		foreach( $pipelines as $pipeline ) {
			if( $pipeline['is_unsorted_on'] == true ) {
				$pipeline_id = $pipeline['id'];
				
				$path = '/api/v4/leads/unsorted/forms';
				
				$lead = [
					'name' => 'Заявка с сайта ' . SITE_SERVER_NAME,
					'custom_fields_values' => [],
				];
				
				$tags = ['Заявка с сайта'];
				if( isset($form_data['FORM']) && $form_data['FORM'] <> '' ) {
					$tags[] = $form_data['FORM'];
				}
				foreach( $tags as $tag ) {
					$lead['_embedded']['tags'][] = [
						'name' => $tag
					];
				}
				
				if( isset($_COOKIE['utm_source']) && $_COOKIE['utm_source'] <> '' ) {
					$lead['custom_fields_values'][] = [
						'field_code' => 'UTM_SOURCE',
						'values' => [[
							'value' => htmlspecialchars(trim($_COOKIE['utm_source']), ENT_QUOTES)
						]]
					];
				}
				if( isset($_COOKIE['utm_medium']) && $_COOKIE['utm_medium'] <> '' ) {
					$lead['custom_fields_values'][] = [
						'field_code' => 'UTM_MEDIUM',
						'values' => [[
							'value' => htmlspecialchars(trim($_COOKIE['utm_medium']), ENT_QUOTES)
						]]
					];
				}
				if( isset($_COOKIE['utm_campaign']) && $_COOKIE['utm_campaign'] <> '' ) {
					$lead['custom_fields_values'][] = [
						'field_code' => 'UTM_CAMPAIGN',
						'values' => [[
							'value' => htmlspecialchars(trim($_COOKIE['utm_campaign']), ENT_QUOTES)
						]]
					];
				}
				if( isset($_COOKIE['utm_content']) && $_COOKIE['utm_content'] <> '' ) {
					$lead['custom_fields_values'][] = [
						'field_code' => 'UTM_CONTENT',
						'values' => [[
							'value' => htmlspecialchars(trim($_COOKIE['utm_source']), ENT_QUOTES)
						]]
					];
				}
				if( isset($_COOKIE['utm_term']) && $_COOKIE['utm_term'] <> '' ) {
					$lead['custom_fields_values'][] = [
						'field_code' => 'UTM_TERM',
						'values' => [[
							'value' => htmlspecialchars(trim($_COOKIE['utm_term']), ENT_QUOTES)
						]]
					];
				}
				
				$contact = [];
				if( isset($form_data['NAME']) ) {
					$contact['name'] = htmlspecialchars(trim($form_data['NAME']), ENT_QUOTES);
				}
				if( isset($form_data['PHONE']) ) {
					$form_data['PHONE'] = str_replace([' ', '(', ')', '-'], '', htmlspecialchars(trim($form_data['PHONE']), ENT_QUOTES));
					$contact['custom_fields_values'][] = [
						'field_code' => 'PHONE',
						'values' => [
							[
								'value' => $form_data['PHONE']
							]
						]
					];
				}
				if( isset($form_data['EMAIL']) && filter_var($form_data['EMAIL'], FILTER_VALIDATE_EMAIL) ) {
					$form_data['EMAIL'] = htmlspecialchars(trim($form_data['EMAIL']), ENT_QUOTES);
					$contact['custom_fields_values'][] = [
						'field_code' => 'EMAIL',
						'values' => [
							[
								'value' => $form_data['EMAIL']
							]
						]
					];
				}
				
				$data = [
					[
						'source_name' => $arSite['NAME'],
						'source_uid' => uniqid(),
						'pipeline_id' => $pipeline_id,
						'created_at' => time(),
						'_embedded' => [
							'leads' => [
								$lead
							],
							'contacts' => [
								$contact
							]
						],
						'metadata' => [
							'ip' => $this->getUserIP(),
							'form_id' => 'a1fee7c0fc436088e64ba2e8822ba2b3ewrw',
							'form_sent_at' => time(),
							'form_name' => $form_data['FORM'] ?? 'Заявка',
							'form_page' => $_SERVER['HTTP_REFERER'] ?? 'https://' . SITE_SERVER_NAME,
							'referer' => $_COOKIE['referer'] ?? $_SERVER['HTTP_REFERER'] ?? 'https://' . SITE_SERVER_NAME,
						]
					]
				];
				
				$response = $this->getContent('POST', $path, $data);
				
				if( isset($form_data['MESSAGE']) && $form_data['MESSAGE'] <> '' ) {
					$lead_id = current(current($response['response']['_embedded']['unsorted'])['_embedded']['leads'])['id'];
					$this->addNote($form_data['MESSAGE'], $lead_id);
				}
				
				pr($response);
				
				return $response;
			}
		}
		
		return '';
		
	}
	
	public function addNote($text, $lead_id) {
		
		$path = '/api/v4/leads/' . $lead_id . '/notes';
		
		$data = [
			[
				'note_type' => 'common',
				'params' => [
					'text' => $text
				]
			]
		];
		
		$response = $this->getContent('POST', $path, $data);
		
		pr($response);
		
		return $response;
	}
	
	public function getLeadFields() {
		
		$path = '/api/v4/leads/custom_fields';
		
		$response = $this->getContent('GET', $path);
		
		if( $response['code'] == 200 ) {
			$fields = $response['response']['_embedded']['custom_fields'];
			return $fields;
		}
		
		return '';
		
	}
	
	public function getPipelines($pipeline_id = null) {
		
		$path = '/api/v4/leads/pipelines';
		
		if( $pipeline_id <> '' && $pipeline_id > 0 ) {
			$path .= '/' . $pipeline_id;
		}
		
		$response = $this->getContent('GET', $path);
		
		if( $response['code'] == 200 ) {
			$pipelines = $response['response']['_embedded']['pipelines'];
			return $pipelines;
		}
		
		return $response;
		
	}
	
	private function getContent(string $method = 'GET', string $path = '', array $data = []) {
		if( $this->access_token == '' ) return false;
		
		if( $path == '' ) return false;
		
		if( $method == 'GET' && !empty($data) ) {
			$path .= '?' . urldecode(http_build_query($data));
		}
		
		$headers = [
			'Content-Type: application/json',
			'Authorization: Bearer ' . $this->access_token,
		];
		
		$curl = curl_init();
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_USERAGENT, 'amoCRM-API-client/1.0');
		curl_setopt($curl, CURLOPT_URL, "https://$this->subdomain.amocrm.ru" . $path );
		curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
		curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($curl, CURLOPT_HEADER, false);
		curl_setopt($curl, CURLOPT_COOKIEFILE, __DIR__ . '/cookie.txt');
		curl_setopt($curl, CURLOPT_COOKIEJAR, __DIR__ . '/cookie.txt');
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
		if (in_array($method, ['POST', 'PUT', 'PATCH']) && !empty($data)) {
			curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
		}
		$out = curl_exec($curl);
		$code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$code = (int) $code;
		
		if ($out === false) {
			return [
				'code' => 0,
				'curl_error' => curl_error($curl),
			];
		}
		
		return [
			'code' => (int)$code,
			'raw' => $out,
			'response' => json_decode($out, true)
		];
		
	}
	
	private function getUserIP() {
		$keys = [
			'HTTP_CLIENT_IP',
			'HTTP_X_FORWARDED_FOR',
			'HTTP_X_FORWARDED',
			'HTTP_X_REAL_IP',
			'HTTP_X_FORWARDED_HOST',
			'HTTP_FORWARDED_FOR',
			'HTTP_FORWARDED',
			'REMOTE_ADDR'
		];
	
		foreach ($keys as $key) {
			if (!empty($_SERVER[$key])) {
				
				$ipList = explode(',', $_SERVER[$key]);
				$ip = trim($ipList[0]);
				
				// Проверяем, что IP валидный и НЕ локальный / приватный
				if (filter_var(
					$ip,
					FILTER_VALIDATE_IP,
					FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
				)) {
					return $ip;
				}
			}
		}
	
		return '0.0.0.0';
	}
	
}

function amoCRMrequest($WEB_FORM_ID, $RESULT_ID) {
	if( !CModule::IncludeModule('form') ){
		return false;
	}
	
	$amoCRM = new AmoCRM;
	
	$arAnswer = CFormResult::GetDataByID($RESULT_ID, ['NAME', 'PHONE', 'EMAIL', 'MESSAGE'], $arResult, $arAnswer2);
	
	$data = [
		'FORM' => $arResult['NAME']
	];
	if( isset($arAnswer['NAME']) ) {
		$data['NAME'] = current($arAnswer['NAME'])['USER_TEXT'];
	}
	if( isset($arAnswer['PHONE']) ) {
		$data['PHONE'] = current($arAnswer['PHONE'])['USER_TEXT'];
	}
	if( isset($arAnswer['EMAIL']) ) {
		$data['EMAIL'] = current($arAnswer['EMAIL'])['USER_TEXT'];
	}
	if( isset($arAnswer['MESSAGE']) ) {
		$data['MESSAGE'] = current($arAnswer['MESSAGE'])['USER_TEXT'];
	}
	
	$amoCRM->createUnsortedLead($data);
	
	return true;
	
	// AddMessage2Log(['url' => $url, 'data' => $data, 'arAnswer' => $arAnswer, 'arResult' => $arResult]);
	
}
AddEventHandler('form', 'onAfterResultAdd', 'amoCRMrequest');





function pr($array) {
	
	if( $array == '' ) return false;
	
	echo '<pre>';
	print_r($array);
	echo '</pre>';
	
}

