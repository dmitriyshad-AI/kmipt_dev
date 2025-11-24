<?
$arResult['FORMATS'] = [];
$res = CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], ['IBLOCK_TYPE_ID' => $arResult['IBLOCK_TYPE_ID'], 'IBLOCK_CODE' => 'format', 'ACTIVE_DATE' => 'Y', 'ACTIVE' => 'Y'], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'CODE', 'PREVIEW_TEXT', 'DETAIL_TEXT']);
while($ob = $res->GetNextElement()){ 
	$arFields = $ob->GetFields();  
	$arResult['FORMATS'][$arFields['ID']] = $arFields;
}

$arResult['DIRECTIONS'] = [];
$res = CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], ['IBLOCK_TYPE_ID' => $arResult['IBLOCK_TYPE_ID'], 'IBLOCK_CODE' => 'direction', 'ACTIVE_DATE' => 'Y', 'ACTIVE' => 'Y'], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'CODE', 'PROPERTY_*']);
while($ob = $res->GetNextElement()){ 
	$arFields = $ob->GetFields();  
	$arResult['DIRECTIONS'][$arFields['ID']] = $arFields;
}

foreach($arResult['ITEMS'] as $key => $arItem) {
	
	if( $arItem['DETAIL_PICTURE']['ID'] <> '' ) {
		$image = resize_image($arItem['DETAIL_PICTURE']['ID'], 813, 542, false);
		
		$arItem['DETAIL_PICTURE']['SRC'] = $image['SRC'];
		$arItem['DETAIL_PICTURE']['WIDTH'] = $image['WIDTH'];
		$arItem['DETAIL_PICTURE']['HEIGHT'] = $image['HEIGHT'];
	}
	
	if( $arItem['PROPERTIES']['TUTORS']['VALUE'] <> '' ) {
		
		$tutors = [];
		$res = CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], ['IBLOCK_ID' => 2, 'ACTIVE_DATE' => 'Y', 'ACTIVE' => 'Y'], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'PREVIEW_PICTURE', 'PREVIEW_TEXT']);
		while($ob = $res->GetNextElement()){ 
			$arFields = $ob->GetFields();
			$arFields['PROPERTIES'] = $ob->GetProperties();
			
			if( $arFields['PREVIEW_PICTURE'] <> '' ) {
				$arFields['PHOTO'] = resize_image($arFields['PREVIEW_PICTURE'], 200, 260, true);
			}
			
			$tutors[$arFields['ID']] = $arFields;
		}
		
		if( $arItem['PROPERTIES']['TUTORS']['VALUE'] <> '' ) {
			foreach( $arItem['PROPERTIES']['TUTORS']['VALUE'] as $id ) {
				if( isset($tutors[$id]) ) {
					$arItem['TUTORS'][] = $tutors[$id];
				}
			}
		}
	}
	
	if( $arItem['PROPERTIES']['LIVING_PHOTOS']['VALUE'] <> '' ) {
		foreach( $arItem['PROPERTIES']['LIVING_PHOTOS']['VALUE'] as $photo_id ) {
			$arItem['LIVING_PHOTOS'][] = resize_image($photo_id, 387, 387, true);
		}
	}
	
	$arResult['ITEMS'][$key] = $arItem;
}