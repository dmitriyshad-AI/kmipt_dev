<?
if(isset($_SERVER['HTTP_X_REQUESTED_WITH']) && !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
	require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
	CModule::IncludeModule('iblock');
	
	$promocode = $_GET['promocode'];
	$iblock_id = $_GET['iblock_id'];
	$course_id = $_GET['course_id'];
	
	$promocode = mb_convert_encoding($promocode, 'windows-1251', 'utf-8');
	
	$return = 1;
	
	$res = CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], ['IBLOCK_ID' => $iblock_id, 'NAME' => $promocode, 'ACTIVE_DATE' => 'Y', 'ACTIVE' => 'Y', 'PROPERTY_COURSES' => $course_id], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'CODE', 'PROPERTY_DISCOUNT']);
	while($ob = $res->GetNextElement()){ 
		$arFields = $ob->GetFields();
		
		$discount = $arFields['PROPERTY_DISCOUNT_VALUE'];
		
		$return = 1 - $arFields['PROPERTY_DISCOUNT_VALUE'] / 100;
		
	}
	
	echo $return;
}