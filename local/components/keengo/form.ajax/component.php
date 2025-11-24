<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$APPLICATION->AddHeadScript($componentPath . '/js/jquery.maskedinput.min.js');
$APPLICATION->AddHeadScript($componentPath . '/script.js');

CModule::IncludeModule("form");

if( !$arParams['FORM_ID'] ) {
	echo "Не выбрана форма";
} else {
	
	$FORM_ID = $arParams['FORM_ID'];
	
	// Получаем информацию о форме
	$form_data = CForm::GetByID($FORM_ID)->Fetch();
	$arResult['FORM'] = array(
		'ID' => $FORM_ID,
		'NAME' => $form_data['NAME'],
		'SID' => $form_data['SID'],
		'RESPONSE_SID' => $form_data['SID'] . '_RESPONSE',
		'BUTTON' => $form_data['BUTTON'],
		'AJAX_PATH' => $componentPath . "/ajax.php",
		'TITLE' => $arParams['FORM_TITLE']
	);
	
	// Формируем список полей
	$fields = array();
	
	// Первое поле с ID формы
	$fields['WEB_FORM_ID'] = array(
		'TITLE' => 'ID',
		'NAME' => 'WEB_FORM_ID',
		'TYPE' => 'hidden',
		'VALUE' => $FORM_ID
	);
	
	// Проходим по всем полям
	$fieldsRes = CFormField::GetList($FORM_ID, "N", $by = "s_sort", $order = "asc", array(), $is_filtered);
	while($field = $fieldsRes->Fetch()) {
		$rsAnswers = CFormAnswer::GetList($field['ID'], $by = "s_id", $order = "asc", array(), $is_filtered);
		$answers = [];
		while($answer = $rsAnswers->Fetch()) {
			
			$answers['FIELD_ID'] = $answer['FIELD_ID'];
			$answers['FIELD_TYPE'] = $answer['FIELD_TYPE'];
			
			if( in_array($answer['FIELD_TYPE'], ['dropdown', 'radio', 'checkbox']) ) {
				$answers['VALUE'][] = [
					'ID' => $answer['ID'],
					'MESSAGE' => $answer['MESSAGE'],
					'VALUE' => $answer['VALUE'],
				];
			} else {
				$answers['VALUE'] = $answer['VALUE'];
			}
		}
		
		$fields[$field['SID']] = array(
			'TITLE' => $field['TITLE'],
			'NAME' => $field['SID'],
			'TYPE' => $answers['FIELD_TYPE'],
			'REQUIRED' => $field['REQUIRED'],
			'VALUE' => $answers['VALUE']
		);
		
	}
	
	$arResult['FIELDS'] = $fields;
	
	$this->IncludeComponentTemplate();
}
?>