<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();


if (CModule::IncludeModule("iblock")){
	$db_section = CIBlockSection::GetList(Array(), Array("IBLOCK_ID" => 8, "ACTIVE"=>"Y"), false, array('ID', 'NAME'));
	while($section = $db_section->GetNext(true, false)){
		$ar_section[] = $section; 
	}
	$arResult['SECTIONS'] = $ar_section;
	global $section_id;
	foreach($arResult["SECTIONS"] as $key => $section){
		if($section['ID'] == $section_id){
			$newFirst = $arResult['SECTIONS'][$key];
			$oldFirst = $arResult['SECTIONS'][0];
			$arResult['SECTIONS'][0] = $newFirst;
			$arResult['SECTIONS'][$key] = $oldFirst;
		}
	}
}


foreach ($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion) {
/*
	if( $FIELD_SID == 'course' ) {
		$arQuestion["HTML_CODE"] = str_replace('COURSE_TITLE', $arParams['COURSE_TITLE'], $arQuestion["HTML_CODE"]);
	}
*/
	$arResult["QUESTIONS"][$FIELD_SID] = $arQuestion;
}