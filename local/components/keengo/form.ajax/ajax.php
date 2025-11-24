<?php
session_start();
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) AND strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
	die('Request type error');
}

CModule::IncludeModule("form");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	die('Request method error');
}
	
$userFields = $_POST;

foreach($userFields as $key => $value) {
	$userFields[$key] = filter_var(trim(\Bitrix\Main\Text\Encoding::convertEncoding($value, 'utf-8', 'windows-1251')), FILTER_SANITIZE_STRING);
}

$FORM_ID = $userFields['WEB_FORM_ID'];

unset($userFields['WEB_FORM_ID']);

$answers = array();
$errors = array();

$fieldsRes = CFormField::GetList($FORM_ID, "N", $by = "s_sort", $order = "asc", array(), $is_filtered);
while($field = $fieldsRes->Fetch()){
	
	$rsAnswers = CFormAnswer::GetList($field['ID'], $by = "s_id", $order = "desc", array(), $is_filtered)->Fetch();
	
	if( $field['REQUIRED'] == 'Y' && $userFields[$field['SID']] == '' ) {
		if( in_array($rsAnswers['FIELD_TYPE'], ['dropdown', 'radio', 'checkbox']) ) {
			$errors[$field['SID']] = 'Выберите ' . $field['TITLE'];
		} else {
			$errors[$field['SID']] = 'Введите ' . $field['TITLE'];
		}
	}
	
	if( in_array($rsAnswers['FIELD_TYPE'], ['dropdown', 'radio', 'checkbox']) ) {
		$answers['form_'.$rsAnswers['FIELD_TYPE'].'_'.$field['SID']] = $userFields[$field['SID']];
	} else {
		$answers['form_'.$rsAnswers['FIELD_TYPE'].'_'.$rsAnswers['ID']] = $userFields[$field['SID']];
	}
	
}

if( $errors && count($errors) > 0 ) {
	
	header('HTTP/1.0 500 Internal Server Error');
	die(\Bitrix\Main\Web\Json::encode(['error' => $errors]));
	
} else if (CModule::IncludeModule("form")) {
	if ($RESULT_ID = CFormResult::Add($FORM_ID, $answers, "N")) {
		CFormCRM::onResultAdded($FORM_ID, $RESULT_ID);
		CFormResult::SetEvent($RESULT_ID);
		CFormResult::Mail($RESULT_ID);
		
		echo 'Спасибо, мы свяжемся с вами в ближайшее время!';
		exit();
	} else {
		header('HTTP/1.0 500 Internal Server Error');
		die(\Bitrix\Main\Web\Json::encode(['error' => 'Ошибка отправки сообщения.']));
	}
}